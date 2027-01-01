# ClientSphere Backend

Laravel REST API for the ClientSphere CRM and Business Management Platform. It provides the backend foundation for authentication, role-based access control, company settings, and future business modules.

## Current scope

- API routing under `/api/v1` with a health endpoint.
- Stateful SPA authentication with Laravel Sanctum and session cookies.
- Account status enforcement for `active`, `inactive`, and `disabled` users.
- Role and permission management with Spatie Laravel Permission.
- Company settings storage, retrieval, updates, and logo management.
- Consistent JSON responses through `App\Services\ApiResponse`.
- Automated authentication, RBAC, and company settings tests.

Business modules remain placeholders for future development.

## Prerequisites

- PHP `^8.3` with the extensions required by Composer
- Composer
- MySQL
- Git

## Local setup

Run the following from `backend/`.

```powershell
composer install
Copy-Item .env.example .env
php artisan key:generate
```

Create a MySQL database named `clientsphere`, then configure the connection in `.env`.

```dotenv
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=clientsphere
DB_USERNAME=your_database_user
DB_PASSWORD=your_database_password
```

For local SPA requests, keep the Sanctum and session settings aligned with the frontend origin.

```dotenv
APP_URL=http://localhost:8000
CORS_ALLOWED_ORIGINS=http://localhost:5173
SANCTUM_STATEFUL_DOMAINS=localhost:5173,127.0.0.1:5173
SESSION_DRIVER=database
COMPANY_LOGO_DISK=public
```

`CORS_ALLOWED_ORIGINS` contains full origins, while `SANCTUM_STATEFUL_DOMAINS` contains host and port values without a scheme. `COMPANY_LOGO_DISK` controls which filesystem disk stores company logos; the default is the `public` disk.

Run migrations, seeders, and create the public storage link for company logos:

```powershell
php artisan migrate --seed
php artisan storage:link
```

Start the development server:

```powershell
php artisan serve
```

The API is available at `http://localhost:8000`, with routes prefixed by `/api/v1`.

## API overview

| Method | Endpoint | Access | Purpose |
| --- | --- | --- | --- |
| GET | `/api/v1/health` | Public | Check that the API is running |
| POST | `/api/v1/auth/login` | Public, rate limited | Authenticate and create a session |
| POST | `/api/v1/auth/logout` | Authenticated | End the current session |
| GET | `/api/v1/auth/me` | Authenticated | Return the current user with roles and permissions |
| GET | `/sanctum/csrf-cookie` | Public | Obtain the Sanctum CSRF cookie |
| PUT | `/api/v1/users/{user}/roles` | `users.assign-role` | Replace another user's roles |
| GET | `/api/v1/company-settings` | `settings.view` | Retrieve company settings |
| PUT | `/api/v1/company-settings` | `settings.update` | Update company settings |
| POST | `/api/v1/company-settings/logo` | `settings.update` | Upload or replace the company logo |
| DELETE | `/api/v1/company-settings/logo` | `settings.update` | Remove the company logo |
| GET | `/api/v1/audit-logs` | `audit-logs.view` | List audit logs with optional filters |
| GET | `/api/v1/audit-logs/{auditLog}` | `audit-logs.view` | Retrieve one audit log record |

Responses use the shared structure `{ success, message, data }` on success and `{ success, message, errors }` on failure.

The role update endpoint expects:

```json
{
  "roles": ["manager", "sales-staff"]
}
```

Requests require an authenticated active account. Users cannot change their own roles, and only a Super Administrator may grant, revoke, or modify the `super-administrator` role.

## Roles and permissions

Initial system roles:

- `super-administrator` — Super Administrator
- `manager` — Manager
- `sales-staff` — Sales Staff
- `support-staff` — Support Staff
- `finance-staff` — Finance Staff
- `client` — Client

Permissions use the `module.resource.action` naming convention and the `web` guard. The initial permission set and role matrix are defined in `App\Enums\SystemPermission`, `App\Enums\SystemRole`, and the seeders under `database/seeders/Rbac`.

Seeding is idempotent. Re-run the RBAC seeders or clear cached permissions with:

```powershell
php artisan db:seed --class="Database\Seeders\Rbac\SystemRoleSeeder"
php artisan db:seed --class="Database\Seeders\Rbac\SystemPermissionSeeder"
php artisan db:seed --class="Database\Seeders\Rbac\RolePermissionSeeder"
php artisan permission:cache-reset
```

Seeding creates no administrator account and assigns no roles to the sample user. Create the initial active Super Administrator interactively:

```powershell
php artisan rbac:create-super-admin
```

The command prompts for name, email, and a hidden strong password. Use `--force` only to intentionally create an additional Super Administrator. To assign a role to an existing user explicitly:

```powershell
php artisan rbac:assign-role admin@example.com super-administrator
```

For local development, the sample user can be assigned a role explicitly:

```powershell
php artisan rbac:assign-role test@example.com super-administrator
```

Authorization uses Spatie middleware aliases (`permission`, `role`, `role_or_permission`), Laravel policies such as `App\Policies\UserPolicy`, and an active Super Administrator Gate override. Always order middleware as `auth:sanctum`, `account.active`, then `permission` or `role`.

## Company settings

Company settings are stored as a singleton record in the `company_settings` table and accessed through `App\Services\CompanySettingsService`. Future modules should read or update settings through that service (or the API) rather than querying the model directly.

Supported fields:

| Field | Validation | Notes |
| --- | --- | --- |
| `company_name` | Required string, max 150 | Display name used by future documents and branding |
| `contact_email` | Nullable email, max 255 | General company contact email |
| `phone` | Nullable string, max 50 | General contact phone number |
| `address` | Nullable string, max 1000 | Business address |
| `website` | Nullable HTTP/HTTPS URL, max 255 | Company website |
| `logo_url` | Read-only response field | Public URL resolved from the stored logo reference |

The API returns `logo_url` instead of exposing the internal `logo_path`. A missing settings record is created automatically as an empty singleton on first access.

`PUT /api/v1/company-settings` performs a full update and requires `company_name`:

```json
{
  "company_name": "NexaSoft Solutions",
  "contact_email": "info@nexasoft.example",
  "phone": "+251 11 123 4567",
  "address": "Bole, Addis Ababa, Ethiopia",
  "website": "https://nexasoft.example"
}
```

Logo uploads use `multipart/form-data` with a `logo` field. JPEG, PNG, and WebP images up to 2048 KB are accepted and stored under `company/logos` on the configured `COMPANY_LOGO_DISK` disk. Replacing or deleting a logo removes the previous stored file; a failed database update cleans up the newly uploaded file.

Access rules:

- Retrieval requires `settings.view` (Super Administrator and Manager).
- Updates and logo changes require `settings.update` (Super Administrator).
- All endpoints require an authenticated active account.

Additional company fields can be added later through additive migrations and exposed through the same model, service, and resource without changing existing endpoints.

## Audit logging

Authentication events (`auth.login.succeeded`, `auth.login.failed`, `auth.logout`) and administrative changes (`users.bootstrapped`, `users.roles.updated`, `company-settings.updated`, `company-settings.logo.updated`, `company-settings.logo.removed`) are recorded in `audit_logs`.

Retrieval requires `audit-logs.view` (Super Administrator). `GET /api/v1/audit-logs` supports `action`, `actor_id`, `auditable_type`, `auditable_id`, `from`, `to`, and `per_page` filters. There are no create, update, or delete endpoints.

Future modules should add an `App\Enums\AuditAction` case and record after successful persistence through `App\Services\AuditLogService`:

```php
$this->auditLog->record(
    AuditAction::CompanySettingsUpdated,
    actor: $request->user(),
    auditable: $updated,
    beforeValues: $before,
    afterValues: $after,
);
```

Pass only relevant arrays. The service recursively redacts sensitive keys such as passwords, tokens, secrets, authorization, cookie, session, and CSRF fields, and reports write failures without interrupting the operation.

## Testing

```powershell
php artisan test
php artisan test tests/Feature/Auth
php artisan test tests/Feature/Rbac
php artisan test tests/Feature/CompanySettings
php artisan test tests/Feature/AuditLogs
vendor\bin\pint --test
```
