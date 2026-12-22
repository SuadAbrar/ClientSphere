# ClientSphere

**Enterprise CRM and business management for service-oriented teams**

ClientSphere is a web platform designed to bring the client lifecycle, sales, billing, support, and business reporting into one workspace. It is being designed around NexaSoft Solutions, a fictional software services company in Addis Ababa, Ethiopia.

## Contents

- [Business context](#business-context)
- [Technology stack](#technology-stack)
- [Architecture](#architecture)
- [Roles and access](#roles-and-access)
- [Platform modules](#platform-modules)
- [Visual identity](#visual-identity)
- [Development roadmap](#development-roadmap)
- [Repository structure](#repository-structure)
- [Local development](#local-development)
- [Security architecture](#security-architecture)
- [Testing strategy](#testing-strategy)
- [Collaboration workflow](#collaboration-workflow)
- [Future enhancements](#future-enhancements)

## Business context

NexaSoft Solutions provides software development and technology services in the project scenario. ClientSphere is intended to give its staff a shared view of prospects, client relationships, commercial documents, payments, and service requests.

The platform also includes a planned self-service portal where clients can review their permitted records, communicate with staff, and follow support requests. The goal is to reduce fragmented work and give management a consistent view of business performance.

## Technology stack

All badges describe the **intended stack**. There are no dependency manifests in the repository yet, so package versions and installation status remain unverified. Vue 3 is the specified major version.

### Backend

[![PHP](https://img.shields.io/badge/PHP-777BB4?style=flat)](https://www.php.net/)
[![Laravel](https://img.shields.io/badge/Laravel-FF2D20?style=flat)](https://laravel.com/docs)
[![Sanctum](https://img.shields.io/badge/Laravel%20Sanctum-FF2D20?style=flat)](https://laravel.com/docs/sanctum)
[![Spatie Permission](https://img.shields.io/badge/Spatie%20Permission-2B6CB0?style=flat)](https://spatie.be/docs/laravel-permission)

### Frontend

[![Vue 3](https://img.shields.io/badge/Vue%203-4FC08D?style=flat)](https://vuejs.org/)
[![TypeScript](https://img.shields.io/badge/TypeScript-3178C6?style=flat)](https://www.typescriptlang.org/docs/)
[![Vite](https://img.shields.io/badge/Vite-646CFF?style=flat)](https://vite.dev/)
[![Pinia](https://img.shields.io/badge/Pinia-FFD859?style=flat)](https://pinia.vuejs.org/)
[![Vue Router](https://img.shields.io/badge/Vue%20Router-4FC08D?style=flat)](https://router.vuejs.org/)
[![Axios](https://img.shields.io/badge/Axios-5A29E4?style=flat)](https://axios-http.com/docs/intro)
[![Tailwind CSS](https://img.shields.io/badge/Tailwind%20CSS-06B6D4?style=flat)](https://tailwindcss.com/docs)

### Database

[![MySQL](https://img.shields.io/badge/MySQL-4479A1?style=flat)](https://dev.mysql.com/doc/)

### Development and infrastructure

[![Docker](https://img.shields.io/badge/Docker-2496ED?style=flat)](https://docs.docker.com/)
[![Docker Compose](https://img.shields.io/badge/Docker%20Compose-2496ED?style=flat)](https://docs.docker.com/compose/)
[![Git](https://img.shields.io/badge/Git-F05032?style=flat)](https://git-scm.com/doc)
[![GitHub](https://img.shields.io/badge/GitHub-181717?style=flat)](https://docs.github.com/)
[![Composer](https://img.shields.io/badge/Composer-885630?style=flat)](https://getcomposer.org/doc/)
[![npm](https://img.shields.io/badge/npm-CB3837?style=flat)](https://docs.npmjs.com/)

### Planned supporting technologies

[![Redis](https://img.shields.io/badge/Redis-DC382D?style=flat)](https://redis.io/docs/)
[![Laravel Queues](https://img.shields.io/badge/Laravel%20Queues-FF2D20?style=flat)](https://laravel.com/docs/queues)
[![Reverb](https://img.shields.io/badge/Laravel%20Reverb-FF2D20?style=flat)](https://laravel.com/docs/reverb)
[![Echo](https://img.shields.io/badge/Laravel%20Echo-FF2D20?style=flat)](https://laravel.com/docs/broadcasting)
[![Meilisearch](https://img.shields.io/badge/Meilisearch-FF5CAA?style=flat)](https://www.meilisearch.com/docs)

Redis is intended for caching and queue support, Laravel Queues for background processing, Reverb and Echo for real-time events, and Meilisearch for global search. None is configured in the current repository.

## Architecture

The intended architecture is a **modular monolith**. Laravel will host the REST API and business modules in one backend application. A Vue and TypeScript SPA will provide staff and client interfaces. MySQL will hold the primary relational data.

The diagram shows the proposed request flow and optional supporting services. All application components and integrations are planned.

```mermaid
flowchart TD
    UI["Vue 3 + TypeScript SPA"] --> HTTP["Axios API communication"]
    HTTP --> API["Laravel REST API"]
    API --> AUTH["Authentication and authorization"]
    AUTH --> MOD["Business modules and services"]
    MOD --> DB[("MySQL")]
    MOD -. "background work" .-> Q["Laravel Queues · planned"]
    Q -. "queue backend" .-> R[("Redis · planned")]
    MOD -. "cache" .-> R
    MOD -. "broadcast events" .-> REV["Laravel Reverb · planned"]
    REV -. "real-time events via Echo" .-> UI
    MOD -. "search indexing and queries" .-> SEARCH["Meilisearch · planned"]
```

Laravel is intended to own validation, business rules, data access, workflow processing, file handling, audit records, and reporting calculations. The SPA will handle navigation, state, forms, API requests, dashboards, and client portal views. Business decisions and access controls belong on the backend.

## Roles and access

The design calls for role-based access control (RBAC) with granular permissions managed through Spatie Laravel Permission. The roles below describe responsibilities. Detailed permissions remain to be defined.

| Role                | Intended responsibilities                                                          |
| ------------------- | ---------------------------------------------------------------------------------- |
| Super Administrator | Platform administration, users, roles, permissions, and company settings           |
| Manager             | Business oversight, team coordination, approvals, and management reporting         |
| Sales Staff         | Leads, deals, pipelines, quotations, and sales activities                          |
| Support Staff       | Ticket assignment and resolution, SLA monitoring, and client communication         |
| Finance Staff       | Invoices, payments, financial records, and billing activities                      |
| Client              | Access to permitted client records, documents, communication, and support requests |

The backend must enforce authorization for each relevant operation. Frontend navigation can reflect permissions, but it cannot establish access rights.

## Platform modules

All capabilities in this section are **planned**. No business modules, routes, models, or interfaces are present in the current repository.

| Module                               | Intended capabilities                                                                                                                                                                                                                                                 |
| ------------------------------------ | --------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| User and access management           | Staff and client accounts, account status, authentication and sessions, roles, granular permissions, role assignment, and audit logging                                                                                                                               |
| Client management                    | Company and client records, contacts, centralized profiles, a 360-degree timeline, custom fields, documents, import and export, and relationship history                                                                                                              |
| Sales and CRM                        | Leads and assignment, pipelines and stages, deals, pipeline visualization, tasks and activities, calendars, meeting scheduling and booking links, and web-to-lead forms                                                                                               |
| Quotations and billing               | Product and service catalogue, quotations and priced items, approvals, e-signatures, invoices, payment recording and allocation, payment status, reminders, and credit notes                                                                                          |
| Customer support                     | Ticket creation and assignment, priorities and statuses, internal notes, customer conversations, SLAs, escalation, and satisfaction surveys                                                                                                                           |
| Client portal                        | Client authentication, dashboard and profile, permitted quotations and invoices, documents, ticket submission and tracking, and client-facing communication                                                                                                           |
| Automation and business intelligence | Visual workflows, triggers, conditions and actions, real-time updates, client health scoring, dashboards, sales and financial reports, custom reports and exports, sales targets, leaderboards, global search, custom fields, APIs and webhooks, and PWA capabilities |

Client records and documents must be scoped to the external client's permitted data throughout the portal and API.

## Development roadmap

The six phases sequence work toward the full platform. The repository does not yet contain evidence of implementation in any phase.

| Phase                                    | Scope                                                                                                                                                            | Status  |
| ---------------------------------------- | ---------------------------------------------------------------------------------------------------------------------------------------------------------------- | ------- |
| 1 · Foundation                           | Backend and frontend setup, database, authentication and sessions, users, roles and permissions, company settings, audit logging, Docker development environment | Planned |
| 2 · Client management                    | Companies, contacts, profiles, timeline, custom fields, documents, import and export                                                                             | Planned |
| 3 · Sales and CRM                        | Leads and assignment, pipelines, deals, tasks, calendar, meeting booking, web-to-lead forms                                                                      | Planned |
| 4 · Billing and financial management     | Catalogue, quotations and approvals, e-signatures, invoices, payments and allocation, reminders, credit notes                                                    | Planned |
| 5 · Support and client portal            | Tickets and assignment, SLAs, escalation, surveys, client portal, documents and support interactions                                                             | Planned |
| 6 · Automation and business intelligence | Workflows, triggers and conditions, real-time updates, health scores, dashboards, reports, targets, leaderboards, global search, insights                        | Planned |

## Local development

### Clone the repository

The configured Git remote identifies the repository as follows.

```powershell
git clone https://github.com/SuadAbrar/ClientSphere.git
cd ClientSphere
```

### Backend bootstrap

The following commands would create a new Laravel application in `backend` when starting the foundation work. They are not needed when working with an existing scaffold.

```powershell
composer create-project laravel/laravel backend
cd backend
```

Once the application is committed, install its dependencies from `backend` with `composer install`. Create `.env` from `.env.example` if the scaffold provides it and no local `.env` exists.

```powershell
Copy-Item .env.example .env
```

Create a local MySQL database and enter its connection details in `backend/.env`. Example values below are placeholders for local configuration.

```dotenv
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=clientsphere
DB_USERNAME=your_database_user
DB_PASSWORD=your_database_password
```

Initialize the Laravel application key as part of the scaffold's environment setup. After configuring the database, run migrations and start the development server from `backend`.

```powershell
php artisan migrate
php artisan serve
```

### Frontend bootstrap

From the repository root, the Vue scaffolder can create the proposed `frontend` directory. Select TypeScript when prompted and consider Vue Router and Pinia. Tailwind CSS and Axios will require integration during foundation work.

```powershell
npm create vue@latest frontend
cd frontend
npm install
npm run dev
```

### Docker

## Security architecture

The following are design requirements. No application code is present to verify that any protection is operational.

| Area                  | Intended approach                                                                                      |
| --------------------- | ------------------------------------------------------------------------------------------------------ |
| Identity and sessions | Laravel Sanctum for SPA authentication, password hashing, and session management                       |
| Access control        | Backend authorization with roles and granular permissions                                              |
| Requests              | Server-side validation, CSRF protection, and an appropriate CORS policy                                |
| Data protection       | Client-specific record isolation and restricted access to sensitive business, financial, and file data |
| Accountability        | Audit logging for relevant business and administrative activity                                        |

## Testing strategy

| Layer                      | Planned coverage                                                                                                         |
| -------------------------- | ------------------------------------------------------------------------------------------------------------------------ |
| Backend                    | Unit and feature tests, API endpoints, database behavior, authentication, permissions, and business rules                |
| Frontend                   | Components, views, state management, form feedback, and API integration                                                  |
| Integration and end-to-end | SPA and API interaction, role-specific access, client data isolation, and critical sales, billing, and support workflows |
