<?php

namespace App\Policies;

use App\Enums\SystemPermission;
use App\Models\AuditLog;
use App\Models\User;

class AuditLogPolicy
{
    /**
     * Determine whether the user can list audit logs.
     */
    public function viewAny(User $actor): bool
    {
        return $actor->isActive()
            && $actor->hasPermissionTo(SystemPermission::AuditLogsView->value);
    }

    /**
     * Determine whether the user can view an audit log record.
     */
    public function view(User $actor, AuditLog $auditLog): bool
    {
        return $actor->isActive()
            && $actor->hasPermissionTo(SystemPermission::AuditLogsView->value);
    }
}
