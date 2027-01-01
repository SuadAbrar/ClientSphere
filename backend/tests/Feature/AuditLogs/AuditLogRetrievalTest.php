<?php

namespace Tests\Feature\AuditLogs;

use App\Enums\AuditAction;
use App\Enums\SystemRole;
use App\Models\User;
use App\Services\AuditLogService;
use Database\Seeders\Rbac\RolePermissionSeeder;
use Database\Seeders\Rbac\SystemPermissionSeeder;
use Database\Seeders\Rbac\SystemRoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class AuditLogRetrievalTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(SystemRoleSeeder::class);
        $this->seed(SystemPermissionSeeder::class);
        $this->seed(RolePermissionSeeder::class);
    }

    protected function tearDown(): void
    {
        Carbon::setTestNow();

        parent::tearDown();
    }

    private function stateful(): static
    {
        return $this->withHeader('Origin', 'http://localhost');
    }

    private function superAdministrator(): User
    {
        $user = User::factory()->create();
        $user->assignRole(SystemRole::SuperAdministrator->value);

        return $user;
    }

    public function test_guest_cannot_retrieve_audit_logs(): void
    {
        $log = app(AuditLogService::class)->record(AuditAction::AuthLogout);

        $this->stateful()
            ->getJson('/api/v1/audit-logs')
            ->assertUnauthorized()
            ->assertJsonPath('success', false)
            ->assertJsonPath('message', 'Unauthenticated.');

        $this->stateful()
            ->getJson("/api/v1/audit-logs/{$log->id}")
            ->assertUnauthorized();
    }

    public function test_roles_without_audit_log_permission_are_forbidden(): void
    {
        $log = app(AuditLogService::class)->record(AuditAction::AuthLogout);

        foreach ([
            SystemRole::Manager,
            SystemRole::SalesStaff,
            SystemRole::SupportStaff,
            SystemRole::FinanceStaff,
            SystemRole::Client,
        ] as $role) {
            $user = User::factory()->create();
            $user->assignRole($role->value);

            $this->stateful()
                ->actingAs($user)
                ->getJson('/api/v1/audit-logs')
                ->assertForbidden()
                ->assertJsonPath('message', 'Forbidden.');

            $this->stateful()
                ->actingAs($user)
                ->getJson("/api/v1/audit-logs/{$log->id}")
                ->assertForbidden();
        }
    }

    public function test_inactive_and_disabled_super_administrators_are_rejected(): void
    {
        $log = app(AuditLogService::class)->record(AuditAction::AuthLogout);

        foreach ([User::STATUS_INACTIVE, User::STATUS_DISABLED] as $status) {
            $user = User::factory()->create(['status' => $status]);
            $user->assignRole(SystemRole::SuperAdministrator->value);

            $this->stateful()
                ->actingAs($user)
                ->getJson('/api/v1/audit-logs')
                ->assertUnauthorized();

            $this->stateful()
                ->actingAs($user)
                ->getJson("/api/v1/audit-logs/{$log->id}")
                ->assertUnauthorized();
        }
    }

    public function test_super_administrator_can_list_and_view_audit_logs_with_redacted_values(): void
    {
        $admin = $this->superAdministrator();
        $service = app(AuditLogService::class);

        Carbon::setTestNow('2026-12-30 09:00:00');
        $older = $service->record(
            AuditAction::AuthLogout,
            actor: $admin,
            auditable: $admin,
        );

        Carbon::setTestNow('2026-12-31 10:00:00');
        $newer = $service->record(
            AuditAction::AuthLoginFailed,
            metadata: [
                'attempted_email' => 'user@example.com',
                'password' => 'must-not-leak',
            ],
        );

        $list = $this->stateful()
            ->actingAs($admin)
            ->getJson('/api/v1/audit-logs')
            ->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('message', 'Audit logs retrieved successfully')
            ->assertJsonPath('data.meta.current_page', 1)
            ->assertJsonPath('data.meta.per_page', 20)
            ->assertJsonPath('data.meta.last_page', 1)
            ->assertJsonPath('data.meta.total', 2)
            ->assertJsonPath('data.items.0.id', $newer->id)
            ->assertJsonPath('data.items.1.id', $older->id)
            ->assertJsonPath('data.items.0.actor', null)
            ->assertJsonPath('data.items.0.metadata.password', '[REDACTED]')
            ->assertJsonPath('data.items.1.actor.id', $admin->id)
            ->assertJsonPath('data.items.1.actor.name', $admin->name)
            ->assertJsonPath('data.items.1.actor.email', $admin->email)
            ->assertJsonPath('data.items.1.auditable.type', $admin->getMorphClass())
            ->assertJsonPath('data.items.1.auditable.id', $admin->id);

        $this->assertStringNotContainsString(
            'must-not-leak',
            (string) json_encode($list->json('data')),
        );

        $this->stateful()
            ->actingAs($admin)
            ->getJson("/api/v1/audit-logs/{$older->id}")
            ->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('message', 'Audit log retrieved successfully')
            ->assertJsonPath('data.id', $older->id)
            ->assertJsonPath('data.action', AuditAction::AuthLogout->value)
            ->assertJsonPath('data.actor.id', $admin->id)
            ->assertJsonPath('data.before', null)
            ->assertJsonPath('data.after', null);
    }

    public function test_audit_log_listing_supports_filters_and_pagination(): void
    {
        $admin = $this->superAdministrator();
        $target = User::factory()->create();
        $service = app(AuditLogService::class);

        Carbon::setTestNow('2026-12-29 09:00:00');
        $service->record(AuditAction::AuthLogout, actor: $admin, auditable: $admin);

        Carbon::setTestNow('2026-12-30 09:00:00');
        $service->record(
            AuditAction::UsersRolesUpdated,
            actor: $admin,
            auditable: $target,
            beforeValues: ['roles' => ['client']],
            afterValues: ['roles' => ['manager']],
        );

        Carbon::setTestNow('2026-12-31 09:00:00');
        $service->record(AuditAction::AuthLoginFailed, metadata: ['attempted_email' => 'x@example.com']);

        $this->stateful()
            ->actingAs($admin)
            ->getJson('/api/v1/audit-logs?action=users.roles.updated')
            ->assertOk()
            ->assertJsonPath('data.meta.total', 1)
            ->assertJsonPath('data.items.0.action', AuditAction::UsersRolesUpdated->value);

        $this->stateful()
            ->actingAs($admin)
            ->getJson("/api/v1/audit-logs?actor_id={$admin->id}")
            ->assertOk()
            ->assertJsonPath('data.meta.total', 2);

        $this->stateful()
            ->actingAs($admin)
            ->getJson('/api/v1/audit-logs?auditable_type='.urlencode($target->getMorphClass())."&auditable_id={$target->id}")
            ->assertOk()
            ->assertJsonPath('data.meta.total', 1)
            ->assertJsonPath('data.items.0.auditable.id', $target->id);

        $this->stateful()
            ->actingAs($admin)
            ->getJson('/api/v1/audit-logs?from=2026-12-30&to=2026-12-30')
            ->assertOk()
            ->assertJsonPath('data.meta.total', 1)
            ->assertJsonPath('data.items.0.action', AuditAction::UsersRolesUpdated->value);

        $this->stateful()
            ->actingAs($admin)
            ->getJson('/api/v1/audit-logs?per_page=2&page=2')
            ->assertOk()
            ->assertJsonPath('data.meta.per_page', 2)
            ->assertJsonPath('data.meta.last_page', 2)
            ->assertJsonPath('data.meta.total', 3)
            ->assertJsonCount(1, 'data.items');

        $this->stateful()
            ->actingAs($admin)
            ->getJson('/api/v1/audit-logs?action=not-a-valid-action')
            ->assertStatus(422)
            ->assertJsonPath('message', 'Validation failed');

        $this->stateful()
            ->actingAs($admin)
            ->getJson('/api/v1/audit-logs?per_page=101')
            ->assertStatus(422);

        $this->stateful()
            ->actingAs($admin)
            ->getJson('/api/v1/audit-logs?from=2026-12-31&to=2026-12-30')
            ->assertStatus(422);
    }

    public function test_audit_logs_cannot_be_modified_or_deleted_through_the_api(): void
    {
        $admin = $this->superAdministrator();
        $log = app(AuditLogService::class)->record(
            AuditAction::AuthLogout,
            actor: $admin,
            auditable: $admin,
        );

        $this->stateful()
            ->actingAs($admin)
            ->postJson('/api/v1/audit-logs', ['action' => 'auth.logout'])
            ->assertStatus(405);

        $this->stateful()
            ->actingAs($admin)
            ->putJson("/api/v1/audit-logs/{$log->id}", ['action' => 'auth.logout'])
            ->assertStatus(405);

        $this->stateful()
            ->actingAs($admin)
            ->deleteJson("/api/v1/audit-logs/{$log->id}")
            ->assertStatus(405);

        $this->assertDatabaseCount('audit_logs', 1);
        $this->assertDatabaseHas('audit_logs', [
            'id' => $log->id,
            'action' => AuditAction::AuthLogout->value,
        ]);
    }
}
