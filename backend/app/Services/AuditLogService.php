<?php

namespace App\Services;

use App\Enums\AuditAction;
use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Throwable;

class AuditLogService
{
    private const REDACTED = '[REDACTED]';

    /**
     * @var array<int, string>
     */
    private const SENSITIVE_KEY_FRAGMENTS = [
        'password',
        'token',
        'secret',
        'authorization',
        'cookie',
        'session',
        'csrf',
        'api_key',
        'apikey',
        'private_key',
        'privatekey',
        'remember',
        'credential',
        'passphrase',
    ];

    /**
     * Record an audit event without interrupting the calling operation.
     *
     * @param  array<string, mixed>  $beforeValues
     * @param  array<string, mixed>  $afterValues
     * @param  array<string, mixed>  $metadata
     */
    public function record(
        AuditAction $action,
        ?User $actor = null,
        ?Model $auditable = null,
        array $beforeValues = [],
        array $afterValues = [],
        array $metadata = [],
    ): ?AuditLog {
        try {
            $beforeValues = $this->sanitize($beforeValues);
            $afterValues = $this->sanitize($afterValues);
            $metadata = $this->sanitize($metadata);
            $hasAuditable = $auditable !== null && $auditable->exists;

            return AuditLog::query()->create([
                'actor_id' => $actor?->getKey(),
                'actor_name' => $actor?->name,
                'actor_email' => $actor?->email,
                'action' => $action,
                'auditable_type' => $hasAuditable ? $auditable->getMorphClass() : null,
                'auditable_id' => $hasAuditable ? $auditable->getKey() : null,
                'before_values' => $beforeValues === [] ? null : $beforeValues,
                'after_values' => $afterValues === [] ? null : $afterValues,
                'metadata' => $metadata === [] ? null : $metadata,
                'created_at' => now(),
            ]);
        } catch (Throwable $exception) {
            report($exception);

            return null;
        }
    }

    /**
     * Recursively redact sensitive keys from data intended for storage.
     *
     * @param  array<mixed>  $data
     * @return array<mixed>
     */
    private function sanitize(array $data): array
    {
        $sanitized = [];

        foreach ($data as $key => $value) {
            if (is_string($key) && $this->isSensitiveKey($key)) {
                $sanitized[$key] = self::REDACTED;

                continue;
            }

            $sanitized[$key] = is_array($value) ? $this->sanitize($value) : $value;
        }

        return $sanitized;
    }

    /**
     * Determine whether a key may contain sensitive information.
     */
    private function isSensitiveKey(string $key): bool
    {
        $normalized = strtolower($key);

        foreach (self::SENSITIVE_KEY_FRAGMENTS as $fragment) {
            if (str_contains($normalized, $fragment)) {
                return true;
            }
        }

        return false;
    }
}
