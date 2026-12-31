<?php

namespace Tests\Feature\AuditLogs;

use App\Enums\AuditAction;
use App\Enums\SystemRole;
use App\Models\AuditLog;
use App\Models\CompanySetting;
use App\Models\User;
use App\Services\CompanySettingsService;
use Database\Seeders\Rbac\RolePermissionSeeder;
use Database\Seeders\Rbac\SystemPermissionSeeder;
use Database\Seeders\Rbac\SystemRoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdministrativeAuditTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(SystemRoleSeeder::class);
        $this->seed(SystemPermissionSeeder::class);
        $this->seed(RolePermissionSeeder::class);

        Storage::fake('public');
    }

    private function stateful(): static
    {
        return $this->withHeader('Origin', 'http://localhost');
    }

    private function superAdministrator(): User
    {
        $user = User::factory()->create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
        ]);
        $user->assignRole(SystemRole::SuperAdministrator->value);

        return $user;
    }

    private function fakePng(string $name = 'logo.png'): UploadedFile
    {
        return UploadedFile::fake()->createWithContent(
            $name,
            base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mNk+A8AAQUBAScY42YAAAAASUVORK5CYII='),
        );
    }

    public function test_role_assignment_update_is_audited_with_before_and_after_roles(): void
    {
        $admin = $this->superAdministrator();
        $target = User::factory()->create();
        $target->assignRole(SystemRole::Client->value);

        $this->stateful()
            ->actingAs($admin)
            ->putJson("/api/v1/users/{$target->id}/roles", [
                'roles' => [SystemRole::SalesStaff->value, SystemRole::Manager->value],
            ])
            ->assertOk();

        $log = AuditLog::query()->sole();

        $this->assertSame(AuditAction::UsersRolesUpdated, $log->action);
        $this->assertSame($admin->id, $log->actor_id);
        $this->assertSame('Admin User', $log->actor_name);
        $this->assertSame($target->getMorphClass(), $log->auditable_type);
        $this->assertSame($target->id, $log->auditable_id);
        $this->assertSame(['roles' => [SystemRole::Client->value]], $log->before_values);
        $this->assertSame([
            'roles' => [SystemRole::Manager->value, SystemRole::SalesStaff->value],
        ], $log->after_values);
    }

    public function test_forbidden_and_invalid_role_updates_are_not_audited(): void
    {
        $manager = User::factory()->create();
        $manager->assignRole(SystemRole::Manager->value);
        $target = User::factory()->create();

        $this->stateful()
            ->actingAs($manager)
            ->putJson("/api/v1/users/{$target->id}/roles", [
                'roles' => [SystemRole::Client->value],
            ])
            ->assertForbidden();

        $this->stateful()
            ->actingAs($this->superAdministrator())
            ->putJson("/api/v1/users/{$target->id}/roles", [
                'roles' => [],
            ])
            ->assertStatus(422);

        $this->assertDatabaseCount('audit_logs', 0);
    }

    public function test_company_settings_update_is_audited_with_before_and_after_values(): void
    {
        $admin = $this->superAdministrator();

        app(CompanySettingsService::class)->update([
            'company_name' => 'Old Company',
            'contact_email' => 'old@example.com',
            'phone' => '+251 11 000 0000',
            'address' => 'Old Address',
            'website' => 'https://old.example.com',
        ]);

        $this->stateful()
            ->actingAs($admin)
            ->putJson('/api/v1/company-settings', [
                'company_name' => 'NexaSoft Solutions',
                'contact_email' => 'info@nexasoft.example',
                'phone' => '+251 11 123 4567',
                'address' => 'Bole, Addis Ababa, Ethiopia',
                'website' => 'https://nexasoft.example',
            ])
            ->assertOk();

        $log = AuditLog::query()->sole();
        $settings = CompanySetting::query()->firstOrFail();

        $this->assertSame(AuditAction::CompanySettingsUpdated, $log->action);
        $this->assertSame($admin->id, $log->actor_id);
        $this->assertSame($settings->getMorphClass(), $log->auditable_type);
        $this->assertSame($settings->id, $log->auditable_id);
        $this->assertSame([
            'company_name' => 'Old Company',
            'contact_email' => 'old@example.com',
            'phone' => '+251 11 000 0000',
            'address' => 'Old Address',
            'website' => 'https://old.example.com',
        ], $log->before_values);
        $this->assertSame([
            'company_name' => 'NexaSoft Solutions',
            'contact_email' => 'info@nexasoft.example',
            'phone' => '+251 11 123 4567',
            'address' => 'Bole, Addis Ababa, Ethiopia',
            'website' => 'https://nexasoft.example',
        ], $log->after_values);
    }

    public function test_company_logo_upload_replacement_and_removal_are_audited(): void
    {
        $admin = $this->superAdministrator();

        $this->stateful()
            ->actingAs($admin)
            ->post('/api/v1/company-settings/logo', [
                'logo' => $this->fakePng('first.png'),
            ])
            ->assertOk();

        $firstPath = CompanySetting::query()->firstOrFail()->logo_path;

        $this->stateful()
            ->actingAs($admin)
            ->post('/api/v1/company-settings/logo', [
                'logo' => $this->fakePng('second.png'),
            ])
            ->assertOk();

        $secondPath = CompanySetting::query()->firstOrFail()->logo_path;

        $this->stateful()
            ->actingAs($admin)
            ->deleteJson('/api/v1/company-settings/logo')
            ->assertOk();

        $logs = AuditLog::query()->orderBy('id')->get();

        $this->assertCount(3, $logs);
        $this->assertSame(AuditAction::CompanySettingsLogoUpdated, $logs[0]->action);
        $this->assertSame(['logo_path' => null], $logs[0]->before_values);
        $this->assertSame(['logo_path' => $firstPath], $logs[0]->after_values);
        $this->assertSame(AuditAction::CompanySettingsLogoUpdated, $logs[1]->action);
        $this->assertSame(['logo_path' => $firstPath], $logs[1]->before_values);
        $this->assertSame(['logo_path' => $secondPath], $logs[1]->after_values);
        $this->assertSame(AuditAction::CompanySettingsLogoRemoved, $logs[2]->action);
        $this->assertSame(['logo_path' => $secondPath], $logs[2]->before_values);
        $this->assertSame(['logo_path' => null], $logs[2]->after_values);
        $this->assertSame($admin->id, $logs[0]->actor_id);
    }

    public function test_forbidden_and_invalid_settings_updates_are_not_audited(): void
    {
        $manager = User::factory()->create();
        $manager->assignRole(SystemRole::Manager->value);

        $this->stateful()
            ->actingAs($manager)
            ->putJson('/api/v1/company-settings', [
                'company_name' => 'Manager Company',
            ])
            ->assertForbidden();

        $this->stateful()
            ->actingAs($this->superAdministrator())
            ->putJson('/api/v1/company-settings', [
                'company_name' => '',
                'contact_email' => 'not-an-email',
            ])
            ->assertStatus(422);

        $this->assertDatabaseCount('audit_logs', 0);
    }
}
