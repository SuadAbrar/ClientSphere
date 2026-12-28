# ClientSphere Backend

Laravel API for the ClientSphere CRM and Business Management Platform. The backend is being built as a modular monolith for the fictional NexaSoft Solutions business scenario.

## Current scope

The backend foundation includes API routing under `/api/v1`, a health endpoint, and a reusable JSON response helper. Business module directories are placeholders for future work.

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

Complete Laravel's local environment initialization before starting the application. Then run the migrations against your local database.

```powershell
php artisan migrate
php artisan migrate:status
```

Start the development server.

```powershell
php artisan serve
```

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
│   ├── Http/Controllers/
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

Laravel's exception handling currently requests JSON for API routes. The helper is available for explicit responses. Automatic conversion of framework exceptions to this format remains to be implemented.

