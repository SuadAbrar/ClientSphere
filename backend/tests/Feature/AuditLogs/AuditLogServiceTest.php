<?php

namespace Tests\Feature\AuditLogs;

use App\Enums\AuditAction;
use App\Models\AuditLog;
use App\Models\User;
use App\Services\AuditLogService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use RuntimeException;
use Tests\TestCase;

class AuditLogServiceTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_records_actor_auditable_values_metadata_and_timestamp(): void
    {
        $actor = User::factory()->create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
        ]);
        $target = User::factory()->create(['name' => 'Target User']);

        $log = app(AuditLogService::class)->record(
            AuditAction::UsersRolesUpdated,
            actor: $actor,
            auditable: $target,
            beforeValues: ['roles' => ['client']],
            afterValues: ['roles' => ['manager']],
            metadata: ['source' => 'test'],
        );

        $this->assertInstanceOf(AuditLog::class, $log);
        $this->assertSame(AuditAction::UsersRolesUpdated, $log->action);
        $this->assertSame($actor->id, $log->actor_id);
        $this->assertSame('Admin User', $log->actor_name);
        $this->assertSame('admin@example.com', $log->actor_email);
        $this->assertSame($target->getMorphClass(), $log->auditable_type);
        $this->assertSame($target->id, $log->auditable_id);
        $this->assertSame(['roles' => ['client']], $log->before_values);
        $this->assertSame(['roles' => ['manager']], $log->after_values);
        $this->assertSame(['source' => 'test'], $log->metadata);
        $this->assertNotNull($log->created_at);
        $this->assertDatabaseCount('audit_logs', 1);
    }

    public function test_it_redacts_sensitive_values_recursively(): void
    {
        $log = app(AuditLogService::class)->record(
            AuditAction::AuthLoginFailed,
            beforeValues: [
                'password' => 'secret-password',
                'password_confirmation' => 'secret-password',
            ],
            afterValues: [
                'safe' => 'visible',
                'nested' => [
                    'access_token' => 'access-token-value',
                    'Authorization' => 'Bearer authorization-value',
                    'session_id' => 'session-value',
                    'csrf_token' => 'csrf-value',
                    'client_secret' => 'secret-value',
                ],
            ],
            metadata: [
                'remember_token' => 'remember-value',
                'api_key' => 'api-key-value',
                'attempted_email' => 'user@example.com',
            ],
        );

        $this->assertInstanceOf(AuditLog::class, $log);
        $this->assertSame([
            'password' => '[REDACTED]',
            'password_confirmation' => '[REDACTED]',
        ], $log->before_values);
        $this->assertSame([
            'safe' => 'visible',
            'nested' => [
                'access_token' => '[REDACTED]',
                'Authorization' => '[REDACTED]',
                'session_id' => '[REDACTED]',
                'csrf_token' => '[REDACTED]',
                'client_secret' => '[REDACTED]',
            ],
        ], $log->after_values);
        $this->assertSame([
            'remember_token' => '[REDACTED]',
            'api_key' => '[REDACTED]',
            'attempted_email' => 'user@example.com',
        ], $log->metadata);

        $serialized = json_encode($log->getAttributes());

        $this->assertStringNotContainsString('secret-password', (string) $serialized);
        $this->assertStringNotContainsString('access-token-value', (string) $serialized);
        $this->assertStringNotContainsString('authorization-value', (string) $serialized);
        $this->assertStringNotContainsString('session-value', (string) $serialized);
        $this->assertStringNotContainsString('csrf-value', (string) $serialized);
        $this->assertStringNotContainsString('secret-value', (string) $serialized);
        $this->assertStringNotContainsString('remember-value', (string) $serialized);
        $this->assertStringNotContainsString('api-key-value', (string) $serialized);
    }

    public function test_failed_audit_write_does_not_throw_or_persist_a_record(): void
    {
        AuditLog::creating(static function (): void {
            throw new RuntimeException('Simulated audit failure.');
        });

        $result = null;

        try {
            $result = app(AuditLogService::class)->record(AuditAction::AuthLogout);
        } finally {
            AuditLog::flushEventListeners();
        }

        $this->assertNull($result);
        $this->assertDatabaseCount('audit_logs', 0);
    }

    public function test_actor_snapshot_is_kept_after_the_user_is_deleted(): void
    {
        $actor = User::factory()->create([
            'name' => 'Former Admin',
            'email' => 'former@example.com',
        ]);

        $log = app(AuditLogService::class)->record(
            AuditAction::AuthLogout,
            actor: $actor,
            auditable: $actor,
        );

        $this->assertInstanceOf(AuditLog::class, $log);

        $actor->delete();

        $log->refresh();

        $this->assertNull($log->actor_id);
        $this->assertSame('Former Admin', $log->actor_name);
        $this->assertSame('former@example.com', $log->actor_email);
    }
}
