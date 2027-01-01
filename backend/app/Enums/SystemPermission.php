<?php

namespace App\Enums;

enum SystemPermission: string
{
    // User and access management
    case UsersView = 'users.view';
    case UsersCreate = 'users.create';
    case UsersUpdate = 'users.update';
    case UsersDeactivate = 'users.deactivate';
    case UsersAssignRole = 'users.assign-role';
    case RolesView = 'roles.view';
    case RolesCreate = 'roles.create';
    case RolesUpdate = 'roles.update';
    case RolesAssignPermission = 'roles.assign-permission';
    case PermissionsView = 'permissions.view';
    case PermissionsManage = 'permissions.manage';

    // Company settings
    case SettingsView = 'settings.view';
    case SettingsUpdate = 'settings.update';

    // Audit logging
    case AuditLogsView = 'audit-logs.view';

    // Client management foundation
    case ClientsView = 'clients.view';
    case ClientsCreate = 'clients.create';
    case ClientsUpdate = 'clients.update';
    case ClientsArchive = 'clients.archive';
    case ContactsView = 'contacts.view';
    case ContactsCreate = 'contacts.create';
    case ContactsUpdate = 'contacts.update';
    case ContactsArchive = 'contacts.archive';
}
