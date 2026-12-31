<?php

namespace Tests\Feature\Rbac;

use App\Enums\SystemRole;
use App\Models\User;
use Database\Seeders\Rbac\RolePermissionSeeder;
use Database\Seeders\Rbac\SystemPermissionSeeder;
use Database\Seeders\Rbac\SystemRoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthIntegrationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(SystemRoleSeeder::class);
        $this->seed(SystemPermissionSeeder::class);
        $this->seed(RolePermissionSeeder::class);
    }

    private function stateful(): static
    {
        return $this->withHeader('Origin', 'http://localhost');
    }

    public function test_me_returns_the_authenticated_users_roles_and_effective_permissions(): void
    {
        $manager = User::factory()->create(['email' => 'manager@example.com']);
        $manager->assignRole(SystemRole::Manager->value);

        $response = $this->stateful()
            ->actingAs($manager)
            ->getJson('/api/v1/auth/me')
            ->assertOk()
            ->assertJsonPath('data.roles.0.name', SystemRole::Manager->value)
            ->assertJsonPath('data.roles.0.label', 'Manager');

        $permissions = $response->json('data.permissions');
        $expectedPermissions = [
            'clients.archive',
            'clients.create',
            'clients.update',
            'clients.view',
            'contacts.archive',
            'contacts.create',
            'contacts.update',
            'contacts.view',
            'settings.view',
            'users.view',
        ];

        sort($permissions);
        sort($expectedPermissions);

        $this->assertSame($expectedPermissions, $permissions);
    }

    public function test_login_response_includes_roles_and_permissions(): void
    {
        $client = User::factory()->create(['email' => 'client@example.com']);
        $client->assignRole(SystemRole::Client->value);

        $this->stateful()
            ->postJson('/api/v1/auth/login', [
                'email' => 'client@example.com',
                'password' => 'password',
            ])
            ->assertOk()
            ->assertJsonPath('data.roles.0.name', SystemRole::Client->value)
            ->assertJsonPath('data.roles.0.label', 'Client')
            ->assertJsonPath('data.permissions', []);
    }

    public function test_user_without_roles_receives_empty_role_and_permission_arrays(): void
    {
        $user = User::factory()->create();

        $this->stateful()
            ->actingAs($user)
            ->getJson('/api/v1/auth/me')
            ->assertOk()
            ->assertJsonPath('data.roles', [])
            ->assertJsonPath('data.permissions', []);
    }

    public function test_super_administrator_receives_all_initial_permissions_without_sensitive_fields(): void
    {
        $superAdmin = User::factory()->create();
        $superAdmin->assignRole(SystemRole::SuperAdministrator->value);

        $response = $this->stateful()
            ->actingAs($superAdmin)
            ->getJson('/api/v1/auth/me')
            ->assertOk()
            ->assertJsonPath('data.status', User::STATUS_ACTIVE);

        $data = $response->json('data');

        $this->assertArrayNotHasKey('password', $data);
        $this->assertArrayNotHasKey('remember_token', $data);
        $this->assertArrayNotHasKey('access_token', $data);
        $this->assertArrayNotHasKey('token', $data);
        $this->assertCount(22, $data['permissions']);
        $this->assertContains('permissions.manage', $data['permissions']);
        $this->assertContains('users.assign-role', $data['permissions']);
    }
}
