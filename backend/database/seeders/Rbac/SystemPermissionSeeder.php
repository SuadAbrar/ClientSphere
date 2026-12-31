<?php

namespace Database\Seeders\Rbac;

use App\Enums\SystemPermission;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\PermissionRegistrar;

class SystemPermissionSeeder extends Seeder
{
    /**
     * Create the initial system permissions.
     */
    public function run(): void
    {
        foreach (SystemPermission::cases() as $permission) {
            Permission::findOrCreate($permission->value, 'web');
        }

        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }
}
