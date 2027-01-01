<?php

namespace App\Policies;

use App\Enums\SystemPermission;
use App\Enums\SystemRole;
use App\Models\User;

class UserPolicy
{
    /**
     * Determine whether the user can list users.
     */
    public function viewAny(User $actor): bool
    {
        return $actor->isActive()
            && $actor->hasPermissionTo(SystemPermission::UsersView->value);
    }

    /**
     * Determine whether the user can view a user account.
     */
    public function view(User $actor, User $user): bool
    {
        return $actor->isActive()
            && ($actor->is($user)
                || $actor->hasPermissionTo(SystemPermission::UsersView->value));
    }

    /**
     * Determine whether the user can create user accounts.
     */
    public function create(User $actor): bool
    {
        return $actor->isActive()
            && $actor->hasPermissionTo(SystemPermission::UsersCreate->value);
    }

    /**
     * Determine whether the user can update a user account.
     */
    public function update(User $actor, User $user): bool
    {
        return $actor->isActive()
            && $actor->hasPermissionTo(SystemPermission::UsersUpdate->value);
    }

    /**
     * Determine whether the user can deactivate a user account.
     */
    public function deactivate(User $actor, User $user): bool
    {
        return $actor->isActive()
            && $actor->hasPermissionTo(SystemPermission::UsersDeactivate->value);
    }

    /**
     * Determine whether the actor may replace the target user's roles.
     *
     * @param  array<int, string>  $roleNames
     */
    public function assignRoles(User $actor, User $target, array $roleNames = []): bool
    {
        if (! $actor->isActive() || $actor->is($target)) {
            return false;
        }

        if (! $actor->hasPermissionTo(SystemPermission::UsersAssignRole->value)) {
            return false;
        }

        $superAdministrator = SystemRole::SuperAdministrator->value;

        if (in_array($superAdministrator, $roleNames, true) || $target->hasRole($superAdministrator)) {
            return $actor->hasRole($superAdministrator);
        }

        return true;
    }
}
