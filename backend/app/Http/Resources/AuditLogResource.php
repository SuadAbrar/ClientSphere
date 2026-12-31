<?php

namespace App\Http\Resources;

use App\Enums\AuditAction;
use App\Models\AuditLog;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin AuditLog
 */
class AuditLogResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $hasActor = $this->actor_id !== null
            || $this->actor_name !== null
            || $this->actor_email !== null;

        $hasAuditable = $this->auditable_type !== null
            && $this->auditable_id !== null;

        return [
            'id' => $this->id,
            'action' => $this->action instanceof AuditAction
                ? $this->action->value
                : $this->action,
            'actor' => $hasActor ? [
                'id' => $this->actor_id,
                'name' => $this->actor_name,
                'email' => $this->actor_email,
            ] : null,
            'auditable' => $hasAuditable ? [
                'type' => $this->auditable_type,
                'id' => $this->auditable_id,
            ] : null,
            'before' => $this->before_values,
            'after' => $this->after_values,
            'metadata' => $this->metadata,
            'created_at' => $this->created_at?->toISOString(),
        ];
    }
}
