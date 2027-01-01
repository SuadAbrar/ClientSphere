<?php

namespace Tests\Feature\AuditLogs;

use App\Enums\AuditAction;
use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use RuntimeException;
use Tests\TestCase;

class AuthenticationAuditTest extends TestCase
{
    use RefreshDatabase;

    private function stateful(): static
    {
        return $this->withHeader('Origin', 'http://localhost');
    }

    public function test_successful_login_is_audited_without_storing_the_password(): void
    {
        $user = User::factory()->create([
            'name' => 'Staff Member',
            'email' => 'staff@example.com',
            'password' => 'SuperSecret!123',
        ]);

        $this->stateful()->postJson('/api/v1/auth/login', [
            'email' => 'staff@example.com',
            'password' => 'SuperSecret!123',
        ])->assertOk();

        $log = AuditLog::query()->sole();

        $this->assertSame(AuditAction::AuthLoginSucceeded, $log->action);
        $this->assertSame($user->id, $log->actor_id);
        $this->assertSame('Staff Member', $log->actor_name);
        $this->assertSame('staff@example.com', $log->actor_email);
        $this->assertSame($user->getMorphClass(), $log->auditable_type);
        $this->assertSame($user->id, $log->auditable_id);
        $this->assertNull($log->before_values);
        $this->assertNull($log->after_values);
        $this->assertNull($log->metadata);
        $this->assertStringNotContainsString('SuperSecret!123', (string) json_encode($log->getAttributes()));
    }

    public function test_failed_login_for_existing_user_is_audited_without_credentials(): void
    {
        $user = User::factory()->create([
            'email' => 'staff@example.com',
            'password' => 'CorrectSecret!123',
        ]);

        $this->stateful()->postJson('/api/v1/auth/login', [
            'email' => 'staff@example.com',
            'password' => 'WrongSecret!456',
        ])->assertUnauthorized();

        $log = AuditLog::query()->sole();

        $this->assertSame(AuditAction::AuthLoginFailed, $log->action);
        $this->assertNull($log->actor_id);
        $this->assertNull($log->actor_name);
        $this->assertNull($log->actor_email);
        $this->assertSame($user->getMorphClass(), $log->auditable_type);
        $this->assertSame($user->id, $log->auditable_id);
        $this->assertSame(['attempted_email' => 'staff@example.com'], $log->metadata);

        $serialized = (string) json_encode($log->getAttributes());

        $this->assertStringNotContainsString('WrongSecret!456', $serialized);
        $this->assertStringNotContainsString('CorrectSecret!123', $serialized);
    }

    public function test_failed_login_for_unknown_email_is_audited_without_a_user_record(): void
    {
        $this->stateful()->postJson('/api/v1/auth/login', [
            'email' => 'missing@example.com',
            'password' => 'UnknownSecret!789',
        ])->assertUnauthorized();

        $log = AuditLog::query()->sole();

        $this->assertSame(AuditAction::AuthLoginFailed, $log->action);
        $this->assertNull($log->actor_id);
        $this->assertNull($log->auditable_type);
        $this->assertNull($log->auditable_id);
        $this->assertSame(['attempted_email' => 'missing@example.com'], $log->metadata);
        $this->assertStringNotContainsString('UnknownSecret!789', (string) json_encode($log->getAttributes()));
    }

    public function test_inactive_and_disabled_account_login_failures_are_audited(): void
    {
        foreach ([
            User::factory()->inactive()->create(['email' => 'inactive@example.com']),
            User::factory()->disabled()->create(['email' => 'disabled@example.com']),
        ] as $user) {
            $this->stateful()->postJson('/api/v1/auth/login', [
                'email' => $user->email,
                'password' => 'password',
            ])->assertUnauthorized();

            $log = AuditLog::query()
                ->where('auditable_id', $user->id)
                ->sole();

            $this->assertSame(AuditAction::AuthLoginFailed, $log->action);
            $this->assertSame(['attempted_email' => $user->email], $log->metadata);
        }

        $this->assertDatabaseCount('audit_logs', 2);
    }

    public function test_logout_is_audited_with_the_previously_authenticated_actor(): void
    {
        $user = User::factory()->create([
            'name' => 'Staff Member',
            'email' => 'staff@example.com',
        ]);

        $this->stateful()
            ->actingAs($user)
            ->postJson('/api/v1/auth/logout')
            ->assertOk();

        $log = AuditLog::query()->sole();

        $this->assertSame(AuditAction::AuthLogout, $log->action);
        $this->assertSame($user->id, $log->actor_id);
        $this->assertSame('Staff Member', $log->actor_name);
        $this->assertSame('staff@example.com', $log->actor_email);
        $this->assertSame($user->getMorphClass(), $log->auditable_type);
        $this->assertSame($user->id, $log->auditable_id);
    }

    public function test_validation_failures_are_not_audited(): void
    {
        $this->stateful()->postJson('/api/v1/auth/login', [
            'email' => 'staff@example.com',
        ])->assertStatus(422);

        $this->assertDatabaseCount('audit_logs', 0);
    }

    public function test_audit_failure_does_not_prevent_successful_login(): void
    {
        $user = User::factory()->create([
            'email' => 'staff@example.com',
            'password' => 'password',
        ]);

        AuditLog::creating(static function (): void {
            throw new RuntimeException('Simulated audit failure.');
        });

        try {
            $response = $this->stateful()->postJson('/api/v1/auth/login', [
                'email' => 'staff@example.com',
                'password' => 'password',
            ]);
        } finally {
            AuditLog::flushEventListeners();
        }

        $response
            ->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.id', $user->id);

        $this->assertAuthenticatedAs($user, 'web');
        $this->assertDatabaseCount('audit_logs', 0);
    }
}
