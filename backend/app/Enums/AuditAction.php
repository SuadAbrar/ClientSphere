<?php

namespace App\Enums;

enum AuditAction: string
{
    case AuthLoginSucceeded = 'auth.login.succeeded';
    case AuthLoginFailed = 'auth.login.failed';
    case AuthLogout = 'auth.logout';
    case UsersBootstrapped = 'users.bootstrapped';
    case UsersRolesUpdated = 'users.roles.updated';
    case CompanySettingsUpdated = 'company-settings.updated';
    case CompanySettingsLogoUpdated = 'company-settings.logo.updated';
    case CompanySettingsLogoRemoved = 'company-settings.logo.removed';
}
