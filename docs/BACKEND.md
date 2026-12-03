# Backend Architecture — Laravel Livewire Boilerplate

## 1. Technologies & Core Stack

- **Framework**: Laravel 13 (`laravel/framework`), PHP 8.3+.
- **Authentication**: Laravel Fortify — login, password reset, email verification, 2FA, passkeys. Public registration is disabled.
- **Authorization**: `spatie/laravel-permission` (roles, permissions, Gate integration).
- **Audit trail**: `spatie/laravel-activitylog`.
- **Backups**: `spatie/laravel-backup`.
- **Exports**: `phpoffice/phpspreadsheet` (XLSX) and `barryvdh/laravel-dompdf` (PDF).
- **Database**: MySQL 8 / MariaDB in production, SQLite for tests.
- **Static analysis**: Larastan (PHPStan level 8). **Style**: Laravel Pint.

## 2. Directory & Component Organization

- `app/Actions/` — invokable classes with the business logic:
  - `Users/SaveUser.php`, `Users/ImportUsers.php`
  - `Departments/SaveDepartment.php`
  - `Reports/BuildDashboardReport.php`
  - `Exports/ExportData.php`
  - `Fortify/ResetUserPassword.php`
- `app/Livewire/` — stateful components; they validate input, authorize actions and call
  actions. Business rules stay out of components.
- `app/Models/` — Eloquent models with ULID primary keys, casts and relationships.
- `app/Modules/` — optional self-contained modules registered by `ModuleServiceProvider`.
- `app/Providers/` — `AppServiceProvider` (strict mode, rate limiting, notification channels),
  `FortifyServiceProvider` (views, actions, limiters), `ModuleServiceProvider`.

## 3. Database & Migrations

- Migrations live in `database/migrations/` and are reversible.
- Seeders live in `database/seeders/`; `RolePermissionSeeder` defines every permission and
  must stay in sync with policies and route guards.
- User, Role and Department use soft deletes; users have an `is_active` flag enforced at login.
- Application settings are stored in the `settings` table and cached, then applied by
  `ApplySettings` middleware.

## 4. Notifications

`App\Notifications\SystemNotification` supports three channels selected by
`config/notifications.php`: `database`, `mail` and `telegram` (custom channel registered in
`AppServiceProvider`). The bell in the top bar reads the database notifications.

## 5. Testing & Quality Assurance

```bash
composer ci:check     # Pint + PHPStan level 8 + Pest
composer test         # Pint check + Pest
```

- Feature tests in `tests/Feature/`, Pest helpers in `tests/Pest.php`
  (`actingAsAdmin()`, permission helpers).
- Eloquent strict mode (`Model::shouldBeStrict()`) is enabled outside production, so tests
  fail on lazy loading and silently discarded attributes.
