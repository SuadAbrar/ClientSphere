# ClientSphere — Enterprise CRM & Business Management Platform

<p align="center">
  <img src="https://img.shields.io/badge/Project-ClientSphere-123B35?style=for-the-badge" alt="ClientSphere" />
  <img src="https://img.shields.io/badge/Status-Planning-0F766E?style=for-the-badge" alt="Planning" />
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

The badges represent the intended stack. The repository currently contains documentation only. No application, dependencies, or infrastructure have been implemented here.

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

The current tracked tree contains only the README.

```text
ClientSphere/
└── README.md
```

There are no backend or frontend directories, manifests, routes, models, controllers, middleware, migrations, seeders, tests, environment examples, or Docker files yet.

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

These are design requirements. No application code is present to verify operational protections.

---

## Getting started

There is no runnable application yet. The following bootstrap sequence is proposed for foundation work. Revisit it when the application and dependency manifests are committed.

### Prerequisites

The intended tools are PHP, Composer, Node.js with npm, MySQL, and Git. Docker and Docker Compose are planned for local development. Exact version requirements are not pinned.

### 1. Clone the repository

```powershell
git clone https://github.com/SuadAbrar/ClientSphere.git
cd ClientSphere
```

### 2. Backend setup

To create the initial Laravel scaffold in the repository root, when starting foundation development.

```powershell
composer create-project laravel/laravel backend
cd backend
```

For an existing scaffold, install dependencies with `composer install`. If `.env.example` exists and `.env` does not, copy the example.

```powershell
Copy-Item .env.example .env
```

Create a local MySQL database named `clientsphere` and update the connection values in `backend/.env`. Replace the placeholder credentials with your local database credentials.

```dotenv
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=clientsphere
DB_USERNAME=your_database_user
DB_PASSWORD=your_database_password
```

Initialize the Laravel application key during environment setup. Once the database is configured, run migrations and start the development server from `backend`.

```powershell
php artisan migrate
php artisan serve
```

The usual development address is `http://localhost:8000`. No seeders exist yet. Once seeders are available, `php artisan db:seed` can populate the development database.

### 3. Frontend setup

From the repository root, the Vue scaffolder can create the proposed frontend. Select TypeScript and consider Vue Router and Pinia when prompted.

```powershell
npm create vue@latest frontend
cd frontend
npm install
npm run dev
```

The scaffold typically starts Vite at `http://localhost:5173`. Axios and Tailwind CSS will require integration during foundation work. The API base URL environment variable will be defined with the frontend API client.

### 4. Docker

Docker Compose is planned. No Dockerfile or Compose configuration exists yet, so container build, startup, migration, logging, and shutdown commands are unavailable.

---

## Testing

No test dependencies, configuration, or test files are present. No test results are available.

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
| Frontend           | Vue 3 + TypeScript, planned                     |
| Backend            | Laravel + PHP, planned                          |
| Database           | MySQL, planned                                  |
| Development status | Planning                                        |

<p align="center">
  <strong>ClientSphere — Client relationships and business operations in one workspace.</strong>
</p>
