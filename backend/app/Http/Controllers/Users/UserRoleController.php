<?php

namespace App\Http\Controllers\Users;

use App\Enums\AuditAction;
use App\Http\Controllers\Controller;
use App\Http\Requests\Users\UpdateUserRolesRequest;
use App\Http\Resources\UserResource;
use App\Models\User;
use App\Services\ApiResponse;
use App\Services\AuditLogService;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;

class UserRoleController extends Controller
{
    public function __construct(private readonly AuditLogService $auditLog) {}

    /**
     * Replace a user's assigned roles.
     */
    public function update(UpdateUserRolesRequest $request, User $user): JsonResponse
    {
        $roles = $request->validated('roles');

        Gate::forUser($request->user())->authorize('assignRoles', [$user, $roles]);

        $beforeRoles = $user->getRoleNames()->sort()->values()->all();

        DB::transaction(function () use ($user, $roles): void {
            $user->syncRoles($roles);
        });

        $user->refresh()->load(['roles.permissions', 'permissions']);

        $afterRoles = $user->getRoleNames()->sort()->values()->all();

        $this->auditLog->record(
            AuditAction::UsersRolesUpdated,
            actor: $request->user(),
            auditable: $user,
            beforeValues: ['roles' => $beforeRoles],
            afterValues: ['roles' => $afterRoles],
        );

        return ApiResponse::success(
            new UserResource($user),
            'User roles updated successfully',
        );
    }
}
