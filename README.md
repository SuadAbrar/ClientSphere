# ClientSphere — Enterprise CRM & Business Management Platform

<p align="center">
  <img src="https://img.shields.io/badge/Project-ClientSphere-123B35?style=for-the-badge" alt="ClientSphere" />
  <img src="https://img.shields.io/badge/Status-In%20Development-0F766E?style=for-the-badge" alt="In Development" />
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

The badges represent the intended stack. The Laravel API and Vue application are under development. Docker provides a local development environment for the application and MySQL.

---

## Contents

- [Overview](#overview)
- [Project objectives](#project-objectives)
- [Technology stack](#technology-stack)
- [Core features](#core-features)
- [System architecture](#system-architecture)
- [Roles and access](#roles-and-access)
- [Security requirements](#security-requirements)
- [Getting started](#getting-started)
- [Docker development](#docker-development)
- [Testing](#testing)
- [Development roadmap](#development-roadmap)
- [Design philosophy](#design-philosophy)
- [Future enhancements](#future-enhancements)
- [Project information](#project-information)

## Overview

**ClientSphere** is an enterprise-oriented CRM and Business Management Platform intended for software development companies and similar service businesses.

The platform covers the client lifecycle from lead generation and sales opportunities through onboarding, quotations, approvals, invoicing, payments, and ongoing support. Staff will use a shared workspace for business activities, while clients will have a self-service portal for permitted documents, communication, and support requests.

The proposed design uses a Laravel REST API and a separate Vue 3 + TypeScript single-page application within a modular monolith architecture.

## Project objectives

- Centralize client records, contacts, and relationship history.
- Coordinate sales pipelines, tasks, meetings, and quotations.
- Track invoices, payments, and financial activity.
- Manage support requests and client communication.
- Provide a client portal with access limited to permitted records.
- Automate repetitive workflows and provide business reporting.
- Support staff responsibilities through roles and granular permissions.

## Technology stack

### Frontend

| Technology                                         | Intended purpose                                 |
| -------------------------------------------------- | ------------------------------------------------ |
| [Vue 3](https://vuejs.org/)                        | Single-page application and interface components |
| [TypeScript](https://www.typescriptlang.org/docs/) | Static typing                                    |
| [Vite](https://vite.dev/)                          | Development server and build tooling             |
| [Pinia](https://pinia.vuejs.org/)                  | Client-side state                                |
| [Vue Router](https://router.vuejs.org/)            | Navigation                                       |
| [Axios](https://axios-http.com/docs/intro)         | HTTP communication                               |
| [Tailwind CSS](https://tailwindcss.com/docs)       | Interface styling                                |

### Backend

| Technology                                                             | Intended purpose              |
| ---------------------------------------------------------------------- | ----------------------------- |
| [PHP](https://www.php.net/)                                            | Backend programming language  |
| [Laravel](https://laravel.com/docs)                                    | REST API and business logic   |
| [Laravel Sanctum](https://laravel.com/docs/sanctum)                    | SPA authentication            |
| [Spatie Laravel Permission](https://spatie.be/docs/laravel-permission) | Roles and permissions         |
| [Eloquent ORM](https://laravel.com/docs/eloquent)                      | Data models and relationships |

### Database

| Technology                                                | Intended purpose            |
| --------------------------------------------------------- | --------------------------- |
| [MySQL](https://dev.mysql.com/doc/)                       | Primary relational database |
| [Laravel migrations](https://laravel.com/docs/migrations) | Database schema changes     |
| [Laravel seeders](https://laravel.com/docs/seeding)       | Development data            |

### Development and infrastructure

| Tool                                                                                    | Intended purpose                  |
| --------------------------------------------------------------------------------------- | --------------------------------- |
| [Docker](https://docs.docker.com/) / [Docker Compose](https://docs.docker.com/compose/) | Containerized local development   |
| [Git](https://git-scm.com/doc) / [GitHub](https://docs.github.com/)                     | Version control and collaboration |
| [Composer](https://getcomposer.org/doc/)                                                | PHP dependencies                  |
| [Node.js](https://nodejs.org/) / [npm](https://docs.npmjs.com/)                         | Frontend tooling and dependencies |

### Planned supporting technologies

| Technology                                            | Intended purpose             |
| ----------------------------------------------------- | ---------------------------- |
| [Redis](https://redis.io/docs/)                       | Caching and queue support    |
| [Laravel Queues](https://laravel.com/docs/queues)     | Background processing        |
| [Laravel Reverb](https://laravel.com/docs/reverb)     | Real-time broadcasting       |
| [Laravel Echo](https://laravel.com/docs/broadcasting) | Frontend event subscriptions |
| [Meilisearch](https://www.meilisearch.com/docs)       | Global search                |

These integrations are unconfigured. Dependency versions remain unverified until manifests are added. Vue 3 is the specified frontend major version.

---

## Core features

All features below are planned. No business modules are implemented in the current repository.

### 1. User and Access Management

- Staff and client accounts, including account status management.
- Authentication and session management.
- Role assignment and granular permissions.
- Audit logging for relevant administrative and business activity.

### 2. Client Management

- Company records, contacts, and centralized client profiles.
- Client 360-degree timeline and relationship history.
- Custom fields and document management.
- Client import and export.

### 3. Sales and CRM

- Lead management and assignment.
- Sales pipelines, stages, deal tracking, and visualization.
- Sales tasks, activities, and calendars.
- Meeting scheduling, booking links, and web-to-lead forms.

### 4. Quotations and Billing

- Product and service catalogue.
- Quotations with priced items, approvals, and e-signatures.
- Invoices, payment recording and allocation, and payment status tracking.
- Payment reminders and credit notes.

### 5. Customer Support

- Ticket creation, assignment, priorities, and status tracking.
- Internal notes and customer conversations.
- Service-level agreements (SLAs), escalation, and satisfaction surveys.

### 6. Client Portal

- Client authentication, dashboard, and profile.
- Access to permitted quotations, invoices, and documents.
- Support ticket submission, tracking, and communication.

### 7. Automation and Business Intelligence

- Visual workflows with triggers, conditions, and actions.
- Real-time updates and client health scoring.
- Dashboards, sales and financial reports, custom reporting, and exports.
- Sales targets, leaderboards, and global search.
- Custom fields, APIs, webhooks, and progressive web app capabilities.

---

## System architecture

The intended modular monolith keeps business modules within one Laravel backend. The Vue SPA will communicate with it through Axios. MySQL will store relational business data. Supporting services shown in the diagram are planned.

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
    REV -. "events via Echo" .-> UI
    MOD -. "search indexing and queries" .-> SEARCH["Meilisearch · planned"]
```

Laravel will own business rules, request validation, data access, file handling, workflows, audit records, and reporting calculations. The SPA will manage navigation, forms, state, API communication, dashboards, and portal views.

### Repository structure

The main application directories and local development configuration are shown below.

```text
ClientSphere/
├── backend/       # Laravel API
├── frontend/      # Vue and Vite application
├── compose.yaml   # Local development services
├── .env.docker.example
└── README.md
```

The backend contains versioned API routes and database migrations. The frontend contains the Vue application, routing, layouts, and shared UI components.

## Roles and access

The planned role-based access control (RBAC) model uses granular permissions. The table describes responsibilities. Detailed permission assignments remain to be defined.

| Role                | Intended responsibilities                                                |
| ------------------- | ------------------------------------------------------------------------ |
| Super Administrator | Platform administration, users, roles, permissions, and company settings |
| Manager             | Business oversight, team coordination, approvals, and management reports |
| Sales Staff         | Leads, deals, pipelines, quotations, and sales activities                |
| Support Staff       | Ticket assignment and resolution, SLA monitoring, and communication      |
| Finance Staff       | Invoices, payments, financial records, and billing                       |
| Client              | Permitted client records, documents, communication, and support requests |

## Security requirements

The design calls for Sanctum authentication, session management, password hashing, backend authorization, granular permissions, request validation, CSRF protection, and an appropriate CORS policy. Client data must be isolated by permitted records, including documents. Sensitive business and financial data require restricted access. Relevant activity should be audited.

These are product requirements for the authentication and business modules.

---

## Getting started

The Laravel API lives in `backend/` and the Vue application in `frontend/`. For a shared local setup, use [Docker development](#docker-development).

For development without Docker, install the PHP and Node.js versions compatible with the project manifests, Composer, npm, and MySQL. Install dependencies in each directory with `composer install` and `npm ci` respectively. Configure the backend's local environment and database, run `php artisan migrate` from `backend/`, then start Laravel with `php artisan serve` and Vite with `npm run dev` from `frontend/`. The Vite development proxy forwards API requests to the local Laravel server.

## Docker development

Docker Compose runs the Laravel API, Vue development server, and MySQL together. Source directories are mounted for local editing, and MySQL data is stored in a named volume.

### Prerequisites

- Git
- Docker Desktop or Docker Engine with Docker Compose
- An available local port 8000 for Laravel and 5173 for Vite

The backend image uses PHP 8.4 with Composer and the MySQL extension. The current Composer lockfile requires PHP 8.4.1 or newer.

### First-time setup

From the repository root, create the local environment files if they do not already exist.

```powershell
Copy-Item .env.docker.example .env.docker
Copy-Item backend/.env.example backend/.env
```

Edit `.env.docker` and replace the example database passwords with local values. Keep the local environment files out of Git. Complete Laravel's normal local environment initialization before starting the services.

If the default host ports are already in use, change `BACKEND_PORT` and `FRONTEND_PORT` in `.env.docker`. The application ports inside the containers remain 8000 and 5173.

Compose passes the database settings to Laravel. Inside the Docker network, the database hostname is `db`. The browser uses the Vite proxy at `/api/v1`, which forwards requests to the backend service.

Validate and start the services.

```powershell
docker compose --env-file .env.docker config --quiet
docker compose --env-file .env.docker up -d --build
docker compose --env-file .env.docker ps
```

The first start downloads images and installs PHP and JavaScript dependencies. Wait for the backend and frontend to finish starting before continuing. Dependency directories and download caches use named volumes. The frontend reinstalls dependencies when its lockfile changes.

Run the migrations.

```powershell
docker compose --env-file .env.docker exec backend php artisan migrate
docker compose --env-file .env.docker exec backend php artisan migrate:status
```

### Application addresses

| Service | Address |
| --- | --- |
| Vue | http://localhost:5173 |
| Laravel health endpoint | http://localhost:8000/api/v1/health |
| API through Vite | http://localhost:5173/api/v1/health |
| MySQL | Internal Compose service `db` on port 3306 |

Use your configured host ports in these URLs if you changed them in `.env.docker`.

The health endpoint reports API availability. Successful migrations or `php artisan db:show --database=mysql` inside the backend container also confirm database connectivity.

### Daily commands

Run these from the repository root.

```powershell
docker compose --env-file .env.docker up -d
docker compose --env-file .env.docker ps
docker compose --env-file .env.docker logs -f
docker compose --env-file .env.docker down
```

Rebuild after changing a Dockerfile.

```powershell
docker compose --env-file .env.docker up -d --build
```

### Verify persistence

After running migrations, stop and start the services again, then check the migration status.

```powershell
docker compose --env-file .env.docker down
docker compose --env-file .env.docker up -d
docker compose --env-file .env.docker exec backend php artisan migrate:status
```

The `mysql-data` volume retains the database across normal stops and starts. The `down -v` option removes named volumes and their data.

### Troubleshooting

Inspect individual service logs if startup fails.

```powershell
docker compose --env-file .env.docker logs backend
docker compose --env-file .env.docker logs frontend
docker compose --env-file .env.docker logs db
```

Check that Docker is running, the configured host ports are available, and the local environment file has been created. If dependency downloads time out, check connectivity and restart the affected service. The download caches persist across normal container restarts.

### Developer verification

Each developer should run the first-time setup on their own machine, open the Vue and API addresses, run migrations, and confirm migration status persists after restarting. Record the results in the pull request.

---

## Testing

The backend includes PHPUnit configuration and example tests. The frontend provides a TypeScript check through `npm run typecheck`. Broader coverage is planned below.

| Layer                      | Planned coverage                                                                                          |
| -------------------------- | --------------------------------------------------------------------------------------------------------- |
| Backend                    | Unit and feature tests, API endpoints, database behavior, authentication, permissions, and business rules |
| Frontend                   | Components, views, state management, form validation feedback, and API integration                        |
| Integration and end-to-end | SPA/API interaction, role-specific access, client data isolation, and critical business workflows         |

Record test commands once tools and scripts are committed. Test changes before review and verify integrated workflows before merging.

---

## Development roadmap

The six phases sequence work toward the full platform.

| Phase                                    | Scope                                                                                                     | Status  |
| ---------------------------------------- | --------------------------------------------------------------------------------------------------------- | ------- |
| 1 · Foundation                           | Backend, frontend, database, authentication, users, roles, company settings, audit logging, Docker        | Planned |
| 2 · Client management                    | Companies, contacts, profiles, timeline, custom fields, documents, import and export                      | Planned |
| 3 · Sales and CRM                        | Leads, assignment, pipelines, deals, tasks, calendars, booking, web-to-lead forms                         | Planned |
| 4 · Billing and financial management     | Catalogue, quotations, approvals, e-signatures, invoices, payments, allocation, reminders, credit notes   | Planned |
| 5 · Support and client portal            | Tickets, assignment, SLAs, escalation, surveys, client documents and communication                        | Planned |
| 6 · Automation and business intelligence | Workflows, triggers, real-time updates, health scores, dashboards, reports, targets, leaderboards, search | Planned |

---

## Design philosophy

- **Consistency** — Maintain coherent records across the client lifecycle.
- **Traceability** — Preserve relevant business activity and document history.
- **Maintainability** — Separate module responsibilities and business rules.
- **Usability** — Keep information-heavy screens clear and accessible.
- **Scalability** — Use modular boundaries and supporting services as needs grow.

## Future enhancements

Potential extensions include AI-assisted business insights, intelligent client health analysis, predictive sales insights, advanced workflow automation, additional third-party integrations, advanced analytics, and expanded reporting. These are future possibilities without an implementation commitment.

---

## Project information

| Item               | Details                                         |
| ------------------ | ----------------------------------------------- |
| Project name       | ClientSphere                                    |
| Application        | Enterprise CRM and Business Management Platform |
| Business scenario  | NexaSoft Solutions, fictional company           |
| Location           | Addis Ababa, Ethiopia                           |
| Architecture       | Modular monolith with separate SPA and REST API |
| Frontend           | Vue 3 + TypeScript                               |
| Backend            | Laravel + PHP                                   |
| Database           | MySQL                                           |
| Development status | In development                                  |

<p align="center">
  <strong>ClientSphere — Client relationships and business operations in one workspace.</strong>
</p>
