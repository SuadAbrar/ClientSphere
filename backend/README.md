# ClientSphere Backend

Laravel API for the ClientSphere CRM and Business Management Platform. The backend is being built as a modular monolith for the fictional NexaSoft Solutions business scenario.

## Current scope

The backend foundation includes API routing under `/api/v1`, a health endpoint, stateful SPA authentication with Laravel Sanctum, and a reusable JSON response helper. Business module directories are placeholders for future work.

## Prerequisites

- PHP matching `^8.3` and the extensions required by Composer.
- Composer.
- MySQL for the local database.
- Git to obtain the repository.

The dependency constraints are defined in `composer.json`. Laravel is constrained to `^13.17`.

## Local setup

Run the following from the repository root.

```powershell
cd backend
composer install
```

If `.env` does not already exist, copy the example.

```powershell
Copy-Item .env.example .env
```

Configure your local MySQL connection in `.env`. Create the `clientsphere` database in MySQL first, and replace the placeholders with your local connection values.

```dotenv
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=clientsphere
DB_USERNAME=your_database_user
DB_PASSWORD=your_database_password
```

Complete Laravel's local environment initialization before starting the application. Then run the migrations against your local database. The authentication migration adds a `status` column to `users`.

```powershell
php artisan migrate
php artisan migrate:status
```

Configure the SPA and session variables in `.env` before testing browser requests. The examples below match the default local Vite origin; use your actual domains in non-local environments.

```dotenv
APP_URL=http://localhost:8000
CORS_ALLOWED_ORIGINS=http://localhost:5173
SANCTUM_STATEFUL_DOMAINS=localhost:5173,127.0.0.1:5173
SESSION_DRIVER=database
SESSION_DOMAIN=null
SESSION_SECURE_COOKIE=false
SESSION_HTTP_ONLY=true
SESSION_SAME_SITE=lax
```

`CORS_ALLOWED_ORIGINS` is a comma-separated list of full SPA origins (scheme + host + optional port). `SANCTUM_STATEFUL_DOMAINS` is a comma-separated list of host[:port] values without a scheme. Do not use wildcard origins with credentialed requests. In HTTPS production, set `SESSION_SECURE_COOKIE=true` and use an appropriate `SESSION_DOMAIN` if needed. `SESSION_DRIVER=database` requires the existing `sessions` table migration.

Start the development server.

```powershell
php artisan serve
```

## Authentication and session management

Authentication uses Laravel Sanctum in stateful SPA mode with Laravel session cookies. The existing `web` session guard and `App\Models\User` provider are used for both the staff workspace and client portal; no bearer-token flow is required. Future roles and permissions can be layered on top of the same authenticated user without changing authentication.

The `users` table has a single `status` column (`active`, `inactive`, `disabled`). Only `active` accounts can log in. Protected requests check the current status on every request; if an account is no longer active, its session is invalidated.

### SPA flow

1. The Vue SPA requests `GET /sanctum/csrf-cookie` with credentials enabled. Laravel sets the `XSRF-TOKEN` and session cookies.
2. The SPA submits `POST /api/v1/auth/login` with `Accept: application/json`, `Content-Type: application/json`, credentials enabled, and the `X-XSRF-TOKEN` header read from the `XSRF-TOKEN` cookie.
3. The server authenticates the user, regenerates the session, and returns the user payload.
4. The SPA calls `GET /api/v1/auth/me` with the session cookie to restore its authentication store.
5. Protected API requests use the same session cookie. On logout, `POST /api/v1/auth/logout` invalidates the session and regenerates the CSRF token.

Sanctum’s stateful middleware applies `EncryptCookies`, session startup, and CSRF validation to requests whose `Origin`/`Referer` matches `SANCTUM_STATEFUL_DOMAINS`. CSRF protection must remain enabled. Because Sanctum uses `SameSite=Lax` for stateful SPA requests, run the SPA and API on the same site (for example `app.example.com` and `api.example.com`) or on localhost in development. The frontend should not store bearer tokens in localStorage.

### Authentication endpoints

All responses follow the `ApiResponse` conventions below.

| Method | Endpoint | Authentication | Purpose |
| --- | --- | --- | --- |
| POST | `/api/v1/auth/login` | Public, rate limited | Authenticate a user and create a session |
| POST | `/api/v1/auth/logout` | Required | End the current session |
| GET | `/api/v1/auth/me` | Required | Return the authenticated user |
| GET | `/sanctum/csrf-cookie` | Public | Laravel Sanctum CSRF cookie endpoint |

### Login

`POST /api/v1/auth/login` expects:

```json
{
  "email": "staff@example.com",
  "password": "password"
}
```

Successful response (HTTP 200):

```json
{
  "success": true,
  "message": "Login successful",
  "data": {
    "id": 1,
    "name": "Staff Member",
    "email": "staff@example.com",
    "email_verified_at": "2026-12-30T00:00:00.000000Z",
    "status": "active",
    "created_at": "2026-12-30T00:00:00.000000Z",
    "updated_at": "2026-12-30T00:00:00.000000Z"
  }
}
```

Invalid credentials, inactive accounts, and disabled accounts all return HTTP 401 with the same generic message so account existence is not disclosed:

```json
{
  "success": false,
  "message": "Invalid credentials.",
  "errors": []
}
```

Validation failures return HTTP 422:

```json
{
  "success": false,
  "message": "Validation failed",
  "errors": {
    "email": ["The email field is required."]
  }
}
```

Login is limited to 5 attempts per minute per normalized email and IP address. Exceeding the limit returns HTTP 429 with a `Retry-After` header:

```json
{
  "success": false,
  "message": "Too many requests. Please try again later.",
  "errors": []
}
```

### Logout

`POST /api/v1/auth/logout` requires an authenticated session. Successful response (HTTP 200):

```json
{
  "success": true,
  "message": "Logged out successfully",
  "data": null
}
```

The response invalidates the session and regenerates the CSRF token. Reusing the old session cookie for a protected endpoint returns HTTP 401.

### Current user

`GET /api/v1/auth/me` requires an authenticated session. Successful response (HTTP 200):

```json
{
  "success": true,
  "message": "User retrieved successfully",
  "data": {
    "id": 1,
    "name": "Staff Member",
    "email": "staff@example.com",
    "email_verified_at": "2026-12-30T00:00:00.000000Z",
    "status": "active",
    "created_at": "2026-12-30T00:00:00.000000Z",
    "updated_at": "2026-12-30T00:00:00.000000Z"
  }
}
```

Unauthenticated or inactive-session requests return HTTP 401:

```json
{
  "success": false,
  "message": "Unauthenticated.",
  "errors": []
}
```

Passwords, password hashes, remember tokens, and access tokens are never returned. Role and permission fields are not included yet because no role/permission layer is installed; the resource can be extended when that layer is implemented.

### Frontend integration notes

The existing Axios client must send credentials and handle CSRF for browser cookies. The Vue application should use the backend origin for `GET /sanctum/csrf-cookie` (not the `/api/v1` prefix) and configure credentialed requests, for example:

```ts
const apiOrigin = new URL(import.meta.env.VITE_API_BASE_URL, window.location.origin).origin

await axios.get(`${apiOrigin}/sanctum/csrf-cookie`, { withCredentials: true })

await axios.post(`${apiOrigin}/api/v1/auth/login`, credentials, {
  withCredentials: true,
  withXSRFToken: true,
  headers: { Accept: 'application/json' },
})
```

The exact `CORS_ALLOWED_ORIGINS` value must match the browser origin, including scheme and port (`http://localhost:5173` and `http://127.0.0.1:5173` are different origins). `SANCTUM_STATEFUL_DOMAINS` must contain the corresponding host[:port]. No frontend files were changed by this backend issue.

### Testing

Run the authentication feature tests from `backend`:

```powershell
php artisan test tests/Feature/Auth
```

Run the full backend test suite:

```powershell
php artisan test
```

The authentication tests cover login validation and authentication, inactive/disabled accounts, rate limiting, logout/session invalidation, current-user responses, protected-route authorization, disabled-session revocation, and Sanctum/CORS/session configuration. They run against the in-memory SQLite test database configured by `phpunit.xml`. Browser cookie round-trips are not exercised by the PHPUnit suite and should be verified manually with the local SPA or a cookie-enabled API client.

## API versioning and health

The API prefix is registered in `bootstrap/app.php`. Routes in `routes/api.php` receive the `/api/v1` prefix.

| Method | Endpoint | Purpose |
| --- | --- | --- |
| GET | `/api/v1/health` | Reports that the API route is running |

With the default development server, open http://127.0.0.1:8000/api/v1/health.

The endpoint returns HTTP 200 with the following JSON.

```json
{
  "success": true,
  "message": "ClientSphere API is running",
  "data": {
    "version": "v1"
  }
}
```

This endpoint reports the API route's availability. It does not check MySQL connectivity.

To list the registered API routes, run

```powershell
php artisan route:list --path=api
```

## Folder organization

```text
backend/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   ├── Middleware/
│   │   ├── Requests/
│   │   └── Resources/
│   ├── Models/
│   ├── Modules/
│   │   ├── Automation/
│   │   ├── Billing/
│   │   ├── Clients/
│   │   ├── Reports/
│   │   ├── Sales/
│   │   └── Support/
│   ├── Providers/
│   └── Services/
│       └── ApiResponse.php
├── bootstrap/
│   └── app.php
├── database/
│   ├── factories/
│   ├── migrations/
│   └── seeders/
├── routes/
│   └── api.php
└── tests/
```

This tree highlights the relevant folders and files. Module directories currently contain placeholders. Add module code as each feature is developed. Shared API response formatting lives in `app/Services/ApiResponse.php`.

## ClientSphere API response conventions

ClientSphere provides a shared response helper in `App\Services\ApiResponse`. Use it in API controllers and route handlers to keep response fields consistent.

### Successful responses

`ApiResponse::success($data, $message, $status)` returns `success`, `message`, and `data`. The default status is 200 and the default data is `null`.

```php
use App\Services\ApiResponse;

return ApiResponse::success($client, 'Client retrieved successfully');
```

```json
{
  "success": true,
  "message": "Client retrieved successfully",
  "data": {
    "id": 1
  }
}
```

### Error responses

`ApiResponse::error($message, $errors, $status)` returns `success`, `message`, and `errors`. The default status is 400 and the default errors value is an empty array.

```php
use App\Services\ApiResponse;

return ApiResponse::error('Client not found', [], 404);
```

```json
{
  "success": false,
  "message": "Client not found",
  "errors": []
}
```

For validation failures, the `errors` argument can contain field names and lists of messages.

```php
return ApiResponse::error('Validation failed', [
    'name' => ['The name field is required.'],
], 422);
```

### HTTP status codes

| Status | Intended use |
| --- | --- |
| 200 | Successful request |
| 201 | Resource created |
| 400 | Invalid request or business rule failure |
| 404 | Resource not found |
| 422 | Validation failure |
| 500 | Unexpected server error |

Laravel's exception handling requests JSON for API routes. Authentication failures (`401`) and throttling failures (`429`) are rendered using `ApiResponse`; authentication validation failures also use this format. Other framework exception conversion can be extended as additional API modules are implemented.

