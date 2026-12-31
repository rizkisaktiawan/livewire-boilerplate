# System Architecture — Laravel Livewire Boilerplate

## 1. Overview

The application is a Laravel monolith with **Livewire 4** components and **Flux UI** on
top. Pages are rendered server-side and updated over Livewire requests; there is no
separate SPA frontend.

```
[ Browser ]
     |
     v
[ nginx / PHP-FPM ]
     |
     v
[ Laravel router + middleware ]
  web, auth, verified, can:<permission>
     |
     v
[ Livewire components ]  -->  [ Action classes ]  -->  [ Eloquent models ]
     |                                                      |
     v                                                      v
[ Blade + Flux views ]                              [ MySQL / SQLite ]
```

## 2. Directory Structure & Responsibilities

| Path                        | Responsibility                                                                 |
| --------------------------- | ------------------------------------------------------------------------------ |
| `app/Actions/`              | Business logic in invokable classes (`Users`, `Departments`, `Reports`, `Exports`). |
| `app/Livewire/`             | Class-based Livewire components: `User/Index`, `Role/Index`, `Department/Index`, `ActivityLogs`, `Dashboard`, `QueueMonitor`, `GlobalSearch`, `NotificationsMenu`, `Settings/*`. |
| `app/Modules/`              | Self-contained feature modules with `Livewire`, `Models` and `Views` (example: `Files`). |
| `app/Models/`               | Eloquent models: `User`, `Role`, `Permission`, `Department`, `ActivityLog`, `Setting`. |
| `app/Policies/`             | Authorization policies for User, Role and Department.                          |
| `app/Http/Middleware/`      | `SecurityHeaders`, `ApplySettings`, active-user enforcement.                   |
| `app/Http/Controllers/`     | `HealthCheckController` for `/health`.                                         |
| `app/Providers/`            | `AppServiceProvider` (strict mode, rate limiter, notification channels), `FortifyServiceProvider`, `ModuleServiceProvider`. |
| `routes/web.php`            | Main application routes (`dashboard`, `users`, `roles`, `departments`, `activity-logs`, `files`, `queue`). |
| `routes/settings.php`       | Account and application settings routes.                                       |
| `resources/views/`          | Blade layouts, Flux components, Livewire views, error pages, export templates.  |
| `config/modules.php`        | Feature toggles for modules.                                                   |
| `config/dashboard.php`      | Dashboard widget list.                                                         |

## 3. Request Lifecycle & Security Model

1. **Routing** — requests enter through `routes/web.php` or `routes/settings.php`.
2. **Middleware** — `web`, `auth`, `verified`, and `can:<permission>` guards; `ApplySettings`
   loads database-backed settings and overrides config; security headers are added globally.
3. **Authentication** — Laravel Fortify with session cookies (HttpOnly/Secure), passkeys and TOTP 2FA.
4. **Authorization** — Spatie permissions; Livewire actions call `Gate::allows()` or
   `$this->authorize()` before changing state.
5. **Business logic** — actions inside `DB::transaction()` where several tables change.
6. **Audit** — model events via `spatie/laravel-activitylog` (`LogsActivity` with explicit
   `logOnly()` whitelists), `LogActivityAction` fills `action` and `ip_address` on every row,
   and `App\Actions\ActivityLog\RecordActivity` records auth, sync, import, export and bulk events.

## 4. Health & Operations

- `GET /up` — liveness; no dependency checks.
- `GET /health` — readiness; database, Redis (when configured), queue, storage, app version
  and last backup date.
- Scheduled backups and pruning run from `routes/console.php` via `spatie/laravel-backup`.
- Failed jobs are visible in the Queue Monitor and can be retried from the UI.
