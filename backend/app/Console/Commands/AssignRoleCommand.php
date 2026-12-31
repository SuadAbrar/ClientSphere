<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class AssignRoleCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'rbac:assign-role
                            {email : The email address of an existing user}
                            {role : The identifier of an existing system role}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Assign an existing system role to an existing user account';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $email = Str::lower(trim((string) $this->argument('email')));
        $roleName = trim((string) $this->argument('role'));

        $user = User::query()->where('email', $email)->first();

        if (! $user) {
            $this->error('User not found.');

            return self::FAILURE;
        }

        $role = Role::query()
            ->where('name', $roleName)
            ->where('guard_name', 'web')
            ->first();

        if (! $role) {
            $this->error('Role not found for the web guard.');

            return self::FAILURE;
        }

        $user->assignRole($role);
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        $this->info("Assigned role [{$role->name}] to user [{$user->email}].");

        return self::SUCCESS;
    }
}
