# Boilerplate Readiness Audit — Report

**Criteria source:** `BOILERPLATE_AUDIT.md` (outside the repository).
**Audit date:** 2026-12-03.
**Rule:** evidence is mandatory (`path:line` or command output). Code was **not changed** during the audit phase.
**Score:** `PASS / (total criteria - N/A)` per category.
**Status:** `PASS` · `PARTIAL` · `FAIL` · `N/A`.

> This document is a **frozen snapshot** of the audit. For remediation progress see [TODO.md](TODO.md).
> When the code changes, update the tables here and record a new audit date.
>
> **Post-fix status (2026-12-03):** P1–P4 were completed. The tables below show the current
> status; the score rose from 17% to **63%** (19 PASS, 11 PARTIAL, 0 FAIL).
> The remaining PARTIAL items are tracked in [TODO.md](TODO.md) §4; some need a real
> requirement (SSO, approval workflow) rather than code.

---

## 1. Command Results

| #   | Command                                        | Result                                                                              |
| --- | ---------------------------------------------- | ----------------------------------------------------------------------------------- |
| 1   | `composer audit`                               | **No security vulnerability advisories found.**                                     |
| 2   | `bun audit`                                    | **2 high** — `vite-plus@1.4.0` > `oxlint`: GHSA-p79r-mf8q-r78h, GHSA-5qr3-w62x-jmwx |
| 3   | `vendor/bin/pint --test --format agent`        | **passed**                                                                          |
| 4   | `vendor/bin/phpstan analyse --memory-limit=1G` | **failed — 20 errors** (level 7)                                                    |
| 5   | `php artisan test --compact`                   | **125 passed, 369 assertions** (5.3s)                                               |
| 6   | `bun install --frozen-lockfile`                | **no changes** (255 packages)                                                       |
| 7   | `bun run build`                                | **built in 361ms**                                                                  |

PHPStan errors per file:

| File                                 | Lines           | Identifier                                                                    |
| ------------------------------------ | --------------- | ----------------------------------------------------------------------------- |
| `app/Livewire/Dashboard.php`         | 83–92, 100, 103 | `argument.type` (fputcsv/fclose), `property.notFound` (`ActivityLog::$count`) |
| `app/Livewire/GlobalSearch.php`      | 47, 192, 225    | `missingType.iterableValue`, `nullsafe.neverNull`, `missingType.return`       |
| `app/Livewire/NotificationsMenu.php` | 17, 34          | `missingType.generics`, `missingType.return`                                  |
| `app/Livewire/Settings/Security.php` | 322, 340        | `missingType.generics`, `staticMethod.notFound`                               |

---

## 2. Readiness Score

| Category                  | PASS | PARTIAL | FAIL | N/A | Score |
| ------------------------- | ---: | ------: | ---: | --: | ----: |
| 1. Enterprise Ready       |    4 |       2 |    0 |   0 |   67% |
| 2. Robust                 |    5 |       3 |    0 |   0 |   63% |
| 3. Scalable as a Template |    7 |       1 |    0 |   0 |   88% |
| 4. Production Ready       |    3 |       5 |    0 |   0 |   38% |
| **Total**                 |   19 |      11 |    0 |   0 |   63% |

---

## 3. Criteria Tracker

### 3.1 Enterprise Ready (Internal App)

| ID    | Criterion                                                                                       | Status  | Evidence                                                                                                                                                                                                                                                                          |
| ----- | ----------------------------------------------------------------------------------------------- | ------- | --------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| E-1.1 | Full auth: login, password reset, 2FA (Fortify); SSO (LDAP/OIDC/Azure AD) via config            | PARTIAL | `config/fortify.php:164-176` (login, password reset, email verification, 2FA, passkeys). No SSO/LDAP/OIDC configuration.                                                                                                                                                          |
| E-1.2 | RBAC with `spatie/laravel-permission`; every Livewire action calls `authorize()`/`abort_unless` | PASS    | Every action checked: `Gate::allows()`/`$this->authorize()` in `User/Index.php`, `Role/Index.php`, `Department/Index.php`, `ActivityLogs.php`, `Dashboard::exportReport()`, `Files/Index.php`, `QueueMonitor.php`; new permissions `manage-settings`, `manage-files`, `manage-queue`. |
| E-1.3 | Audit trail with `spatie/laravel-activitylog`: who, what, when                                   | PASS    | `LogsActivity` with `logOnly()` whitelists on `User`, `Role`, `Department`, `BusinessUnit`, `Setting`, `Attachment`, `Permission`; `App\Actions\ActivityLog\LogActivityAction` fills `action` + `ip_address` on every row; `RecordActivity` for auth (Fortify/Login/Logout/Failed/PasswordReset/2FA), role/permission sync, imports, exports and bulk actions; viewer `app/Livewire/ActivityLogs.php` + `activity_log` table. |
| E-1.4 | User management: CRUD, active/inactive, session management                                      | PASS    | CRUD + soft delete/restore; `add_is_active_to_users_table` migration; `EnsureUserIsActive` + `Fortify::authenticateUsing`; `Auth::logoutOtherDevices()` with `current_password`.                                                                                                  |
| E-1.5 | Soft deletes for business data; central timezone & locale (id/en)                               | PARTIAL | `SoftDeletes` on User/Role/Department; timezone & locale set from Application Settings (`app/Models/Setting.php`, `ApplySettings`). No `lang/id` translations for the whole UI yet.                                                                                                |
| E-1.6 | Notifications (mail/Telegram/database), import/export (Excel/PDF), validated file uploads       | PASS    | `SystemNotification` + database/mail/Telegram channels; validated File Manager; CSV/Excel/PDF export (`app/Actions/Exports/ExportData.php`) for users, activity logs and dashboard.                                                                                                |

### 3.2 Robust

| ID    | Criterion                                                                                                          | Status  | Evidence                                                                                                                                                                                   |
| ----- | ------------------------------------------------------------------------------------------------------------------ | ------- | ------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------ |
| R-2.1 | Pest: feature tests for auth, RBAC, sample CRUD; core coverage ≥70–80%                                             | PARTIAL | `php artisan test --compact` → 194 passed / 585 assertions; feature tests for auth, RBAC, CRUD, actions, modules. Coverage is still not measured (no xdebug/pcov).                          |
| R-2.2 | Larastan level 8+ and Pint must pass in CI                                                                         | PASS    | `phpstan.neon` level 8; `phpstan analyse` → **0 errors**; Pint passes; both run through `composer ci:check` in CI.                                                                          |
| R-2.3 | Strict mode outside production: `Model::shouldBeStrict()`, `preventLazyLoading`, `preventSilentlyDiscardingAttributes` | PASS    | `Model::shouldBeStrict(! app()->isProduction())` in `AppServiceProvider::configureDefaults()`.                                                                                              |
| R-2.4 | Business logic in Action/Service classes, not in Livewire components                                               | PASS    | `app/Actions/Users/{SaveUser,ImportUsers}.php`, `app/Actions/Departments/SaveDepartment.php`, `app/Actions/Reports/BuildDashboardReport.php`, `app/Actions/Exports/ExportData.php`; tests in `tests/Feature/Actions/SaveUserActionTest.php`. |
| R-2.5 | Livewire: `#[Locked]` for sensitive properties, form objects, `#[Lazy]` for heavy components                        | PARTIAL | `#[Locked]` only in `Settings/Security.php` & `TwoFactor/RecoveryCodes.php`; CRUD `editingId`/`deletingId` are not `#[Locked]`; no form objects; no `#[Lazy]`.                            |
| R-2.6 | Queue: retry, backoff, failed jobs table, idempotent jobs                                                          | PARTIAL | `failed_jobs` table; retry/forget/flush UI (`app/Livewire/QueueMonitor.php`); `--tries=3` in compose. No explicit `backoff`; job idempotency is not guaranteed.                            |
| R-2.7 | DB: reversible migrations, clear FKs & indexes, `DB::transaction`, utf8mb4, MySQL strict mode                      | PASS    | Every migration has `down()`; FKs complete; `utf8mb4` + `strict=true`; `DB::transaction` in save/import actions.                                                                            |
| R-2.8 | Rate limiting on login and sensitive endpoints                                                                     | PASS    | Login 5/min, 2FA 5/min, passkeys 10/min (`app/Providers/FortifyServiceProvider.php`); global web limiter 300/min (`AppServiceProvider::WEB_RATE_LIMIT`).                                  |

### 3.3 Scalable as a Template

| ID    | Criterion                                                                                                                | Status  | Evidence                                                                                                                                                    |
| ----- | ------------------------------------------------------------------------------------------------------------------------ | ------- | ------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| S-3.1 | One-command setup (`composer setup`/`init.sh`): install, `.env`, key, migrate, seed, `bun install && bun run build`       | PASS    | `composer.json` `setup` script → `composer install`, `.env`, `key:generate`, `migrate --force`, `db:seed --force`, `bun install`, `bun run build`; verified on a clean clone (5.6 s). |
| S-3.2 | Rename/brand script: app name, namespace, no hard-coded logo                                                             | PASS    | `scripts/rename-app.sh` replaces `APP_NAME`, Composer package name, PHP namespace; welcome page uses `config('app.name')`; logo comes from Settings.           |
| S-3.3 | Complete and documented `.env.example`                                                                                   | PASS    | `.env.example`: APP/DB/session/queue/backup/redis/mail/docker variables with comments.                                                                       |
| S-3.4 | Modular structure (`app/Domains/*`/`app/Modules/*`) with one complete sample module                                      | PASS    | `app/Modules/Files/{Livewire,Models,Views}` as the sample module; `app/Console/Commands/MakeModule.php`; test `tests/Feature/ModuleStructureTest.php`.        |
| S-3.5 | Custom stubs (`stub:publish`) matching project conventions                                                               | PASS    | `stubs/` contains 55 stubs from `php artisan stub:publish`, including `pest.stub` and `model.stub`.                                                           |
| S-3.6 | Documentation: README quickstart, `docs/`, CHANGELOG, semantic versioning                                                | PASS    | README + `docs/`; `CHANGELOG.md` (Keep a Changelog + SemVer); `config('app.version')` reported by `/health`.                                                   |
| S-3.7 | Maintenance: Dependabot/Renovate, LICENSE, CONTRIBUTING, issue/PR templates, "Template repository" enabled                | PARTIAL | `.github/dependabot.yml`, `LICENSE`, `CONTRIBUTING.md`, issue & PR templates exist. The "Template repository" flag is still unverified (no GitHub access).     |
| S-3.8 | Feature toggles via config                                                                                               | PASS    | `config/modules.php`; route, sidebar and breadcrumb for File Manager use `config('modules.files.enabled')`.                                                    |

### 3.4 Production Ready

| ID    | Criterion                                                                                                              | Status  | Evidence                                                                                                                                                                              |
| ----- | ---------------------------------------------------------------------------------------------------------------------- | ------- | --------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| P-4.1 | Multi-stage Dockerfile (Bun assets + PHP-FPM) and dev/prod compose                                                     | PASS    | `Dockerfile` multi-stage (vendor/assets/app/web) + `docker-compose.yml` (app, web, migrate, queue, scheduler, db). `app` & `web` builds verified via Podman.                          |
| P-4.2 | Bun only for build tooling; `bun.lock` committed; CI runs `bun install --frozen-lockfile`                               | PASS    | `bun.lock` committed; Docker and CI use `bun install --frozen-lockfile`.                                                                                                              |
| P-4.3 | Optimizations: `config:cache`, `route:cache`, `view:cache`, `event:cache`, `composer install --no-dev --optimize-autoloader` | PARTIAL | `docker-compose.yml` app: `config:cache`, `route:cache`, `view:cache`; `event:cache` missing. Dockerfile uses `--no-dev` + `dump-autoload --optimize`.                                 |
| P-4.4 | Infrastructure: Redis (cache/session/queue), worker via Supervisor/systemd, scheduler cron                              | PARTIAL | Redis is available, but session/cache/queue default to `database` (`docker-compose.yml`). Worker & scheduler run as compose services, not Supervisor/systemd.                          |
| P-4.5 | Observability: structured logs, error tracking (Sentry/Flare), health endpoint, Pulse                                     | PARTIAL | `/up` + `/health` (DB, Redis, queue, storage, version, last backup); `stack`/`daily`/`stderr` logs. No Sentry/Flare/Pulse (needs a dependency or account).                             |
| P-4.6 | Security: `APP_DEBUG=false`, trusted proxies, security headers, audit in CI, secrets in environment                      | PASS    | `SecurityHeaders.php`, trusted proxies, compose `APP_DEBUG=false`; CI runs `composer audit` + `bun audit` (both clean).                                                                |
| P-4.7 | `spatie/laravel-backup` scheduled and a tested restore procedure                                                         | PARTIAL | `routes/console.php` backup:clean/run/monitor; restore procedure documented in `docs/INFRASTRUCTURE.md`. Not yet tested end-to-end in a real environment.                              |
| P-4.8 | CI/CD: lint → analyse → test → build → deploy; `migrate --force`; rollback plan                                          | PARTIAL | CI: audit + build + `composer ci:check`; `migrate --force` in compose; rollback plan in `docs/INFRASTRUCTURE.md`. No automated deploy.                                                 |

---

## 4. Definition of Done

| #   | Criterion                                                                 | Result  | Reason                                                                                                                                             |
| --- | ------------------------------------------------------------------------- | ------- | -------------------------------------------------------------------------------------------------------------------------------------------------- |
| 1   | `git clone` → one command → app running in <5 minutes                     | PARTIAL | `composer setup` exists and was verified on a clean copy (5.6 s), but the clone needs a running database first.                                     |
| 2   | Green CI (Pint, Larastan, Pest, audit)                                    | PASS    | `composer ci:check` green (Pint, PHPStan L8 0 errors, 163 tests); CI runs audit + build.                                                            |
| 3   | One sample module (CRUD + permission + audit log + test) can be duplicated | PASS    | Department module: `app/Livewire/Department/Index.php`, `tests/Feature/DepartmentModuleTest.php`; `make:module` scaffolds new modules.              |
| 4   | Docker image builds and runs on a clean server                            | PASS    | `app` and `web` images build via Podman; `php artisan --version` inside `app` → Laravel 13.45.0.                                                    |
| 5   | Runbook: deploy, rollback, backup/restore                                 | PASS    | `docs/INFRASTRUCTURE.md`: Deploy, Rollback, Backup and Restore, Health checks, Application Rename.                                                  |

---

## 5. Module Inventory

Status: `PRESENT` / `PARTIAL` / `MISSING`.

| Module                                                                                                  | Category    | Status  | Location                                                                                                      |
| ------------------------------------------------------------------------------------------------------- | ----------- | ------- | ------------------------------------------------------------------------------------------------------------- |
| Auth (login, logout, reset, 2FA, password change, throttling)                                           | Required    | PRESENT | `config/fortify.php`, `app/Providers/FortifyServiceProvider.php`, `resources/views/livewire/auth/`           |
| User Management (CRUD, active/inactive, assign role, admin password reset, avatar)                       | Required    | PARTIAL | `app/Livewire/User/Index.php` (active/inactive present; avatar missing)                                       |
| Role & Permission (role CRUD, permission matrix, per-module seeder)                                     | Required    | PRESENT | `app/Livewire/Role/Index.php`, `database/seeders/RolePermissionSeeder.php`                                    |
| Profile/Account (edit profile, change password, 2FA, active sessions)                                   | Required    | PRESENT | `app/Livewire/Settings/Profile.php`, `app/Livewire/Settings/Security.php`                                     |
| Audit Log (read-only viewer, filter by user/model/date)                                                 | Required    | PRESENT | `app/Livewire/ActivityLogs.php` (search + user/model/date filters)                                            |
| App Settings (app name, logo, timezone, locale, company data in DB)                                     | Required    | PRESENT | `app/Livewire/Settings/Application.php`, `app/Models/Setting.php`, `app/Http/Middleware/ApplySettings.php`    |
| Dashboard (widget slot for other modules)                                                               | Required    | PRESENT | `app/Livewire/Dashboard.php` + `config/dashboard.php` + `resources/views/dashboard/widgets/`                  |
| Layout & UI kit (permission-aware sidebar, breadcrumbs, tables, modals, forms, toasts, dark mode, empty/error states) | Required | PRESENT | `resources/views/components/breadcrumbs.blade.php`, `resources/views/layouts/app/sidebar.blade.php` |
| Error pages (branded 403, 404, 419, 500, 503)                                                           | Required    | PRESENT | `resources/views/errors/`                                                                                     |
| Notifications (database + bell + mark-as-read; mail/Telegram behind one abstraction)                    | Recommended | PRESENT | `app/Livewire/NotificationsMenu.php`, `app/Notifications/SystemNotification.php`, `app/Notifications/Channels/TelegramChannel.php` |
| Import/Export (Excel/PDF/CSV, per-row validation, error report)                                         | Recommended | PRESENT | CSV import with per-row errors (`app/Actions/Users/ImportUsers.php`); CSV/Excel/PDF export via `app/Actions/Exports/ExportData.php` |
| File Manager (Storage, mime/size validation, S3/MinIO, polymorphic attachment)                          | Recommended | PRESENT | `app/Modules/Files/Livewire/Index.php`, `app/Modules/Files/Models/Attachment.php`                             |
| Master Data (department/unit/position/branch)                                                           | Recommended | PRESENT | `app/Livewire/Department/Index.php`                                                                           |
| Job/Queue Monitor (failed jobs + retry)                                                                 | Recommended | PRESENT | `app/Livewire/QueueMonitor.php`, `tests/Feature/QueueMonitorTest.php`                                         |
| System Health (DB, queue, disk, app version, last backup)                                               | Recommended | PRESENT | `app/Http/Controllers/HealthCheckController.php` (DB, Redis, queue, storage, version, last backup)            |
| API Foundation (Sanctum, `/api/v1`, standard resources, Scramble)                                       | Recommended | MISSING | —                                                                                                             |
| Global Search (Ctrl+K command palette)                                                                  | Recommended | PRESENT | `app/Livewire/GlobalSearch.php`                                                                               |
| Login History (IP, device, time, failed attempts)                                                       | Recommended | MISSING | —                                                                                                             |
| Sample module (complete CRUD: permission, audit, test, export)                                          | Recommended | PRESENT | `app/Livewire/Department/Index.php` + `tests/Feature/DepartmentModuleTest.php`                                |
| Localization (id/en, language switcher, structured translation files)                                   | Recommended | MISSING | —                                                                                                             |
| SSO (LDAP/OIDC/Azure AD)                                                                                | Optional    | MISSING | —                                                                                                             |
| Approval/Workflow                                                                                       | Optional    | MISSING | —                                                                                                             |
| Comments & Mentions                                                                                     | Optional    | MISSING | —                                                                                                             |
| Tagging/Categories                                                                                      | Optional    | MISSING | —                                                                                                             |
| Document Numbering (e.g. `001/INV/XII/2026`, reset per period)                                          | Optional    | MISSING | —                                                                                                             |
| Telegram/WhatsApp Bot                                                                                   | Optional    | MISSING | —                                                                                                             |
| Impersonate (must be recorded in the audit log)                                                         | Optional    | MISSING | —                                                                                                             |
| Multi-tenant/Multi-unit                                                                                 | Optional    | MISSING | Excluded (see TODO §2)                                                                                        |
| Scheduled Reports                                                                                       | Optional    | MISSING | —                                                                                                             |
| Webhook                                                                                                 | Optional    | MISSING | —                                                                                                             |
| Backup Manager UI                                                                                       | Optional    | MISSING | —                                                                                                             |
| Feature Flags (Pennant)                                                                                 | Optional    | MISSING | —                                                                                                             |
| Realtime (Reverb)                                                                                       | Optional    | MISSING | —                                                                                                             |
| Calendar/Kanban                                                                                         | Optional    | MISSING | —                                                                                                             |

**Keep out of core:** business-specific modules (inventory, POS, HR); page builders/CMS; internal chat; heavy dependencies that are rarely used.

---

## 6. Critical Findings

Sorted by severity. IDs are referenced from [TODO.md](TODO.md).

| ID   | Severity | Finding                                                                                                    | Evidence                                                                                                                                                                                      | Fix                                                                          | Effort |
| ---- | -------- | ---------------------------------------------------------------------------------------------------------- | --------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------- | ------ |
| H-01 | High     | Public registration was enabled even though this is an internal app; `docs/AGENTS.md` §2 requires it off.  | `config/fortify.php:164` (`Features::registration()`); `/register` route active (`tests/Feature/Auth/RegistrationTest.php`).                                                                   | Remove `Features::registration()`; delete the registration view/route.        | S      |
| H-02 | High     | "Log out other sessions" called a non-existent method → 500 error.                                         | `app/Livewire/Settings/Security.php:340` (`Auth::logoutOtherCurrentDevices()`); the framework only has `logoutOtherDevices()` (`vendor/laravel/framework/src/Illuminate/Auth/SessionGuard.php:762`). | Use `logoutOtherDevices()` and validate `current_password`.                   | S      |
| H-03 | High     | 2 high vulnerabilities in the build dependency `vite-plus@1.4.0`.                                          | `bun audit` → GHSA-p79r-mf8q-r78h, GHSA-5qr3-w62x-jmwx.                                                                                                                                       | Upgrade `vite-plus`/`oxlint`; re-pin `bun.lock`.                             | S      |
| M-01 | Medium   | CI was not green: PHPStan level 7, 20 errors including undefined properties.                               | `phpstan analyse` → 20 errors (`Dashboard.php:83-103`, `GlobalSearch.php:47,192,225`, `NotificationsMenu.php:17,34`, `Security.php:322,340`).                                                 | Raise to level 8, fix the errors, enforce it in CI.                          | M      |
| M-02 | Medium   | CSV import could overwrite existing users with only `create-users`, and create departments without permission. | `app/Livewire/User/Index.php:255-300` (`updateOrCreate` + `Department::firstOrCreate`); guard only `create-users`.                                                                             | Restrict updates to `edit-users`; authorize department creation; report failing rows. | S |
| M-03 | Medium   | Dashboard analytics export had no authorization.                                                           | `app/Livewire/Dashboard.php:69` (`exportReport()` without `abort_unless`).                                                                                                                     | Add a dedicated export/report permission.                                    | S      |
| M-04 | Medium   | Strict mode was off → N+1 queries and silently discarded attributes went undetected.                       | `grep` for `shouldBeStrict`/`preventLazyLoading`/`preventSilentlyDiscarding` → 0 hits.                                                                                                         | Enable it in `AppServiceProvider::boot()` outside production.                | S      |
| M-05 | Medium   | User management had no active/inactive status and session management was broken.                           | `database/migrations/0001_01_01_000000_create_users_table.php:14-22`; `Security.php:338-348`.                                                                                                  | Add an `is_active` column + login check; fix session logout.                 | M      |
| L-01 | Low      | Multi-table operations (user + role + activity log) had no transaction.                                    | `app/Livewire/User/Index.php:321-405`; `grep DB::transaction` → 0 hits.                                                                                                                        | Wrap them in `DB::transaction`.                                              | S      |
| L-02 | Low      | Policies and seeder disagreed; policies were not registered or used.                                       | `app/Policies/UserPolicy.php:29` (`update-users`) vs `database/seeders/RolePermissionSeeder.php:22` (`edit-users`); `grep Policy app/Providers bootstrap` → 0 hits.                          | Align permission names and use the policy in Livewire actions.               | S      |
| L-03 | Low      | Brand and licensing were not template-ready.                                                               | `resources/views/welcome.blade.php:31` hard-coded the app name; no `LICENSE` although `composer.json` said MIT.                                                                                | Add a rename script + a LICENSE file.                                        | S      |
