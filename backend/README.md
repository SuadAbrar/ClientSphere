# ClientSphere Backend

Laravel REST API for the ClientSphere CRM and Business Management Platform. It provides the backend foundation for authentication, role-based access control, and future business modules.

## Current scope

- API routing under `/api/v1` with a health endpoint.
- Stateful SPA authentication with Laravel Sanctum and session cookies.
- Account status enforcement for `active`, `inactive`, and `disabled` users.
- Role and permission management with Spatie Laravel Permission.
- Consistent JSON responses through `App\Services\ApiResponse`.
- Automated authentication and RBAC tests.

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
```

`CORS_ALLOWED_ORIGINS` contains full origins, while `SANCTUM_STATEFUL_DOMAINS` contains host and port values without a scheme.

Run migrations and seeders:

```powershell
php artisan migrate --seed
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

Seeding creates no administrator account and assigns no roles to the sample user. Assign an existing role to an existing user explicitly:

```powershell
php artisan rbac:assign-role admin@example.com super-administrator
```

For local development, the sample user can be assigned a role explicitly:

```powershell
php artisan rbac:assign-role test@example.com super-administrator
```

Authorization uses Spatie middleware aliases (`permission`, `role`, `role_or_permission`), Laravel policies such as `App\Policies\UserPolicy`, and an active Super Administrator Gate override. Always order middleware as `auth:sanctum`, `account.active`, then `permission` or `role`.

## Testing

```powershell
php artisan test
php artisan test tests/Feature/Auth
php artisan test tests/Feature/Rbac
vendor\bin\pint --test
```
