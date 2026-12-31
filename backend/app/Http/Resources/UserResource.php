<?php

namespace App\Http\Resources;

use App\Enums\SystemRole;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Str;

/**
 * @mixin User
 */
class UserResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        /** @var User $user */
        $user = $this->resource;
        $user->loadMissing(['roles.permissions', 'permissions']);

        $roles = $user->roles
            ->map(static fn ($role): array => [
                'name' => $role->name,
                'label' => SystemRole::tryFrom($role->name)?->label() ?? Str::headline($role->name),
            ])
            ->sortBy('name')
            ->values()
            ->all();

        $permissions = $user->getAllPermissions()
            ->pluck('name')
            ->unique()
            ->sort()
            ->values()
            ->all();

        return [
            'id' => $this->id,
            'name' => $this->name,
            'email' => $this->email,
            'email_verified_at' => $this->email_verified_at?->toISOString(),
            'status' => $this->status,
            'roles' => $roles,
            'permissions' => $permissions,
            'created_at' => $this->created_at?->toISOString(),
            'updated_at' => $this->updated_at?->toISOString(),
        ];
    }
}
