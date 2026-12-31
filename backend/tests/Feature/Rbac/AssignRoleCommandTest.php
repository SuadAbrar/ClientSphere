<?php

namespace Tests\Feature\Rbac;

use App\Enums\SystemRole;
use App\Models\User;
use Database\Seeders\Rbac\RolePermissionSeeder;
use Database\Seeders\Rbac\SystemPermissionSeeder;
use Database\Seeders\Rbac\SystemRoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class AssignRoleCommandTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(SystemRoleSeeder::class);
        $this->seed(SystemPermissionSeeder::class);
        $this->seed(RolePermissionSeeder::class);
    }

    public function test_command_assigns_a_valid_role_to_an_existing_user(): void
    {
        $user = User::factory()->create(['email' => 'admin@example.com']);

        $this->artisan('rbac:assign-role', [
            'email' => 'ADMIN@example.com',
            'role' => SystemRole::SuperAdministrator->value,
        ])->assertExitCode(0);

        $this->assertTrue($user->fresh()->hasRole(SystemRole::SuperAdministrator->value));
    }

    public function test_command_is_idempotent_for_existing_assignments(): void
    {
        $user = User::factory()->create(['email' => 'manager@example.com']);

        $this->artisan('rbac:assign-role', [
            'email' => 'manager@example.com',
            'role' => SystemRole::Manager->value,
        ])->assertExitCode(0);

        $this->artisan('rbac:assign-role', [
            'email' => 'manager@example.com',
            'role' => SystemRole::Manager->value,
        ])->assertExitCode(0);

        $this->assertSame(1, $user->roles()->count());
    }

    public function test_command_fails_for_a_missing_user_without_creating_an_account(): void
    {
        $userCount = User::count();

        $this->artisan('rbac:assign-role', [
            'email' => 'missing@example.com',
            'role' => SystemRole::Manager->value,
        ])->assertExitCode(1);

        $this->assertSame($userCount, User::count());
    }

    public function test_command_fails_for_unknown_or_wrong_guard_roles(): void
    {
        $user = User::factory()->create(['email' => 'staff@example.com']);

        $this->artisan('rbac:assign-role', [
            'email' => 'staff@example.com',
            'role' => 'not-a-role',
        ])->assertExitCode(1);

        Role::create(['name' => 'external-role', 'guard_name' => 'api']);

        $this->artisan('rbac:assign-role', [
            'email' => 'staff@example.com',
            'role' => 'external-role',
        ])->assertExitCode(1);

        $this->assertSame(0, $user->roles()->count());
    }
}
