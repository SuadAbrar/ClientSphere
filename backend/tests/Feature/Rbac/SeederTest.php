<?php

namespace Tests\Feature\Rbac;

use App\Enums\SystemPermission;
use App\Enums\SystemRole;
use Database\Seeders\Rbac\RolePermissionSeeder;
use Database\Seeders\Rbac\SystemPermissionSeeder;
use Database\Seeders\Rbac\SystemRoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class SeederTest extends TestCase
{
    use RefreshDatabase;

    private function seedRbac(): void
    {
        $this->seed(SystemRoleSeeder::class);
        $this->seed(SystemPermissionSeeder::class);
        $this->seed(RolePermissionSeeder::class);
    }

    public function test_spatie_permission_tables_exist(): void
    {
        foreach ([
            'permissions',
            'roles',
            'model_has_permissions',
            'model_has_roles',
            'role_has_permissions',
        ] as $table) {
            $this->assertTrue(Schema::hasTable($table), "Missing table [{$table}].");
        }
    }

    public function test_all_six_system_roles_are_created_for_the_web_guard(): void
    {
        $this->seed(SystemRoleSeeder::class);

        $expected = array_map(
            static fn (SystemRole $role): string => $role->value,
            SystemRole::cases(),
        );

        $actual = Role::query()
            ->where('guard_name', 'web')
            ->orderBy('name')
            ->pluck('name')
            ->all();

        sort($expected);

        $this->assertSame($expected, $actual);
        $this->assertCount(6, Role::all());
    }

    public function test_initial_permissions_follow_the_naming_convention_and_use_the_web_guard(): void
    {
        $this->seed(SystemPermissionSeeder::class);

        $permissions = Permission::all();

        $this->assertCount(count(SystemPermission::cases()), $permissions);

        foreach ($permissions as $permission) {
            $this->assertSame('web', $permission->guard_name);
            $this->assertMatchesRegularExpression(
                '/^[a-z][a-z0-9-]*(\.[a-z][a-z0-9-]*)+$/',
                $permission->name,
            );
        }
    }

    public function test_role_permission_matrix_matches_the_approved_assignments(): void
    {
        $this->seedRbac();

        foreach ($this->expectedMatrix() as $roleName => $expectedPermissions) {
            $actualPermissions = Role::findByName($roleName, 'web')
                ->permissions()
                ->pluck('name')
                ->sort()
                ->values()
                ->all();

            sort($expectedPermissions);

            $this->assertSame($expectedPermissions, $actualPermissions, "Matrix mismatch for [{$roleName}].");
        }
    }

    public function test_repeated_seeding_is_idempotent_and_does_not_duplicate_records(): void
    {
        $this->seedRbac();
        $this->seedRbac();

        $this->assertSame(6, Role::count());
        $this->assertSame(count(SystemPermission::cases()), Permission::count());
        $this->assertSame(41, DB::table('role_has_permissions')->count());

        foreach ($this->expectedMatrix() as $roleName => $expectedPermissions) {
            $actualPermissions = Role::findByName($roleName, 'web')
                ->permissions()
                ->pluck('name')
                ->sort()
                ->values()
                ->all();

            sort($expectedPermissions);

            $this->assertSame($expectedPermissions, $actualPermissions);
        }
    }

    /**
     * @return array<string, array<int, string>>
     */
    private function expectedMatrix(): array
    {
        $permission = static fn (SystemPermission $permission): string => $permission->value;

        return [
            SystemRole::SuperAdministrator->value => array_map(
                static fn (SystemPermission $permission): string => $permission->value,
                SystemPermission::cases(),
            ),
            SystemRole::Manager->value => [
                $permission(SystemPermission::UsersView),
                $permission(SystemPermission::SettingsView),
                $permission(SystemPermission::ClientsView),
                $permission(SystemPermission::ClientsCreate),
                $permission(SystemPermission::ClientsUpdate),
                $permission(SystemPermission::ClientsArchive),
                $permission(SystemPermission::ContactsView),
                $permission(SystemPermission::ContactsCreate),
                $permission(SystemPermission::ContactsUpdate),
                $permission(SystemPermission::ContactsArchive),
            ],
            SystemRole::SalesStaff->value => [
                $permission(SystemPermission::ClientsView),
                $permission(SystemPermission::ClientsCreate),
                $permission(SystemPermission::ClientsUpdate),
                $permission(SystemPermission::ContactsView),
                $permission(SystemPermission::ContactsCreate),
                $permission(SystemPermission::ContactsUpdate),
            ],
            SystemRole::SupportStaff->value => [
                $permission(SystemPermission::ClientsView),
                $permission(SystemPermission::ContactsView),
                $permission(SystemPermission::ContactsUpdate),
            ],
            SystemRole::FinanceStaff->value => [],
            SystemRole::Client->value => [],
        ];
    }
}
