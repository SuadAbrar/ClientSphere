<?php

namespace Tests\Feature\CompanySettings;

use App\Enums\SystemRole;
use App\Models\User;
use App\Services\CompanySettingsService;
use Database\Seeders\Rbac\RolePermissionSeeder;
use Database\Seeders\Rbac\SystemPermissionSeeder;
use Database\Seeders\Rbac\SystemRoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class CompanySettingsAuthorizationTest extends TestCase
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

    public function test_guest_cannot_access_company_settings_endpoints(): void
    {
        $this->stateful()
            ->getJson('/api/v1/company-settings')
            ->assertUnauthorized()
            ->assertJsonPath('success', false)
            ->assertJsonPath('message', 'Unauthenticated.')
            ->assertJsonPath('errors', []);

        $this->stateful()
            ->putJson('/api/v1/company-settings', ['company_name' => 'Guest Company'])
            ->assertUnauthorized();

        $this->stateful()
            ->postJson('/api/v1/company-settings/logo')
            ->assertUnauthorized();

        $this->stateful()
            ->deleteJson('/api/v1/company-settings/logo')
            ->assertUnauthorized();

        $this->assertDatabaseCount('company_settings', 0);
    }

    public function test_roles_without_settings_permissions_are_forbidden(): void
    {
        foreach ([
            SystemRole::SalesStaff,
            SystemRole::SupportStaff,
            SystemRole::FinanceStaff,
            SystemRole::Client,
        ] as $role) {
            $user = User::factory()->create();
            $user->assignRole($role->value);

            $this->stateful()
                ->actingAs($user)
                ->getJson('/api/v1/company-settings')
                ->assertForbidden()
                ->assertJsonPath('message', 'Forbidden.');

            $this->stateful()
                ->actingAs($user)
                ->putJson('/api/v1/company-settings', ['company_name' => 'Unauthorized Company'])
                ->assertForbidden();
        }

        $this->assertDatabaseMissing('company_settings', [
            'company_name' => 'Unauthorized Company',
        ]);
    }

    public function test_manager_can_view_but_cannot_update_company_settings_or_logo(): void
    {
        $manager = User::factory()->create();
        $manager->assignRole(SystemRole::Manager->value);

        $this->stateful()
            ->actingAs($manager)
            ->getJson('/api/v1/company-settings')
            ->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.company_name', null);

        $this->stateful()
            ->actingAs($manager)
            ->putJson('/api/v1/company-settings', ['company_name' => 'Manager Company'])
            ->assertForbidden()
            ->assertJsonPath('message', 'Forbidden.');

        $this->stateful()
            ->actingAs($manager)
            ->postJson('/api/v1/company-settings/logo')
            ->assertForbidden();

        $this->stateful()
            ->actingAs($manager)
            ->deleteJson('/api/v1/company-settings/logo')
            ->assertForbidden();

        $this->assertDatabaseMissing('company_settings', [
            'company_name' => 'Manager Company',
        ]);
    }

    public function test_inactive_and_disabled_super_administrators_are_rejected_before_authorization(): void
    {
        foreach ([User::STATUS_INACTIVE, User::STATUS_DISABLED] as $status) {
            $user = User::factory()->create(['status' => $status]);
            $user->assignRole(SystemRole::SuperAdministrator->value);

            $this->stateful()
                ->actingAs($user)
                ->getJson('/api/v1/company-settings')
                ->assertUnauthorized()
                ->assertJsonPath('message', 'Unauthenticated.');

            $this->stateful()
                ->actingAs($user)
                ->putJson('/api/v1/company-settings', ['company_name' => 'Inactive Company'])
                ->assertUnauthorized();
        }

        $this->assertDatabaseMissing('company_settings', [
            'company_name' => 'Inactive Company',
        ]);
    }

    public function test_company_setting_policy_matches_settings_permissions(): void
    {
        $settings = app(CompanySettingsService::class)->current();

        $manager = User::factory()->create();
        $manager->assignRole(SystemRole::Manager->value);

        $superAdmin = User::factory()->create();
        $superAdmin->assignRole(SystemRole::SuperAdministrator->value);

        $this->assertTrue(Gate::forUser($manager)->allows('view', $settings));
        $this->assertFalse(Gate::forUser($manager)->allows('update', $settings));
        $this->assertTrue(Gate::forUser($superAdmin)->allows('view', $settings));
        $this->assertTrue(Gate::forUser($superAdmin)->allows('update', $settings));
    }

    public function test_manager_can_retrieve_settings_updated_by_super_administrator(): void
    {
        $superAdmin = User::factory()->create();
        $superAdmin->assignRole(SystemRole::SuperAdministrator->value);

        $manager = User::factory()->create();
        $manager->assignRole(SystemRole::Manager->value);

        $this->stateful()
            ->actingAs($superAdmin)
            ->putJson('/api/v1/company-settings', [
                'company_name' => 'NexaSoft Solutions',
                'contact_email' => 'info@nexasoft.example',
            ])
            ->assertOk();

        $this->stateful()
            ->actingAs($manager)
            ->getJson('/api/v1/company-settings')
            ->assertOk()
            ->assertJsonPath('data.company_name', 'NexaSoft Solutions')
            ->assertJsonPath('data.contact_email', 'info@nexasoft.example');
    }
}
