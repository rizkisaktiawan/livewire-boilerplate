# Changelog

All notable changes to this project are documented here. The format follows
[Keep a Changelog](https://keepachangelog.com/en/1.1.0/) and the project uses
[Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [Unreleased]

### Added

- CSV/Excel/PDF exports for users, activity logs and dashboard reports (`app/Actions/Exports/ExportData.php`).
- Database-backed application settings (name, logo, timezone, locale, company data) with an admin page.
- File manager module with validated uploads, downloads and deletion.
- Queue monitor for failed jobs with retry, forget and flush actions.
- Notification abstraction with database, mail and Telegram channels.
- Breadcrumbs and configurable dashboard widgets.
- Audit log filters by user, model and date range.
- System health checks for queue, storage, application version and last backup.
- `make:module` generator and `config/modules.php` feature toggles.

### Changed

- Business logic moved from Livewire components into action classes.
- User import now reports the failing row number and reason.
- Policies use the same permission names as the seeder.
- Strict Eloquent mode enabled outside production.

### Fixed

- Public registration removed.
- "Log out other browser sessions" now revokes other sessions with a current-password check.
- Livewire actions enforce their permissions server-side.

## [1.0.0] - 2026-11-19

- Initial enterprise Livewire starter kit.
