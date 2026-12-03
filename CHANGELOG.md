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

- Dashboard and welcome views split into small Blade components (`components/dashboard/*`,
  `components/welcome/*`); dashboard export rows moved into `BuildDashboardReport`.
- All module tables now share datatable primitives (`components/datatable/*`): selection,
  row number, trashed row styling, actions menu, empty state and paginated footer.
- Business logic moved from Livewire components into action classes.
- Users table now shows account status, email verification and 2FA badges, and the export includes the same columns.
- Activity logs filters rebuilt as a labelled panel with quick date-range presets (24h / 7 days / 30 days / all time), an active-filter count and a reset action; the empty state now explains when filters hide all results and offers a reset.
- Delete confirmations now describe the real outcome (move to Trash Bin vs permanent delete), and blocked actions explain why before a dialog opens.
- User import now reports the failing row number and reason.
- Policies use the same permission names as the seeder.
- Strict Eloquent mode enabled outside production.

### Fixed

- Public registration removed.
- "Log out other browser sessions" now revokes other sessions with a current-password check.
- Livewire actions enforce their permissions server-side.

## [1.0.0] - 2026-11-19

- Initial enterprise Livewire starter kit.
