# ClientSphere — Enterprise CRM & Business Management Platform

<p align="center">
  <img src="https://img.shields.io/badge/Project-ClientSphere-123B35?style=for-the-badge" alt="ClientSphere" />
  <img src="https://img.shields.io/badge/Status-Development-0F766E?style=for-the-badge" alt="Development" />
</p>

<p align="center">
  <img src="https://img.shields.io/badge/PHP-777BB4?style=for-the-badge" alt="PHP" />
  <img src="https://img.shields.io/badge/Laravel-FF2D20?style=for-the-badge" alt="Laravel" />
  <img src="https://img.shields.io/badge/MySQL-4479A1?style=for-the-badge" alt="MySQL" />
  <img src="https://img.shields.io/badge/Laravel%20Sanctum-FF2D20?style=for-the-badge" alt="Laravel Sanctum" />
  <img src="https://img.shields.io/badge/Spatie%20Permission-2B6CB0?style=for-the-badge" alt="Spatie Permission" />
</p>

<p align="center">
  <img src="https://img.shields.io/badge/Vue%203-4FC08D?style=for-the-badge" alt="Vue 3" />
  <img src="https://img.shields.io/badge/TypeScript-3178C6?style=for-the-badge" alt="TypeScript" />
  <img src="https://img.shields.io/badge/Vite-646CFF?style=for-the-badge" alt="Vite" />
  <img src="https://img.shields.io/badge/Pinia-FFD859?style=for-the-badge" alt="Pinia" />
  <img src="https://img.shields.io/badge/Vue%20Router-4FC08D?style=for-the-badge" alt="Vue Router" />
  <img src="https://img.shields.io/badge/Axios-5A29E4?style=for-the-badge" alt="Axios" />
  <img src="https://img.shields.io/badge/Tailwind%20CSS-06B6D4?style=for-the-badge" alt="Tailwind CSS" />
</p>

<p align="center">
  <img src="https://img.shields.io/badge/Docker-2496ED?style=for-the-badge" alt="Docker" />
  <img src="https://img.shields.io/badge/Docker%20Compose-2496ED?style=for-the-badge" alt="Docker Compose" />
  <img src="https://img.shields.io/badge/Git-F05032?style=for-the-badge" alt="Git" />
  <img src="https://img.shields.io/badge/GitHub-181717?style=for-the-badge" alt="GitHub" />
  <img src="https://img.shields.io/badge/Composer-885630?style=for-the-badge" alt="Composer" />
  <img src="https://img.shields.io/badge/npm-CB3837?style=for-the-badge" alt="npm" />
</p>

<p align="center">
  <strong>A centralized platform for managing client relationships, sales, billing, support, and business performance.</strong>
</p>

<p align="center">
  Designed around NexaSoft Solutions, a fictional software services company in Addis Ababa, Ethiopia.
</p>

## What this project does

ClientSphere is a CRM and business management platform for software services companies. It consists of a Laravel REST API and a Vue 3 single-page application for the staff workspace and future client portal.

The current foundation includes:

- Stateful SPA authentication with Laravel Sanctum (login, logout, current user, account status checks).
- Role-based access control with six system roles, granular permissions, policies, middleware, and role-assignment API/CLI support.
- Company settings foundation for general business information and logo storage.
- Audit logging for authentication events and administrative changes.
- API routing under `/api/v1`, a health endpoint, and consistent JSON responses.
- Vue 3 staff and portal application shells with routing, state management, and API client setup.
- Placeholder module directories for future client, sales, billing, support, and automation features.

## Technologies

**Backend:** PHP, Laravel, MySQL, Laravel Sanctum, Spatie Laravel Permission.

**Frontend:** Vue 3, TypeScript, Vite, Pinia, Vue Router, Axios, Tailwind CSS, PrimeVue.

**Development tools:** Composer, npm, PHPUnit, Laravel Pint.

## Project structure

```text
ClientSphere/
├── backend/    Laravel REST API, migrations, seeders, and tests
├── frontend/   Vue 3 + TypeScript single-page application
└── README.md
```

## Prerequisites

- PHP `^8.3` with the extensions required by Composer
- Composer
- MySQL
- Node.js `20.19+` or `22.12+` and npm
- Git

## Setup

### 1. Clone the repository

```powershell
git clone https://github.com/SuadAbrar/ClientSphere.git
cd ClientSphere
```

### 2. Backend setup

```powershell
cd backend
composer install
Copy-Item .env.example .env
php artisan key:generate
```

Create a MySQL database named `clientsphere`, then update the database credentials in `backend/.env` if they differ from the defaults.

```dotenv
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=clientsphere
DB_USERNAME=your_database_user
DB_PASSWORD=your_database_password
```

Run migrations, seed the database, and create the public storage link for company logos:

```powershell
php artisan migrate --seed
php artisan storage:link
```

Seeding creates the system roles and permissions and a local sample user (`test@example.com`) without assigning it a role. Company logos use the `public` disk by default; override `COMPANY_LOGO_DISK` in `backend/.env` to use another configured disk.

Start the API server:

```powershell
php artisan serve
```

The API runs at `http://localhost:8000` with routes under `/api/v1`.

If the frontend runs on a different origin, update `CORS_ALLOWED_ORIGINS` and `SANCTUM_STATEFUL_DOMAINS` in `backend/.env`.

Create the initial Super Administrator interactively:

```powershell
php artisan rbac:create-super-admin
```

### 3. Frontend setup

From the repository root (in a new terminal):

```powershell
cd frontend
npm install
Copy-Item .env.example .env
npm run dev
```

`frontend/.env` defaults to:

```dotenv
VITE_API_BASE_URL=http://localhost:8000/api
```

## Testing

Backend:

```powershell
cd backend
php artisan test
vendor\bin\pint --test
```

Frontend:

```powershell
cd frontend
npm run typecheck
npm run build
```

## Further documentation

- [`backend/README.md`](backend/README.md) — backend setup, API endpoints, authentication, RBAC, and company settings details.
- [`frontend/README.md`](frontend/README.md) — frontend setup, scripts, and structure.
