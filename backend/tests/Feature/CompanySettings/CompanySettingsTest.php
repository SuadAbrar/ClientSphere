<?php

namespace Tests\Feature\CompanySettings;

use App\Enums\SystemRole;
use App\Models\CompanySetting;
use App\Models\User;
use Database\Seeders\Rbac\RolePermissionSeeder;
use Database\Seeders\Rbac\SystemPermissionSeeder;
use Database\Seeders\Rbac\SystemRoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class CompanySettingsTest extends TestCase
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
        $user = User::factory()->create();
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

    public function test_super_administrator_can_retrieve_empty_default_settings(): void
    {
        $this->stateful()
            ->actingAs($this->superAdministrator())
            ->getJson('/api/v1/company-settings')
            ->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('message', 'Company settings retrieved successfully')
            ->assertJsonPath('data.company_name', null)
            ->assertJsonPath('data.logo_url', null)
            ->assertJsonPath('data.contact_email', null)
            ->assertJsonPath('data.phone', null)
            ->assertJsonPath('data.address', null)
            ->assertJsonPath('data.website', null)
            ->assertJsonStructure([
                'data' => ['company_name', 'logo_url', 'contact_email', 'phone', 'address', 'website', 'updated_at'],
            ])
            ->assertJsonMissingPath('data.logo_path');

        $this->assertDatabaseCount('company_settings', 1);

        $this->stateful()
            ->actingAs($this->superAdministrator())
            ->getJson('/api/v1/company-settings')
            ->assertOk();

        $this->assertDatabaseCount('company_settings', 1);
    }

    public function test_super_administrator_can_update_and_retrieve_company_settings(): void
    {
        $admin = $this->superAdministrator();

        $payload = [
            'company_name' => 'NexaSoft Solutions',
            'contact_email' => 'info@nexasoft.example',
            'phone' => '+251 11 123 4567',
            'address' => 'Bole, Addis Ababa, Ethiopia',
            'website' => 'https://nexasoft.example',
        ];

        $this->stateful()
            ->actingAs($admin)
            ->putJson('/api/v1/company-settings', $payload)
            ->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('message', 'Company settings updated successfully')
            ->assertJsonPath('data.company_name', 'NexaSoft Solutions')
            ->assertJsonPath('data.contact_email', 'info@nexasoft.example')
            ->assertJsonPath('data.phone', '+251 11 123 4567')
            ->assertJsonPath('data.address', 'Bole, Addis Ababa, Ethiopia')
            ->assertJsonPath('data.website', 'https://nexasoft.example');

        $this->assertDatabaseHas('company_settings', [
            'id' => 1,
            'company_name' => 'NexaSoft Solutions',
            'contact_email' => 'info@nexasoft.example',
            'phone' => '+251 11 123 4567',
            'address' => 'Bole, Addis Ababa, Ethiopia',
            'website' => 'https://nexasoft.example',
        ]);

        $this->stateful()
            ->actingAs($admin)
            ->getJson('/api/v1/company-settings')
            ->assertOk()
            ->assertJsonPath('data.company_name', 'NexaSoft Solutions')
            ->assertJsonPath('data.website', 'https://nexasoft.example');

        $this->assertDatabaseCount('company_settings', 1);
    }

    public function test_update_accepts_minimal_required_company_name_and_null_optional_fields(): void
    {
        $admin = $this->superAdministrator();

        $this->stateful()
            ->actingAs($admin)
            ->putJson('/api/v1/company-settings', [
                'company_name' => 'Minimal Company',
                'contact_email' => null,
                'phone' => null,
                'address' => null,
                'website' => null,
            ])
            ->assertOk()
            ->assertJsonPath('data.company_name', 'Minimal Company')
            ->assertJsonPath('data.contact_email', null)
            ->assertJsonPath('data.website', null);
    }

    public function test_update_validation_rejects_invalid_settings(): void
    {
        $admin = $this->superAdministrator();

        $this->stateful()
            ->actingAs($admin)
            ->putJson('/api/v1/company-settings', [])
            ->assertStatus(422)
            ->assertJsonPath('success', false)
            ->assertJsonPath('message', 'Validation failed')
            ->assertJsonStructure(['errors' => ['company_name']]);

        $this->stateful()
            ->actingAs($admin)
            ->putJson('/api/v1/company-settings', [
                'company_name' => str_repeat('a', 151),
                'contact_email' => 'not-an-email',
                'phone' => str_repeat('1', 51),
                'address' => str_repeat('a', 1001),
                'website' => 'not-a-url',
            ])
            ->assertStatus(422)
            ->assertJsonPath('message', 'Validation failed')
            ->assertJsonStructure([
                'errors' => ['company_name', 'contact_email', 'phone', 'address', 'website'],
            ]);
    }

    public function test_super_administrator_can_upload_replace_and_delete_company_logo(): void
    {
        $admin = $this->superAdministrator();

        $upload = $this->stateful()
            ->actingAs($admin)
            ->post('/api/v1/company-settings/logo', [
                'logo' => $this->fakePng(),
            ])
            ->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('message', 'Company logo updated successfully');

        $settings = CompanySetting::query()->firstOrFail();
        $firstPath = $settings->logo_path;

        $this->assertNotNull($firstPath);
        $this->assertStringStartsWith('company/logos/', $firstPath);
        Storage::disk('public')->assertExists($firstPath);
        $upload->assertJsonPath('data.logo_url', Storage::disk('public')->url($firstPath))
            ->assertJsonMissingPath('data.logo_path');

        $replace = $this->stateful()
            ->actingAs($admin)
            ->post('/api/v1/company-settings/logo', [
                'logo' => $this->fakePng('new-logo.png'),
            ])
            ->assertOk();

        $newPath = CompanySetting::query()->firstOrFail()->logo_path;

        $this->assertNotNull($newPath);
        $this->assertNotSame($firstPath, $newPath);
        Storage::disk('public')->assertMissing($firstPath);
        Storage::disk('public')->assertExists($newPath);
        $replace->assertJsonPath('data.logo_url', Storage::disk('public')->url($newPath));

        $this->stateful()
            ->actingAs($admin)
            ->deleteJson('/api/v1/company-settings/logo')
            ->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('message', 'Company logo removed successfully')
            ->assertJsonPath('data.logo_url', null);

        $this->assertNull(CompanySetting::query()->firstOrFail()->logo_path);
        Storage::disk('public')->assertMissing($newPath);
    }

    public function test_logo_upload_validation_rejects_missing_invalid_and_oversized_files(): void
    {
        $admin = $this->superAdministrator();

        $this->stateful()
            ->actingAs($admin)
            ->post('/api/v1/company-settings/logo', [])
            ->assertStatus(422)
            ->assertJsonPath('message', 'Validation failed')
            ->assertJsonStructure(['errors' => ['logo']]);

        $this->stateful()
            ->actingAs($admin)
            ->post('/api/v1/company-settings/logo', [
                'logo' => UploadedFile::fake()->create('document.pdf', 100, 'application/pdf'),
            ])
            ->assertStatus(422)
            ->assertJsonStructure(['errors' => ['logo']]);

        $this->stateful()
            ->actingAs($admin)
            ->post('/api/v1/company-settings/logo', [
                'logo' => $this->fakePng('large.png')->size(3000),
            ])
            ->assertStatus(422)
            ->assertJsonStructure(['errors' => ['logo']]);

        $this->assertSame([], Storage::disk('public')->allFiles('company/logos'));
        $this->assertNull(CompanySetting::query()->first()?->logo_path);
    }
}
