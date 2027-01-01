<?php

namespace Tests\Feature\Rbac;

use App\Enums\AuditAction;
use App\Enums\SystemRole;
use App\Models\AuditLog;
use App\Models\User;
use Database\Seeders\Rbac\SystemRoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class CreateSuperAdminCommandTest extends TestCase
{
    use RefreshDatabase;

    public function test_command_creates_an_active_super_administrator_with_a_hashed_password(): void
    {
        $this->seed(SystemRoleSeeder::class);

        $this->artisan('rbac:create-super-admin')
            ->expectsQuestion('Name', 'Admin User')
            ->expectsQuestion('Email', 'ADMIN@EXAMPLE.COM')
            ->expectsQuestion('Password', 'StrongPass!123')
            ->expectsQuestion('Confirm password', 'StrongPass!123')
            ->assertSuccessful();

        $user = User::query()->where('email', 'admin@example.com')->firstOrFail();

        $this->assertSame('Admin User', $user->name);
        $this->assertSame(User::STATUS_ACTIVE, $user->status);
        $this->assertNotSame('StrongPass!123', $user->password);
        $this->assertTrue(Hash::check('StrongPass!123', $user->password));
        $this->assertTrue($user->hasRole(SystemRole::SuperAdministrator->value));

        $log = AuditLog::query()->sole();

        $this->assertSame(AuditAction::UsersBootstrapped, $log->action);
        $this->assertNull($log->actor_id);
        $this->assertSame($user->getMorphClass(), $log->auditable_type);
        $this->assertSame($user->id, $log->auditable_id);
        $this->assertSame([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'status' => User::STATUS_ACTIVE,
            'roles' => [SystemRole::SuperAdministrator->value],
        ], $log->after_values);
        $this->assertStringNotContainsString(
            'StrongPass!123',
            (string) json_encode($log->getAttributes()),
        );
    }

    public function test_command_requires_the_super_administrator_role_seeder(): void
    {
        $this->artisan('rbac:create-super-admin')
            ->expectsOutput('Super Administrator role not found. Run the RBAC seeders first.')
            ->assertFailed();

        $this->assertDatabaseCount('users', 0);
    }

    public function test_command_refuses_when_an_active_super_administrator_exists_unless_forced(): void
    {
        $this->seed(SystemRoleSeeder::class);

        $existing = User::factory()->create();
        $existing->assignRole(SystemRole::SuperAdministrator->value);

        $this->artisan('rbac:create-super-admin')
            ->expectsOutput('An active Super Administrator already exists. Use --force to create another.')
            ->assertFailed();

        $this->assertDatabaseCount('users', 1);

        $this->artisan('rbac:create-super-admin', ['--force' => true])
            ->expectsQuestion('Name', 'Second Admin')
            ->expectsQuestion('Email', 'second-admin@example.com')
            ->expectsQuestion('Password', 'StrongPass!456')
            ->expectsQuestion('Confirm password', 'StrongPass!456')
            ->assertSuccessful();

        $this->assertDatabaseCount('users', 2);
        $this->assertTrue(
            User::query()->where('email', 'second-admin@example.com')->firstOrFail()
                ->hasRole(SystemRole::SuperAdministrator->value),
        );
    }

    public function test_command_rejects_weak_passwords_duplicate_emails_and_mismatched_confirmation(): void
    {
        $this->seed(SystemRoleSeeder::class);
        User::factory()->create(['email' => 'existing@example.com']);

        $this->artisan('rbac:create-super-admin')
            ->expectsQuestion('Name', 'Admin User')
            ->expectsQuestion('Email', 'ADMIN@EXAMPLE.COM')
            ->expectsQuestion('Password', 'weak')
            ->expectsQuestion('Confirm password', 'weak')
            ->assertFailed();

        $this->artisan('rbac:create-super-admin')
            ->expectsQuestion('Name', 'Admin User')
            ->expectsQuestion('Email', 'admin@example.com')
            ->expectsQuestion('Password', 'StrongPass!123')
            ->expectsQuestion('Confirm password', 'DifferentPass!123')
            ->assertFailed();

        $this->artisan('rbac:create-super-admin')
            ->expectsQuestion('Name', 'Admin User')
            ->expectsQuestion('Email', 'existing@example.com')
            ->expectsQuestion('Password', 'StrongPass!123')
            ->expectsQuestion('Confirm password', 'StrongPass!123')
            ->assertFailed();

        $this->assertDatabaseCount('users', 1);
        $this->assertDatabaseMissing('users', ['email' => 'admin@example.com']);
        $this->assertDatabaseCount('audit_logs', 0);
    }
}
