<?php

namespace Database\Seeders\Rbac;

use App\Enums\SystemPermission;
use App\Enums\SystemRole;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RolePermissionSeeder extends Seeder
{
    /**
     * Assign the explicit initial permission matrix to the system roles.
     */
    public function run(): void
    {
        $matrix = $this->matrix();

        foreach (SystemRole::cases() as $role) {
            Role::findByName($role->value, 'web')
                ->syncPermissions($matrix[$role->value]);
        }

        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }

    /**
     * Define the initial role-to-permission matrix.
     *
     * @return array<string, array<int, string>>
     */
    private function matrix(): array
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
