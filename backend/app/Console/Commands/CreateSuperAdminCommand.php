<?php

namespace App\Console\Commands;

use App\Enums\AuditAction;
use App\Enums\SystemRole;
use App\Models\User;
use App\Services\AuditLogService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class CreateSuperAdminCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'rbac:create-super-admin
                            {--force : Create another Super Administrator when an active one already exists}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Create the initial active Super Administrator account interactively';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $role = Role::query()
            ->where('name', SystemRole::SuperAdministrator->value)
            ->where('guard_name', 'web')
            ->first();

        if (! $role) {
            $this->error('Super Administrator role not found. Run the RBAC seeders first.');

            return self::FAILURE;
        }

        $superAdministratorExists = User::query()
            ->where('status', User::STATUS_ACTIVE)
            ->whereHas('roles', function ($query): void {
                $query->where('roles.name', SystemRole::SuperAdministrator->value)
                    ->where('roles.guard_name', 'web');
            })
            ->exists();

        if ($superAdministratorExists && ! $this->option('force')) {
            $this->error('An active Super Administrator already exists. Use --force to create another.');

            return self::FAILURE;
        }

        if (! $this->input->isInteractive()) {
            $this->error('This command must be run interactively in a terminal.');

            return self::FAILURE;
        }

        $name = trim((string) $this->ask('Name'));
        $email = Str::lower(trim((string) $this->ask('Email')));
        $password = (string) $this->secret('Password');
        $confirmation = (string) $this->secret('Confirm password');

        $validator = Validator::make([
            'name' => $name,
            'email' => $email,
            'password' => $password,
            'password_confirmation' => $confirmation,
        ], [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users', 'email')],
            'password' => [
                'required',
                'string',
                'confirmed',
                Password::min(12)->mixedCase()->numbers()->symbols(),
            ],
        ]);

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $error) {
                $this->error($error);
            }

            return self::FAILURE;
        }

        $user = DB::transaction(function () use ($name, $email, $password, $role): User {
            $user = User::create([
                'name' => $name,
                'email' => $email,
                'password' => $password,
                'status' => User::STATUS_ACTIVE,
            ]);

            $user->assignRole($role);

            return $user;
        });

        app(PermissionRegistrar::class)->forgetCachedPermissions();

        app(AuditLogService::class)->record(
            AuditAction::UsersBootstrapped,
            auditable: $user,
            afterValues: [
                'name' => $user->name,
                'email' => $user->email,
                'status' => $user->status,
                'roles' => [SystemRole::SuperAdministrator->value],
            ],
        );

        $this->info("Created Super Administrator [{$user->email}].");

        return self::SUCCESS;
    }
}
