<?php

namespace Tests\Feature\Rbac;

use App\Enums\SystemPermission;
use App\Enums\SystemRole;
use App\Models\User;
use Database\Seeders\Rbac\RolePermissionSeeder;
use Database\Seeders\Rbac\SystemPermissionSeeder;
use Database\Seeders\Rbac\SystemRoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Gate;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class PolicyTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(SystemRoleSeeder::class);
        $this->seed(SystemPermissionSeeder::class);
        $this->seed(RolePermissionSeeder::class);
    }

    public function test_super_administrator_has_explicit_permissions_and_gate_override(): void
    {
        $superAdmin = User::factory()->create();
        $superAdmin->assignRole(SystemRole::SuperAdministrator->value);

        foreach (SystemPermission::cases() as $permission) {
            $this->assertTrue($superAdmin->hasPermissionTo($permission->value));
        }

        Gate::define('rbac-test-ability', static fn (): bool => false);

        $this->assertTrue(Gate::forUser($superAdmin)->allows('rbac-test-ability'));
    }

    public function test_gate_override_does_not_apply_to_non_super_administrators(): void
    {
        Gate::define('rbac-test-ability', static fn (): bool => false);

        $manager = User::factory()->create();
        $manager->assignRole(SystemRole::Manager->value);

        $this->assertFalse(Gate::forUser($manager)->allows('rbac-test-ability'));
        $this->assertTrue($manager->hasPermissionTo(SystemPermission::ClientsView->value));
        $this->assertFalse($manager->hasPermissionTo(SystemPermission::UsersAssignRole->value));
    }

    public function test_gate_override_does_not_apply_to_inactive_or_disabled_super_administrators(): void
    {
        Gate::define('rbac-test-ability', static fn (): bool => false);

        $inactive = User::factory()->inactive()->create();
        $inactive->assignRole(SystemRole::SuperAdministrator->value);

        $disabled = User::factory()->disabled()->create();
        $disabled->assignRole(SystemRole::SuperAdministrator->value);

        $this->assertFalse(Gate::forUser($inactive)->allows('rbac-test-ability'));
        $this->assertFalse(Gate::forUser($disabled)->allows('rbac-test-ability'));
    }

    public function test_role_assignment_policy_prevents_self_changes_and_protects_super_administrators(): void
    {
        $superAdmin = User::factory()->create();
        $superAdmin->assignRole(SystemRole::SuperAdministrator->value);

        $target = User::factory()->create();

        $this->assertFalse(
            Gate::forUser($superAdmin)->allows('assignRoles', [$superAdmin, [SystemRole::Manager->value]]),
        );
        $this->assertTrue(
            Gate::forUser($superAdmin)->allows('assignRoles', [$target, [SystemRole::Manager->value]]),
        );
        $this->assertTrue(
            Gate::forUser($superAdmin)->allows('assignRoles', [$target, [SystemRole::SuperAdministrator->value]]),
        );

        $roleAssigner = User::factory()->create();
        $customRole = Role::create(['name' => 'role-assigner', 'guard_name' => 'web']);
        $customRole->givePermissionTo(SystemPermission::UsersAssignRole->value);
        $roleAssigner->assignRole($customRole);

        $this->assertFalse(
            Gate::forUser($roleAssigner)->allows('assignRoles', [$target, [SystemRole::SuperAdministrator->value]]),
        );
        $this->assertFalse(
            Gate::forUser($roleAssigner)->allows('assignRoles', [$superAdmin, [SystemRole::Manager->value]]),
        );
        $this->assertTrue(
            Gate::forUser($roleAssigner)->allows('assignRoles', [$target, [SystemRole::Manager->value]]),
        );
    }

    public function test_client_role_has_no_staff_permissions(): void
    {
        $client = User::factory()->create();
        $client->assignRole(SystemRole::Client->value);

        $this->assertSame([], $client->getAllPermissions()->pluck('name')->all());
        $this->assertFalse($client->hasPermissionTo(SystemPermission::ClientsView->value));
        $this->assertFalse($client->hasPermissionTo(SystemPermission::UsersAssignRole->value));
    }
}
