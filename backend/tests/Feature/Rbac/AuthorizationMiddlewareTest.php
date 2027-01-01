<?php

namespace Tests\Feature\Rbac;

use App\Enums\SystemRole;
use App\Models\User;
use App\Services\ApiResponse;
use Database\Seeders\Rbac\RolePermissionSeeder;
use Database\Seeders\Rbac\SystemPermissionSeeder;
use Database\Seeders\Rbac\SystemRoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Route;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class AuthorizationMiddlewareTest extends TestCase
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

    private function registerRoute(string $path, array $middleware): void
    {
        Route::middleware($middleware)
            ->get("/api/v1/_test/{$path}", fn () => ApiResponse::success(['ok' => true]));
    }

    public function test_permission_middleware_returns_401_for_guests_and_403_for_unauthorized_users(): void
    {
        $this->registerRoute('permission', [
            'auth:sanctum',
            'account.active',
            'permission:users.view',
        ]);

        $this->stateful()
            ->getJson('/api/v1/_test/permission')
            ->assertUnauthorized()
            ->assertJsonPath('success', false)
            ->assertJsonPath('message', 'Unauthenticated.')
            ->assertJsonPath('errors', []);

        $sales = User::factory()->create();
        $sales->assignRole(SystemRole::SalesStaff->value);

        $this->stateful()
            ->actingAs($sales)
            ->getJson('/api/v1/_test/permission')
            ->assertForbidden()
            ->assertJsonPath('success', false)
            ->assertJsonPath('message', 'Forbidden.')
            ->assertJsonPath('errors', [])
            ->assertJsonMissing(['message' => 'users.view']);

        $manager = User::factory()->create();
        $manager->assignRole(SystemRole::Manager->value);

        $this->stateful()
            ->actingAs($manager)
            ->getJson('/api/v1/_test/permission')
            ->assertOk()
            ->assertJsonPath('data.ok', true);
    }

    public function test_role_middleware_enforces_role_membership(): void
    {
        $this->registerRoute('role', [
            'auth:sanctum',
            'account.active',
            'role:super-administrator',
        ]);

        $manager = User::factory()->create();
        $manager->assignRole(SystemRole::Manager->value);

        $this->stateful()
            ->actingAs($manager)
            ->getJson('/api/v1/_test/role')
            ->assertForbidden()
            ->assertJsonPath('message', 'Forbidden.');

        $superAdmin = User::factory()->create();
        $superAdmin->assignRole(SystemRole::SuperAdministrator->value);

        $this->stateful()
            ->actingAs($superAdmin)
            ->getJson('/api/v1/_test/role')
            ->assertOk();
    }

    public function test_role_or_permission_middleware_accepts_either_condition(): void
    {
        $this->registerRoute('role-or-permission', [
            'auth:sanctum',
            'account.active',
            'role_or_permission:super-administrator|users.view',
        ]);

        $manager = User::factory()->create();
        $manager->assignRole(SystemRole::Manager->value);

        $this->stateful()
            ->actingAs($manager)
            ->getJson('/api/v1/_test/role-or-permission')
            ->assertOk();

        $client = User::factory()->create();
        $client->assignRole(SystemRole::Client->value);

        $this->stateful()
            ->actingAs($client)
            ->getJson('/api/v1/_test/role-or-permission')
            ->assertForbidden();
    }

    public function test_inactive_and_disabled_users_are_rejected_before_authorization(): void
    {
        $this->registerRoute('active', [
            'auth:sanctum',
            'account.active',
            'role:super-administrator',
        ]);

        foreach ([User::STATUS_INACTIVE, User::STATUS_DISABLED] as $status) {
            $user = User::factory()->create(['status' => $status]);
            $user->assignRole(SystemRole::SuperAdministrator->value);

            $this->stateful()
                ->actingAs($user)
                ->getJson('/api/v1/_test/active')
                ->assertUnauthorized()
                ->assertJsonPath('message', 'Unauthenticated.');
        }
    }

    public function test_policy_denial_returns_consistent_forbidden_response(): void
    {
        $roleAssigner = User::factory()->create();
        $customRole = Role::create([
            'name' => 'role-assigner',
            'guard_name' => 'web',
        ]);
        $customRole->givePermissionTo('users.assign-role');
        $roleAssigner->assignRole($customRole);

        $this->stateful()
            ->actingAs($roleAssigner)
            ->putJson("/api/v1/users/{$roleAssigner->id}/roles", ['roles' => ['manager']])
            ->assertForbidden()
            ->assertJsonPath('success', false)
            ->assertJsonPath('message', 'Forbidden.')
            ->assertJsonPath('errors', []);
    }
}
