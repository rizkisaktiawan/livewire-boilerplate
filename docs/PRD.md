# Product Requirements Document (PRD) — Laravel Livewire Boilerplate

## 1. Executive Summary

Laravel Livewire Boilerplate is a production-ready starter kit for internal admin panels,
enterprise SaaS back offices and reactive web applications. It ships with authentication,
role-based access control, audit logging, settings, notifications, file management and
reporting so a new project starts from a secure, tested baseline instead of an empty Laravel
install.

## 2. Target User Personas

- **System administrator** — manages users, roles, permissions, application settings, security
  (2FA, passkeys) and operations (queue, health, backups).
- **End user** — uses dashboard modules, updates their profile and security credentials.
- **Developer / AI agent** — extends the boilerplate following the conventions in
  [AGENTS.md](AGENTS.md) and [WORKFLOW.md](WORKFLOW.md).

## 3. Core Functional Requirements

### 3.1 Authentication & Onboarding

- Login, logout and password reset through Laravel Fortify.
- Public registration is **disabled**: administrators create users or import them from CSV.
- Email verification workflow.
- Two-factor authentication (TOTP) with recovery codes.
- Passkey enrollment and passwordless login.
- Active/inactive user status enforced at login.
- Login and 2FA attempts are rate limited.

### 3.2 User & Access Management

- User CRUD with soft delete and restore, role assignment and department assignment.
- Active/inactive toggle.
- Role CRUD with a permission matrix.
- Permissions seeded per module; every Livewire action is authorized server-side.

### 3.3 Profile & Settings

- Profile information updates (name, email).
- Password change and "log out other browser sessions" with current-password confirmation.
- Appearance settings (light/dark/system).
- Account deletion with confirmation.
- Application settings stored in the database: app name, logo, timezone, locale and company
  data; applied at runtime by middleware.

### 3.4 Dashboard & Navigation

- Responsive sidebar and header built with Flux UI.
- Analytics dashboard with date-range filter and CSV/Excel/PDF report export.
- Configurable dashboard widgets (`config/dashboard.php`).
- Breadcrumbs on every page.
- Global search command palette (Ctrl+K).

### 3.5 Supporting Modules

- **Audit log** viewer with search and filters by user, model and date range, plus CSV/Excel/PDF export.
- **File manager** with mime/size validation and configurable storage disk.
- **Notifications** with database bell and database/mail/Telegram channels.
- **Queue monitor** for failed jobs with retry, forget and flush.
- **System health** endpoint covering database, Redis, queue, storage, app version and last backup.
- **Department management** as a complete sample module (CRUD, permissions, audit, tests).

## 4. Non-Functional Requirements

- **Security**: CSRF protection, secure session cookies, security headers (CSP, HSTS,
  frame options), strict validation, rate limiting, authorization on every action.
- **Quality**: PHPStan level 8, Pint formatting and Pest tests enforced in CI.
- **Performance**: Vite Plus builds, eager loading, chunked exports and paginated tables.
- **Maintainability**: thin Livewire components, action classes for business logic, modular
  structure (`app/Modules`), documentation as the single source of truth.
- **Operability**: multi-stage Docker images, health probes, scheduled backups, runbook for
  deploy, rollback and restore.
