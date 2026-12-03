# Project Roadmap & TODO — Laravel Livewire Boilerplate

> **How to use this document**
>
> - **Humans:** work through §4 in priority order; tick `[x]` when done and record it in §6.
> - **AI agents:** read §3 for context, then pick **one** `[ ]` item from §4. Each item lists an audit ID (`H-01`), evidence, and a completion criterion — do not expand scope beyond it.
> - **Full audit report:** [AUDIT.md](AUDIT.md) (frozen snapshot with evidence per criterion). This file tracks **progress**, not evidence.
> - Project rules: `AGENTS.md` (root and `docs/`). After changing code run `vendor/bin/pint --dirty --format agent` and the related tests.

**Status legend:** `[ ]` not started · `[~]` in progress · `[x]` done · `[-]` cancelled/not needed.

---

## 1. Completed Milestones

- [x] Base Laravel 13 + Livewire 4 + Flux UI.
- [x] Fortify authentication, password management, 2FA, passkeys.
- [x] Account settings (Profile, Appearance, Security, Passkeys).
- [x] User Management & RBAC (Spatie Permission).
- [x] Department Management & hierarchy.
- [x] Activity Logs audit trail + search, filters and CSV/Excel/PDF export.
- [x] Bun package management & asset bundling.
- [x] GitHub Actions CI (Bun & Pest).
- [x] Documentation hub `docs/` (SSOT).
- [x] Security headers middleware.
- [x] Health endpoints (`/up` liveness, `/health` readiness).
- [x] Scheduled backup & pruning (`spatie/laravel-backup`).
- [x] Global rate limiting (300 req/min per user/IP).
- [x] Static analysis (PHPStan level 8) in CI.
- [x] Production Docker images + `docker-compose.yml`.
- [x] Database-backed application settings (name, logo, timezone, locale, company data).
- [x] Notification abstraction (database, mail, Telegram).
- [x] File manager module (`app/Modules/Files`).
- [x] Queue monitor for failed jobs.
- [x] CSV/Excel/PDF exports for users, activity logs and dashboard reports.

---

## 2. Backlog (not from the audit)

- [x] Advanced reporting & analytics dashboard.
- [-] Multi-tenant organization workspace (not needed at the moment).

---

## 3. Audit Summary (2026-12-03)

Details & evidence: **[AUDIT.md](AUDIT.md)**. The numbers below are the **post-fix status**; the initial snapshot lives in AUDIT.md.

| Category                  | PASS | PARTIAL | FAIL | Score |
| ------------------------- | ---: | ------: | ---: | ----: |
| 1. Enterprise Ready       |    4 |       2 |    0 |   67% |
| 2. Robust                 |    5 |       3 |    0 |   63% |
| 3. Scalable as a Template |    7 |       1 |    0 |   88% |
| 4. Production Ready       |    3 |       5 |    0 |   38% |
| **Total**                 |   19 |      11 |    0 |   63% |

**Command status (last run):**

| Command                         | Status                              |
| ------------------------------- | ----------------------------------- |
| `composer audit`                | ✅ clean                            |
| `bun audit`                     | ✅ clean                            |
| Pint                            | ✅ passed                           |
| PHPStan (level 8)               | ✅ 0 errors                         |
| Pest                            | ✅ 163 passed / 465 assertions      |
| `bun install --frozen-lockfile` | ✅ no changes                       |
| `bun run build`                 | ✅ passed                           |
| `composer ci:check`             | ✅ green (Pint + Pest + PHPStan L8) |

**Definition of Done:** 5/5 met — sample module, green CI, runbook, `composer setup` on a clean clone (5.6 s), and Docker `app`/`web` images built and `php artisan` running via Podman.

---

## 4. Improvement Plan (work here)

Priority order follows `BOILERPLATE_AUDIT.md` §Section 3. Every item has a **completion criterion** so it can be verified.

### P1 — Security & CI (do first)

| #   | Item                                                    | Audit ID    | Effort | Depends on | Done when                                                                                                                       |
| --- | ------------------------------------------------------- | ----------- | ------ | ---------- | ------------------------------------------------------------------------------------------------------------------------------- |
| [x] | Disable public registration                             | H-01        | S      | —          | `Features::registration()` removed; `/register` route gone; registration tests removed/adjusted.                                |
| [x] | Fix "Log out other sessions"                            | H-02        | S      | —          | `logoutOtherSessions()` uses `Auth::logoutOtherDevices()` + `current_password` validation; tests for success and wrong password. |
| [x] | Upgrade `vite-plus`/`oxlint` (2 high)                   | H-03        | S      | —          | `bun audit` clean; `bun run build` passes; `bun.lock` committed.                                                                |
| [x] | Green CI: PHPStan level 8 + 20 errors                   | M-01        | M      | H-03       | `phpstan analyse` 0 errors at level 8; Pint passes; `composer ci:check` green.                                                  |
| [x] | Add `composer audit`, `bun audit`, `bun run build` to CI | P-4.6/P-4.8 | S      | H-03       | Workflow runs all four steps; fails when an audit or build fails.                                                               |
| [x] | Close Livewire authorization gaps                      | M-02, M-03  | M      | —          | `exportReport()` has a permission; CSV import updates require `edit-users`; department creation validated; negative tests.       |
| [x] | User active/inactive status + login enforcement         | M-05        | M      | —          | `is_active` migration; inactive users cannot log in; UI toggle; tests.                                                          |

### P2 — Quality foundation & core features

| #   | Item                                           | Audit ID            | Effort | Depends on | Done when                                                                                  |
| --- | ---------------------------------------------- | ------------------- | ------ | ---------- | ------------------------------------------------------------------------------------------ |
| [x] | Enable strict mode outside production          | M-04                | S      | —          | `Model::shouldBeStrict()` in `AppServiceProvider` for non-production; test suite stays green. |
| [x] | Wrap multi-table operations in transactions    | L-01                | S      | —          | User save/import use `DB::transaction`; rollback test.                                      |
| [x] | Align policy permissions with the seeder       | L-02                | S      | —          | `UserPolicy` uses `edit-users`; policy used in actions; test.                               |
| [x] | Move business logic into Actions/Services      | R-2.4               | L      | P1 done    | Livewire components stay thin; actions have their own tests.                                |
| [x] | DB-backed application settings                 | §5 Settings App     | M      | —          | App name, logo, timezone, locale, company data from the DB; admin page.                     |
| [x] | Audit log filters by user/model/date           | §5 Audit Log        | S      | —          | Filters work + tests.                                                                       |
| [x] | Breadcrumbs + dashboard widget slot            | §5 Layout/Dashboard | M      | —          | Breadcrumbs on every page; dashboard uses the widget slot.                                  |

### P3 — Supporting modules

| #   | Item                                              | Audit ID         | Effort | Depends on | Done when                                                                                   |
| --- | ------------------------------------------------- | ---------------- | ------ | ---------- | ------------------------------------------------------------------------------------------- |
| [x] | Notification abstraction (mail/Telegram/database) | §5 Notifications | M      | —          | One channel abstraction; bell keeps working; tests.                                         |
| [x] | Excel/PDF export + per-row import error report    | §5 Import/Export | M      | —          | CSV/Excel/PDF export for users, audit logs and dashboard; CSV import reports failing rows.   |
| [x] | File Manager (mime/size validation, disk config)  | §5 File Manager  | M      | —          | Validated uploads; S3/MinIO disk via config.                                                |
| [x] | Expand System Health                              | §5 System Health | S      | —          | Queue, disk, app version and last backup checks.                                            |
| [x] | Job/Queue monitor                                 | §5 Job/Queue     | M      | —          | Failed jobs list + retry from the UI.                                                       |

### P4 — Template & operations

| #   | Item                                                              | Audit ID     | Effort | Depends on       | Done when                                                       |
| --- | ----------------------------------------------------------------- | ------------ | ------ | ---------------- | --------------------------------------------------------------- |
| [x] | `app/Modules/*` structure + `config/modules.php` + `make:module`  | S-3.4, S-3.8 | L      | P2 done          | One sample module moved; generator works; tests.                |
| [x] | Custom stubs                                                      | S-3.5        | M      | P4 module layout | `stub:publish` produces project stubs.                          |
| [x] | Feature toggles via config                                        | S-3.8        | M      | P4 module layout | Sidebar/routes/seeders only load enabled modules.               |
| [x] | Rename/brand script + LICENSE                                     | S-3.2, L-03  | S      | —                | One command renames app/namespace; `LICENSE` exists.            |
| [x] | Deploy/rollback/backup-restore runbook                            | DoD #5       | M      | —                | `docs/INFRASTRUCTURE.md` covers all three procedures.           |
| [x] | Verify Docker build & clean clone                                 | DoD #1, #4   | M      | P1 done          | Image builds & runs; `composer setup` under 5 minutes on a clean clone. |
| [x] | CHANGELOG + semantic versioning + CONTRIBUTING/issue/PR templates | S-3.6/S-3.7  | S      | —                | Files exist; version recorded.                                  |

### P5 — Optional (only with a real need)

| #   | Item                                                   | Audit ID | Effort | Depends on  |
| --- | ------------------------------------------------------ | -------- | ------ | ----------- |
| [ ] | SSO (LDAP/OIDC/Azure AD) via config                    | §5 SSO   | L      | Real need   |
| [ ] | Approval/Workflow                                      | §5       | L      | Real need   |
| [ ] | Document Numbering (`001/INV/XII/2026`, reset per period) | §5    | L      | Real need   |

---

## 5. Verification Commands

Run these before marking an item done:

```bash
composer audit
bun audit
vendor/bin/pint --test --format agent
vendor/bin/phpstan analyse --memory-limit=1G
php artisan test --compact
bun install --frozen-lockfile
bun run build
```

---

## 6. Progress Log

| Date       | Item       | Change                      | Verification                               |
| ---------- | ---------- | ------------------------------ | ---------------------------------------- |
| 2026-12-03 | Initial audit | Filled `AUDIT.md` + plan in §4 | 7 commands run; no code changed |
| 2026-12-03 | P1 done | H-01, H-02, H-03, M-01, CI audit/build, M-02, M-03, M-05 | PHPStan L8 0 errors; Pint passed; 131 tests passed; `bun audit` clean; build passed |
| 2026-12-03 | P2 done | M-04, L-01, L-02, R-2.4, audit log filters, DB Settings App, breadcrumbs + dashboard widget | PHPStan L8 0 errors; Pint passed; 140+ tests passed; `composer ci:check` green |
| 2026-12-03 | P3 done (except Excel/PDF) | Notifications, File Manager, System Health, Queue Monitor, import error report | PHPStan L8 0 errors; Pint passed; 154 tests / 451 assertions |
| 2026-12-03 | P4 done (Docker unverified) | `app/Modules`, `make:module`, feature toggles, stubs, rename script, LICENSE, runbook, CHANGELOG, CONTRIBUTING, issue/PR templates | PHPStan L8 0 errors; Pint passed; 156 tests / 458 assertions |
| 2026-12-03 | P4 Docker & clone verification | Fixed `Dockerfile` (opcache is built into PHP 8.5, `public/storage` symlink) + `.dockerignore`; `composer setup` on a clean clone | `app` & `web` images built via Podman; `php artisan --version` = Laravel 13.45.0; setup took 5.6 s |
| 2026-12-03 | P3 Excel/PDF export | `app/Actions/Exports/ExportData.php` + PDF view; export buttons became CSV/Excel/PDF menus in users, activity logs and dashboard; dependencies `phpoffice/phpspreadsheet` + `barryvdh/laravel-dompdf` | PHPStan L8 0 errors; Pint passed; export tests pass; full suite 163 tests / 465 assertions |
| 2026-12-03 | Docs in English | Rewrote README, TODO and AUDIT in English; aligned architecture/PRD/workflow docs with the current code | Docs-only change; `composer ci:check` green |
