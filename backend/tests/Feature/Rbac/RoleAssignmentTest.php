<?php

namespace Tests\Feature\Rbac;

use App\Enums\SystemPermission;
use App\Enums\SystemRole;
use App\Models\User;
use Database\Seeders\Rbac\RolePermissionSeeder;
use Database\Seeders\Rbac\SystemPermissionSeeder;
use Database\Seeders\Rbac\SystemRoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class RoleAssignmentTest extends TestCase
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

    public function test_super_administrator_can_replace_a_users_roles(): void
    {
        $superAdmin = User::factory()->create();
        $superAdmin->assignRole(SystemRole::SuperAdministrator->value);

        $target = User::factory()->create();
        $target->assignRole(SystemRole::Client->value);

        $this->stateful()
            ->actingAs($superAdmin)
            ->putJson("/api/v1/users/{$target->id}/roles", [
                'roles' => [SystemRole::SalesStaff->value, SystemRole::Manager->value],
            ])
            ->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('message', 'User roles updated successfully')
            ->assertJsonPath('data.roles.0.name', SystemRole::Manager->value)
            ->assertJsonPath('data.roles.0.label', 'Manager')
            ->assertJsonPath('data.roles.1.name', SystemRole::SalesStaff->value)
            ->assertJsonPath('data.roles.1.label', 'Sales Staff');

        $this->assertTrue($target->fresh()->hasAllRoles([
            SystemRole::Manager->value,
            SystemRole::SalesStaff->value,
        ]));
        $this->assertFalse($target->fresh()->hasRole(SystemRole::Client->value));

        $response = $this->stateful()
            ->actingAs($superAdmin)
            ->putJson("/api/v1/users/{$target->id}/roles", [
                'roles' => [SystemRole::Manager->value, SystemRole::SalesStaff->value],
            ])
            ->assertOk();

        $data = $response->json('data');
        $this->assertArrayNotHasKey('password', $data);
        $this->assertArrayNotHasKey('remember_token', $data);
        $this->assertArrayNotHasKey('access_token', $data);
        $this->assertContains(SystemPermission::ClientsView->value, $data['permissions']);
    }

    public function test_role_update_is_idempotent(): void
    {
        $superAdmin = User::factory()->create();
        $superAdmin->assignRole(SystemRole::SuperAdministrator->value);

        $target = User::factory()->create();

        $payload = ['roles' => [SystemRole::Manager->value]];

        $this->stateful()->actingAs($superAdmin)
            ->putJson("/api/v1/users/{$target->id}/roles", $payload)
            ->assertOk();

        $this->stateful()->actingAs($superAdmin)
            ->putJson("/api/v1/users/{$target->id}/roles", $payload)
            ->assertOk();

        $this->assertSame(1, $target->roles()->count());
        $this->assertTrue($target->fresh()->hasRole(SystemRole::Manager->value));
    }

    public function test_guest_cannot_assign_roles(): void
    {
        $target = User::factory()->create();

        $this->stateful()
            ->putJson("/api/v1/users/{$target->id}/roles", [
                'roles' => [SystemRole::Manager->value],
            ])
            ->assertUnauthorized()
            ->assertJsonPath('success', false)
            ->assertJsonPath('message', 'Unauthenticated.')
            ->assertJsonPath('errors', []);
    }

    public function test_user_without_role_assignment_permission_is_forbidden(): void
    {
        $manager = User::factory()->create();
        $manager->assignRole(SystemRole::Manager->value);

        $target = User::factory()->create();

        $this->stateful()
            ->actingAs($manager)
            ->putJson("/api/v1/users/{$target->id}/roles", [
                'roles' => [SystemRole::Client->value],
            ])
            ->assertForbidden()
            ->assertJsonPath('success', false)
            ->assertJsonPath('message', 'Forbidden.')
            ->assertJsonPath('errors', []);

        $this->assertSame(0, $target->roles()->count());
    }

    public function test_invalid_role_payloads_are_rejected(): void
    {
        $superAdmin = User::factory()->create();
        $superAdmin->assignRole(SystemRole::SuperAdministrator->value);

        $target = User::factory()->create();

        $this->stateful()->actingAs($superAdmin)
            ->putJson("/api/v1/users/{$target->id}/roles", ['roles' => []])
            ->assertStatus(422)
            ->assertJsonPath('success', false)
            ->assertJsonPath('message', 'Validation failed')
            ->assertJsonStructure(['errors' => ['roles']]);

        $this->stateful()->actingAs($superAdmin)
            ->putJson("/api/v1/users/{$target->id}/roles", ['roles' => ['does-not-exist']])
            ->assertStatus(422)
            ->assertJsonStructure(['errors' => ['roles.0']]);

        $this->stateful()->actingAs($superAdmin)
            ->putJson("/api/v1/users/{$target->id}/roles", [
                'roles' => [SystemRole::Manager->value, SystemRole::Manager->value],
            ])
            ->assertStatus(422)
            ->assertJsonStructure(['errors' => ['roles.0', 'roles.1']]);
    }

    public function test_role_from_a_different_guard_is_rejected(): void
    {
        $superAdmin = User::factory()->create();
        $superAdmin->assignRole(SystemRole::SuperAdministrator->value);

        $target = User::factory()->create();

        Role::create(['name' => 'external-role', 'guard_name' => 'api']);

        $this->stateful()->actingAs($superAdmin)
            ->putJson("/api/v1/users/{$target->id}/roles", ['roles' => ['external-role']])
            ->assertStatus(422)
            ->assertJsonStructure(['errors' => ['roles.0']]);
    }

    public function test_user_cannot_change_their_own_roles_even_when_authorized(): void
    {
        $roleAssigner = User::factory()->create();
        $customRole = Role::create(['name' => 'role-assigner', 'guard_name' => 'web']);
        $customRole->givePermissionTo(SystemPermission::UsersAssignRole->value);
        $roleAssigner->assignRole($customRole);

        $this->stateful()
            ->actingAs($roleAssigner)
            ->putJson("/api/v1/users/{$roleAssigner->id}/roles", [
                'roles' => [SystemRole::SuperAdministrator->value],
            ])
            ->assertForbidden()
            ->assertJsonPath('message', 'Forbidden.');

        $this->assertFalse($roleAssigner->fresh()->hasRole(SystemRole::SuperAdministrator->value));

        $superAdmin = User::factory()->create();
        $superAdmin->assignRole(SystemRole::SuperAdministrator->value);

        $this->stateful()
            ->actingAs($superAdmin)
            ->putJson("/api/v1/users/{$superAdmin->id}/roles", [
                'roles' => [SystemRole::Manager->value],
            ])
            ->assertForbidden();

        $this->assertTrue($superAdmin->fresh()->hasRole(SystemRole::SuperAdministrator->value));
    }

    public function test_non_super_administrator_cannot_grant_or_revoke_super_administrator_role(): void
    {
        $roleAssigner = User::factory()->create();
        $customRole = Role::create(['name' => 'role-assigner', 'guard_name' => 'web']);
        $customRole->givePermissionTo(SystemPermission::UsersAssignRole->value);
        $roleAssigner->assignRole($customRole);

        $target = User::factory()->create();

        $this->stateful()
            ->actingAs($roleAssigner)
            ->putJson("/api/v1/users/{$target->id}/roles", [
                'roles' => [SystemRole::SuperAdministrator->value],
            ])
            ->assertForbidden()
            ->assertJsonPath('message', 'Forbidden.');

        $this->assertFalse($target->fresh()->hasRole(SystemRole::SuperAdministrator->value));

        $existingSuperAdmin = User::factory()->create();
        $existingSuperAdmin->assignRole(SystemRole::SuperAdministrator->value);

        $this->stateful()
            ->actingAs($roleAssigner)
            ->putJson("/api/v1/users/{$existingSuperAdmin->id}/roles", [
                'roles' => [SystemRole::Manager->value],
            ])
            ->assertForbidden();

        $this->assertTrue($existingSuperAdmin->fresh()->hasRole(SystemRole::SuperAdministrator->value));

        $this->stateful()
            ->actingAs($roleAssigner)
            ->putJson("/api/v1/users/{$target->id}/roles", [
                'roles' => [SystemRole::Manager->value],
            ])
            ->assertOk();
    }

    public function test_super_administrator_can_assign_super_administrator_to_another_user(): void
    {
        $superAdmin = User::factory()->create();
        $superAdmin->assignRole(SystemRole::SuperAdministrator->value);

        $target = User::factory()->create();

        $this->stateful()
            ->actingAs($superAdmin)
            ->putJson("/api/v1/users/{$target->id}/roles", [
                'roles' => [SystemRole::SuperAdministrator->value],
            ])
            ->assertOk();

        $this->assertTrue($target->fresh()->hasRole(SystemRole::SuperAdministrator->value));
    }
}
