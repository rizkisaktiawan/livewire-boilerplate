# Laravel Livewire Boilerplate

A production-ready starter kit for internal admin panels and back-office applications, built
with Laravel 13, Livewire 4, Flux UI and Tailwind CSS v4.

It ships with the parts every internal app needs on day one: authentication with 2FA and
passkeys, role-based access control, an audit trail, database-backed application settings,
notifications, file management, CSV/Excel/PDF exports, a queue monitor and health checks —
all covered by Pest tests and PHPStan level 8.

---

## Features

**Authentication & security**

- Laravel Fortify login, password reset, email verification, TOTP 2FA and passkeys.
- Public registration disabled; administrators create users or import them from CSV.
- Active/inactive users, rate-limited login and 2FA, "log out other browser sessions".
- Security headers (CSP, HSTS, frame options), global rate limiting, CSRF protection.

**Access management**

- Users: CRUD with soft delete/restore, role and department assignment, CSV import with
  per-row error reporting.
- Roles and permissions with a permission matrix (`spatie/laravel-permission`).
- Every Livewire action is authorized server-side.
- Departments as a complete sample module (CRUD, permissions, audit log, tests).

**Operations & observability**

- Audit log viewer with search and filters by user, model and date range, plus export.
- CSV/Excel/PDF exports for users, activity logs and dashboard reports.
- Database-backed application settings: app name, logo, timezone, locale, company data.
- Notification abstraction with database, mail and Telegram channels.
- File manager module with mime/size validation and configurable storage disk.
- Queue monitor for failed jobs with retry, forget and flush.
- Health endpoints: `/up` (liveness) and `/health` (readiness: database, Redis, queue,
  storage, app version, last backup).
- Scheduled backups and pruning with `spatie/laravel-backup`.
- Multi-stage Docker images and a `docker-compose.yml` stack.

**Developer experience**

- Class-based Livewire components, business logic in `app/Actions`.
- Modular structure under `app/Modules` with `make:module` and feature toggles.
- PHPStan level 8, Pint and Pest enforced in CI.
- Rename script for deriving a new project (`scripts/rename-app.sh`).
- Laravel Boost integration for AI coding agents.

---

## Tech Stack

| Layer      | Technology                                                     |
| ---------- | -------------------------------------------------------------- |
| Backend    | PHP 8.3+, Laravel 13, Laravel Fortify                          |
| Frontend   | Livewire 4, Flux UI, Tailwind CSS v4                           |
| Build      | Vite Plus driven by Bun                                        |
| Database   | MySQL 8 / MariaDB (SQLite for tests)                           |
| Packages   | spatie/laravel-permission, spatie/laravel-activitylog, spatie/laravel-backup |
| Exports    | phpoffice/phpspreadsheet, barryvdh/laravel-dompdf              |
| Quality    | Pest, Larastan (PHPStan level 8), Laravel Pint                 |
| AI tooling | Laravel Boost (guidelines, agent skills, MCP server)           |

---

## Requirements

- PHP `>= 8.3` with the usual Laravel extensions (BCMath, Ctype, JSON, Mbstring, OpenSSL,
  PDO, Tokenizer, XML, ZIP, GD) — the Docker image installs them for you.
- Composer
- Bun `>= 1.0`
- MySQL 8 / MariaDB, or SQLite for a quick local run

---

## Quick Start

```bash
# 1. Clone the repository
git clone <repository-url> my-app
cd my-app

# 2. Install dependencies, create .env, generate the key, migrate, seed, build assets
composer setup

# 3. Start the app (server, queue listener, Vite dev server)
composer dev
```

`composer setup` runs `composer install`, copies `.env.example` to `.env`, generates the app
key, runs migrations and seeders, installs Bun packages and builds the frontend assets.
Configure your database credentials in `.env` **before** running it if you are not using
SQLite.

The seeder creates a demo administrator on non-production environments:

```
Email:    test@example.com
Password: password
```

Change or remove this account before deploying.

---

## Docker

```bash
docker compose up -d --build
```

The stack runs `app` (PHP-FPM), `web` (nginx), `queue`, `scheduler`, a one-off `migrate`
service and MySQL. Health checks hit `/up` on the web container. See
[Infrastructure & Deployment](docs/INFRASTRUCTURE.md) for deploy, rollback and restore
procedures.

---

## Quality Checks

```bash
composer ci:check     # Pint + PHPStan level 8 + Pest (what CI runs)
composer test         # Pint check + Pest
composer lint         # fix code style with Pint
composer types:check  # static analysis only
```

Current status: 163 tests / 465 assertions passing, PHPStan level 8 with 0 errors, and
`composer audit` / `bun audit` clean.

---

## Project Structure

```
app/
├── Actions/          # Business logic (users, departments, reports, exports)
├── Http/             # Middleware (security headers, settings), health controller
├── Livewire/         # Class-based Livewire components
├── Models/           # Eloquent models
├── Modules/          # Self-contained feature modules (example: Files)
├── Notifications/    # Notification classes and channels
└── Policies/         # Authorization policies
database/             # Migrations, factories, seeders
docs/                 # Documentation hub (single source of truth)
resources/views/      # Blade layouts, Flux components, Livewire views
routes/               # web.php and settings.php
scripts/              # rename-app.sh
tests/                # Pest feature tests
```

---

## Documentation

The full documentation lives in [`docs/`](docs/README.md):

- [Product Requirements](docs/PRD.md)
- [System Architecture](docs/ARCHITECTURE.md) · [Backend](docs/BACKEND.md) · [Frontend](docs/FRONTEND.md)
- [UI/UX Design Guidelines](docs/DESIGN.md)
- [Infrastructure & Deployment](docs/INFRASTRUCTURE.md)
- [Developer & AI Workflow](docs/WORKFLOW.md) · [AI Agent Guidelines](docs/AGENTS.md)
- [Project Roadmap & TODO](docs/TODO.md) · [Readiness Audit](docs/AUDIT.md)

---

## Contributing

See [CONTRIBUTING.md](CONTRIBUTING.md). Changes to behavior need a Pest test, and pull
requests must pass `composer ci:check` and `bun run build`.

---

## License

Released under the [MIT license](LICENSE).
