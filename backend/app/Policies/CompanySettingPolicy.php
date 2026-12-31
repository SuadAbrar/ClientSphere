<?php

namespace App\Policies;

use App\Enums\SystemPermission;
use App\Models\CompanySetting;
use App\Models\User;

class CompanySettingPolicy
{
    /**
     * Determine whether the user can view company settings.
     */
    public function view(User $actor, CompanySetting $settings): bool
    {
        return $actor->isActive()
            && $actor->hasPermissionTo(SystemPermission::SettingsView->value);
    }

    /**
     * Determine whether the user can update company settings and logo.
     */
    public function update(User $actor, CompanySetting $settings): bool
    {
        return $actor->isActive()
            && $actor->hasPermissionTo(SystemPermission::SettingsUpdate->value);
    }
}
