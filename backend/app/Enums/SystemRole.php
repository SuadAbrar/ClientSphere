<?php

namespace App\Enums;

enum SystemRole: string
{
    case SuperAdministrator = 'super-administrator';
    case Manager = 'manager';
    case SalesStaff = 'sales-staff';
    case SupportStaff = 'support-staff';
    case FinanceStaff = 'finance-staff';
    case Client = 'client';

    /**
     * Get the human-readable label for the role.
     */
    public function label(): string
    {
        return match ($this) {
            self::SuperAdministrator => 'Super Administrator',
            self::Manager => 'Manager',
            self::SalesStaff => 'Sales Staff',
            self::SupportStaff => 'Support Staff',
            self::FinanceStaff => 'Finance Staff',
            self::Client => 'Client',
        };
    }
}
