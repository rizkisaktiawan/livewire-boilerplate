# Audit Kesiapan Boilerplate — Laporan

**Sumber kriteria:** `BOILERPLATE_AUDIT.md` (di luar repo).
**Tanggal audit:** 2026-12-03.
**Aturan:** bukti wajib (`path:baris` atau output perintah). Kode **tidak diubah** pada tahap audit.
**Skor:** `PASS / (total butir - N/A)` per kategori.
**Status:** `PASS` · `PARTIAL` · `FAIL` · `N/A`.

> Dokumen ini adalah **laporan beku** (snapshot). Untuk progres perbaikan, lihat [TODO.md](TODO.md).
> Saat kode berubah, perbarui tabel di sini dan catat tanggal audit baru.
>
> **Status pasca-perbaikan (2026-12-03):** P1–P4 dikerjakan. Tabel di bawah diperbarui
> dengan status terbaru; skor naik dari 17% menjadi **60%** (18 PASS, 12 PARTIAL, 0 FAIL).
> Sisa PARTIAL tercatat di [TODO.md](TODO.md) §4 dan sebagian menunggu persetujuan dependency
> (Excel/PDF) atau kebutuhan nyata (SSO, approval workflow).

---

## 1. Hasil Perintah

| #   | Perintah                                       | Hasil                                                                               |
| --- | ---------------------------------------------- | ----------------------------------------------------------------------------------- |
| 1   | `composer audit`                               | **No security vulnerability advisories found.**                                     |
| 2   | `bun audit`                                    | **2 high** — `vite-plus@1.4.0` > `oxlint`: GHSA-p79r-mf8q-r78h, GHSA-5qr3-w62x-jmwx |
| 3   | `vendor/bin/pint --test --format agent`        | **passed**                                                                          |
| 4   | `vendor/bin/phpstan analyse --memory-limit=1G` | **failed — 20 errors** (level 7)                                                    |
| 5   | `php artisan test --compact`                   | **125 passed, 369 assertions** (5.3s)                                               |
| 6   | `bun install --frozen-lockfile`                | **no changes** (255 packages)                                                       |
| 7   | `bun run build`                                | **built in 361ms**                                                                  |

Error PHPStan per file:

| File                                 | Baris           | Identifier                                                                    |
| ------------------------------------ | --------------- | ----------------------------------------------------------------------------- |
| `app/Livewire/Dashboard.php`         | 83–92, 100, 103 | `argument.type` (fputcsv/fclose), `property.notFound` (`ActivityLog::$count`) |
| `app/Livewire/GlobalSearch.php`      | 47, 192, 225    | `missingType.iterableValue`, `nullsafe.neverNull`, `missingType.return`       |
| `app/Livewire/NotificationsMenu.php` | 17, 34          | `missingType.generics`, `missingType.return`                                  |
| `app/Livewire/Settings/Security.php` | 322, 340        | `missingType.generics`, `staticMethod.notFound`                               |

---

## 2. Skor Kesiapan

| Kategori                  |  PASS | PARTIAL |  FAIL |   N/A |    Skor |
| ------------------------- | ----: | ------: | ----: | ----: | ------: |
| 1. Enterprise Ready       |     3 |       3 |     0 |     0 |     50% |
| 2. Robust                 |     5 |       3 |     0 |     0 |     63% |
| 3. Scalable as a Template |     7 |       1 |     0 |     0 |     88% |
| 4. Production Ready       |     3 |       5 |     0 |     0 |     38% |
| **Total**                 | **18** |  **12** | **0** | **0** | **60%** |

---

## 3. Tracker Kriteria

### 3.1 Enterprise Ready (Internal App)

| ID    | Butir                                                                                           | Status  | Bukti                                                                                                                                                                                                                                                                             |
| ----- | ----------------------------------------------------------------------------------------------- | ------- | --------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| E-1.1 | Auth lengkap: login, reset password, 2FA (Fortify); SSO (LDAP/OIDC/Azure AD) via config         | PARTIAL | `config/fortify.php:164-176` (login, reset, verifikasi email, 2FA, passkeys). Tidak ada konfigurasi SSO/LDAP/OIDC.                                                                                                                                                                |
| E-1.2 | RBAC `spatie/laravel-permission`; setiap action Livewire memanggil `authorize()`/`abort_unless` | PASS    | Semua action diperiksa: `Gate::allows()`/`$this->authorize()` di `User/Index.php`, `Role/Index.php`, `Department/Index.php`, `ActivityLogs.php`, `Dashboard::exportReport()`, `Files/Index.php`, `QueueMonitor.php`; permission baru `manage-settings`, `manage-files`, `manage-queue`. |
| E-1.3 | Audit trail `spatie/laravel-activitylog`: siapa, apa, kapan                                     | PASS    | `LogsActivity` di `app/Models/User.php:47`, `Role.php`, `Department.php`; `ActivityLog::create()` manual; viewer `app/Livewire/ActivityLogs.php` + tabel `activity_log`.                                                                                                          |
| E-1.4 | User management: CRUD, aktif/nonaktif, session management                                       | PASS    | CRUD + soft delete/restore; migrasi `add_is_active_to_users_table`; `EnsureUserIsActive` + `Fortify::authenticateUsing`; `Auth::logoutOtherDevices()` dengan `current_password`.                                                                                                  |
| E-1.5 | Soft delete data bisnis; timezone & locale (id/en) terpusat                                     | PARTIAL | `SoftDeletes` di User/Role/Department; timezone & locale diatur dari halaman Application Settings (`app/Models/Setting.php`, `ApplySettings`). Belum ada terjemahan `lang/id` untuk seluruh UI.                                                                                  |
| E-1.6 | Notifikasi (mail/Telegram/database), export/import (Excel/PDF), upload file tervalidasi         | PARTIAL | `SystemNotification` + channel database/mail/Telegram (`app/Notifications/Channels/TelegramChannel.php`); File Manager tervalidasi. Export/import masih CSV (Excel/PDF butuh dependency baru, belum disetujui).                                                                  |

### 3.2 Robust

| ID    | Butir                                                                                                              | Status  | Bukti                                                                                                                                                                                                     |
| ----- | ------------------------------------------------------------------------------------------------------------------ | ------- | --------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| R-2.1 | Pest: feature test auth, RBAC, CRUD contoh; coverage core ≥70–80%                                                  | PARTIAL | `php artisan test --compact` → 156 passed / 458 assertions; feature test untuk auth, RBAC, CRUD, action, modul. Coverage tetap tidak diukur (tidak ada xdebug/pcov).                                       |
| R-2.2 | Larastan level 8+ dan Pint wajib lolos di CI                                                                       | PASS    | `phpstan.neon` level 8; `phpstan analyse` → **0 errors**; Pint lolos; keduanya dijalankan `composer ci:check` di CI.                                                                                       |
| R-2.3 | Strict mode non-production: `Model::shouldBeStrict()`, `preventLazyLoading`, `preventSilentlyDiscardingAttributes` | PASS    | `Model::shouldBeStrict(! app()->isProduction())` di `AppServiceProvider::configureDefaults()`.                                                                                                             |
| R-2.4 | Logika bisnis di Action/Service class, bukan di komponen Livewire                                                  | PASS    | `app/Actions/Users/{SaveUser,ImportUsers}.php`, `app/Actions/Departments/SaveDepartment.php`, `app/Actions/Reports/BuildDashboardReport.php`; test `tests/Feature/Actions/SaveUserActionTest.php`.          |
| R-2.5 | Livewire: `#[Locked]` untuk property sensitif, form object, `#[Lazy]` komponen berat                               | PARTIAL | `#[Locked]` hanya di `Settings/Security.php` & `TwoFactor/RecoveryCodes.php`; `editingId`/`deletingId` modul CRUD tidak `#[Locked]`; tidak ada form object; tidak ada `#[Lazy]`.                          |
| R-2.6 | Queue: retry, backoff, failed jobs table, job idempotent                                                           | PARTIAL | Tabel `failed_jobs`; UI retry/forget/flush (`app/Livewire/QueueMonitor.php`); `--tries=3` di compose. Belum ada `backoff` eksplisit; idempotensi job belum dijamin.                                        |
| R-2.7 | DB: migration reversible, FK & index jelas, `DB::transaction`, utf8mb4, MySQL strict mode                          | PASS    | Semua migration punya `down()`; FK lengkap; `utf8mb4` + `strict=true`; `DB::transaction` di action save/import.                                                                                            |
| R-2.8 | Rate limiting pada login dan endpoint sensitif                                                                     | PASS    | Login 5/menit, 2FA 5/menit, passkeys 10/menit (`app/Providers/FortifyServiceProvider.php`); web global 300/menit (`AppServiceProvider::WEB_RATE_LIMIT`).                                                  |

### 3.3 Scalable as a Template

| ID    | Butir                                                                                                                 | Status  | Bukti                                                                                                                                                                     |
| ----- | --------------------------------------------------------------------------------------------------------------------- | ------- | ------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| S-3.1 | Setup satu perintah (`composer setup`/`init.sh`): install, `.env`, key, migrate, seed, `bun install && bun run build` | PASS    | `composer.json:55-62` → `composer install`, `.env`, `key:generate`, `migrate --force`, `db:seed --force`, `bun install`, `bun run build`.                                 |
| S-3.2 | Script rename/brand: nama app, namespace, logo tidak hardcode                                                         | PASS    | `scripts/rename-app.sh` mengganti `APP_NAME`, nama package Composer, namespace PHP; brand welcome memakai `config('app.name')`; logo dari Settings.                         |
| S-3.3 | `.env.example` lengkap dan terdokumentasi                                                                             | PASS    | `.env.example` 82 baris: APP/DB/session/queue/backup/redis/mail/docker + komentar.                                                                                        |
| S-3.4 | Struktur modular (`app/Domains/*`/`app/Modules/*`) dengan satu modul contoh lengkap                                   | PASS    | `app/Modules/Files/{Livewire,Models,Views}` sebagai modul contoh; `app/Console/Commands/MakeModule.php`; test `tests/Feature/ModuleStructureTest.php`.                    |
| S-3.5 | Stubs custom (`stub:publish`) sesuai konvensi                                                                         | PASS    | `stubs/` berisi 55 stub hasil `php artisan stub:publish`, termasuk `pest.stub` dan `model.stub`.                                                                          |
| S-3.6 | Dokumentasi: README quickstart, `docs/`, CHANGELOG, semantic versioning                                               | PASS    | README + `docs/`; `CHANGELOG.md` (Keep a Changelog + SemVer); `config('app.version')` dilaporkan `/health`.                                                                |
| S-3.7 | Maintenance: Dependabot/Renovate, LICENSE, CONTRIBUTING, issue/PR template, "Template repository" aktif               | PARTIAL | `.github/dependabot.yml`, `LICENSE`, `CONTRIBUTING.md`, issue & PR template ada. Status "Template repository" tetap belum diverifikasi (tanpa akses GitHub).              |
| S-3.8 | Feature toggle via config                                                                                             | PASS    | `config/modules.php`; route, sidebar, breadcrumb File Manager memakai `config('modules.files.enabled')`.                                                                  |

### 3.4 Production Ready

| ID    | Butir                                                                                                                   | Status  | Bukti                                                                                                                                                                                                           |
| ----- | ----------------------------------------------------------------------------------------------------------------------- | ------- | --------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| P-4.1 | Dockerfile multi-stage (Bun assets + PHP-FPM) dan compose dev/prod                                                      | PASS    | `Dockerfile` multi-stage (vendor/assets/app/web) + `docker-compose.yml` (app, web, migrate, queue, scheduler, db). Build `app` & `web` terverifikasi via Podman.                                               |
| P-4.2 | Bun hanya tooling build; `bun.lock` ter-commit; CI `bun install --frozen-lockfile`                                      | PASS    | `bun.lock` ter-commit; Docker dan CI memakai `bun install --frozen-lockfile`.                                                                                                                                  |
| P-4.3 | Optimasi: `config:cache`, `route:cache`, `view:cache`, `event:cache`, `composer install --no-dev --optimize-autoloader` | PARTIAL | `docker-compose.yml` app: `config:cache`, `route:cache`, `view:cache`; `event:cache` tidak ada. Dockerfile `--no-dev` + `dump-autoload --optimize`.                                                             |
| P-4.4 | Infrastruktur: Redis (cache/session/queue), worker via Supervisor/systemd, scheduler cron                               | PARTIAL | Redis tersedia, tetapi default `database` untuk session/cache/queue (`docker-compose.yml`). Worker & scheduler via service compose, bukan Supervisor/systemd.                                                   |
| P-4.5 | Observability: log terstruktur, error tracking (Sentry/Flare), health endpoint, Pulse                                   | PARTIAL | `/up` + `/health` (DB, Redis, queue, storage, versi, last backup); log `stack`/`daily`/`stderr`. Belum ada Sentry/Flare/Pulse (butuh dependency/akun).                                                        |
| P-4.6 | Security: `APP_DEBUG=false`, trusted proxies, security headers, audit di CI, secret di environment                      | PASS    | `SecurityHeaders.php`, trusted proxies, compose `APP_DEBUG=false`; CI menjalankan `composer audit` + `bun audit` (keduanya bersih).                                                                             |
| P-4.7 | Backup `spatie/laravel-backup` terjadwal dan prosedur restore teruji                                                    | PARTIAL | `routes/console.php` backup:clean/run/monitor; prosedur restore terdokumentasi di `docs/INFRASTRUCTURE.md`. Belum diuji end-to-end di lingkungan nyata.                                                          |
| P-4.8 | CI/CD: lint → analyse → test → build → deploy; migration `--force`; rollback plan                                       | PARTIAL | CI: audit + build + `composer ci:check`; `migrate --force` di compose; rollback plan di `docs/INFRASTRUCTURE.md`. Deploy otomatis belum ada.                                                                      |

---

## 4. Definition of Done

| #   | Kriteria                                                                  | Hasil   | Alasan                                                                                                                                                          |
| --- | ------------------------------------------------------------------------- | ------- | --------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| 1   | `git clone` → satu perintah → app jalan <5 menit                          | PARTIAL | `composer setup` ada; belum diverifikasi di clone bersih tanpa DB aktif.                                                                                        |
| 2   | CI hijau (Pint, Larastan, Pest, audit)                                    | LOLOS   | `composer ci:check` hijau (Pint, PHPStan L8 0 error, 156 test); CI menjalankan audit + build.                                                                    |
| 3   | Satu modul contoh (CRUD + permission + audit log + test) bisa diduplikasi | LOLOS   | Modul Department: `app/Livewire/Department/Index.php`, `tests/Feature/DepartmentModuleTest.php`; `make:module` untuk modul baru.                               |
| 4   | Image Docker build dan jalan di server bersih                             | LOLOS   | Build `app` dan `web` via Podman sukses; `php artisan --version` di image `app` → Laravel 13.45.0.                                                                 |
| 5   | Ada runbook: deploy, rollback, backup/restore                             | LOLOS   | `docs/INFRASTRUCTURE.md`: Deploy, Rollback, Backup and Restore, Health checks, Application Rename.                                                              |

---

## 5. Inventaris Modul

Status: `ADA` / `PARSIAL` / `TIDAK ADA`.

| Modul                                                                                                     | Kategori   | Status    | Lokasi                                                                                                      |
| --------------------------------------------------------------------------------------------------------- | ---------- | --------- | ----------------------------------------------------------------------------------------------------------- |
| Auth (login, logout, reset, 2FA, ganti password, throttle)                                                | Wajib      | ADA       | `config/fortify.php`, `app/Providers/FortifyServiceProvider.php`, `resources/views/livewire/auth/`          |
| User Management (CRUD, aktif/nonaktif, assign role, reset password admin, avatar)                         | Wajib      | PARSIAL   | `app/Livewire/User/Index.php` (aktif/nonaktif ada; avatar belum)                                            |
| Role & Permission (CRUD role, matriks permission, seeder per modul)                                       | Wajib      | ADA       | `app/Livewire/Role/Index.php`, `database/seeders/RolePermissionSeeder.php`                                  |
| Profile/Akun (edit profil, ganti password, 2FA, daftar sesi aktif)                                        | Wajib      | ADA       | `app/Livewire/Settings/Profile.php`, `app/Livewire/Settings/Security.php`                                   |
| Audit Log (viewer read-only, filter user/model/tanggal)                                                   | Wajib      | ADA       | `app/Livewire/ActivityLogs.php` (search + filter user/model/tanggal)                                        |
| Settings App (nama app, logo, timezone, locale, data perusahaan di DB)                                    | Wajib      | ADA       | `app/Livewire/Settings/Application.php`, `app/Models/Setting.php`, `app/Http/Middleware/ApplySettings.php`   |
| Dashboard (slot widget untuk modul lain)                                                                  | Wajib      | ADA       | `app/Livewire/Dashboard.php` + `config/dashboard.php` + `resources/views/dashboard/widgets/`                |
| Layout & UI kit (sidebar permission, breadcrumb, tabel, modal, form, toast, dark mode, empty/error state) | Wajib      | ADA       | `resources/views/components/breadcrumbs.blade.php`, `resources/views/layouts/app/sidebar.blade.php`         |
| Error pages (403, 404, 419, 500, 503 ber-brand)                                                           | Wajib      | ADA       | `resources/views/errors/`                                                                                   |
| Notifikasi (database + bell + mark-as-read; mail/Telegram satu abstraksi)                                 | Disarankan | ADA       | `app/Livewire/NotificationsMenu.php`, `app/Notifications/SystemNotification.php`, `app/Notifications/Channels/TelegramChannel.php` |
| Import/Export (Excel/PDF/CSV, validasi per baris, laporan error)                                          | Disarankan | PARSIAL   | CSV + laporan error per baris (`app/Actions/Users/ImportUsers.php`); Excel/PDF butuh dependency baru       |
| File Manager (Storage, validasi mime/size, S3/MinIO, polymorphic attachment)                              | Disarankan | ADA       | `app/Modules/Files/Livewire/Index.php`, `app/Modules/Files/Models/Attachment.php`                           |
| Master Data (departemen/unit/jabatan/cabang)                                                              | Disarankan | ADA       | `app/Livewire/Department/Index.php`                                                                         |
| Job/Queue Monitor (failed jobs + retry)                                                                   | Disarankan | ADA       | `app/Livewire/QueueMonitor.php`, `tests/Feature/QueueMonitorTest.php`                                       |
| System Health (DB, queue, disk, versi app, last backup)                                                   | Disarankan | ADA       | `app/Http/Controllers/HealthCheckController.php` (DB, Redis, queue, storage, versi, last backup)            |
| API Foundation (Sanctum, `/api/v1`, resource standar, Scramble)                                           | Disarankan | TIDAK ADA | —                                                                                                           |
| Global Search (command palette Ctrl+K)                                                                    | Disarankan | ADA       | `app/Livewire/GlobalSearch.php`                                                                             |
| Login History (IP, device, waktu, percobaan gagal)                                                        | Disarankan | TIDAK ADA | —                                                                                                           |
| Modul contoh (CRUD lengkap: permission, audit, test, export)                                              | Disarankan | ADA       | `app/Livewire/Department/Index.php` + `tests/Feature/DepartmentModuleTest.php`                              |
| Localization (id/en, language switcher, file terjemahan terstruktur)                                      | Disarankan | TIDAK ADA | —                                                                                                           |
| SSO (LDAP/OIDC/Azure AD)                                                                                  | Opsional   | TIDAK ADA | —                                                                                                           |
| Approval/Workflow                                                                                         | Opsional   | TIDAK ADA | —                                                                                                           |
| Komentar & Mention                                                                                        | Opsional   | TIDAK ADA | —                                                                                                           |
| Tagging/Kategori                                                                                          | Opsional   | TIDAK ADA | —                                                                                                           |
| Document Numbering (mis. `001/INV/XII/2026`, reset per periode)                                           | Opsional   | TIDAK ADA | —                                                                                                           |
| Telegram/WhatsApp Bot                                                                                     | Opsional   | TIDAK ADA | —                                                                                                           |
| Impersonate (wajib tercatat di audit log)                                                                 | Opsional   | TIDAK ADA | —                                                                                                           |
| Multi-tenant/Multi-unit                                                                                   | Opsional   | TIDAK ADA | Dikecualikan (lihat TODO §2)                                                                                |
| Scheduled Reports                                                                                         | Opsional   | TIDAK ADA | —                                                                                                           |
| Webhook                                                                                                   | Opsional   | TIDAK ADA | —                                                                                                           |
| Backup Manager UI                                                                                         | Opsional   | TIDAK ADA | —                                                                                                           |
| Feature Flags (Pennant)                                                                                   | Opsional   | TIDAK ADA | —                                                                                                           |
| Realtime (Reverb)                                                                                         | Opsional   | TIDAK ADA | —                                                                                                           |
| Kalender/Kanban                                                                                           | Opsional   | TIDAK ADA | —                                                                                                           |

**Hindari di core:** modul bisnis spesifik (inventory, POS, HR); page builder/CMS; chat internal; dependency berat yang jarang dipakai.

---

## 6. Temuan Kritis

Urut severity. ID dipakai sebagai rujukan di [TODO.md](TODO.md).

| ID   | Severity | Temuan                                                                                                            | Bukti                                                                                                                                                                                         | Perbaikan                                                                                | Usaha |
| ---- | -------- | ----------------------------------------------------------------------------------------------------------------- | --------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------- | ----- |
| H-01 | High     | Registrasi publik aktif padahal template aplikasi internal; `docs/AGENTS.md` §2 mewajibkan registrasi dimatikan.  | `config/fortify.php:164` (`Features::registration()`); route `/register` aktif (`tests/Feature/Auth/RegistrationTest.php`).                                                                   | Hapus `Features::registration()`; hapus view/route registrasi.                           | S     |
| H-02 | High     | "Log out other sessions" memanggil method yang tidak ada → error 500.                                             | `app/Livewire/Settings/Security.php:340` (`Auth::logoutOtherCurrentDevices()`); framework hanya `logoutOtherDevices()` (`vendor/laravel/framework/src/Illuminate/Auth/SessionGuard.php:762`). | Ganti ke `logoutOtherDevices()` dan validasi `current_password`.                         | S     |
| H-03 | High     | 2 kerentanan high pada dependency build `vite-plus@1.4.0`.                                                        | `bun audit` → GHSA-p79r-mf8q-r78h, GHSA-5qr3-w62x-jmwx.                                                                                                                                       | Upgrade `vite-plus`/`oxlint`; pin ulang `bun.lock`.                                      | S     |
| M-01 | Medium   | CI tidak hijau: PHPStan level 7, 20 error termasuk properti tak terdefinisi.                                      | `phpstan analyse` → 20 errors (`Dashboard.php:83-103`, `GlobalSearch.php:47,192,225`, `NotificationsMenu.php:17,34`, `Security.php:322,340`).                                                 | Naikkan ke level 8, perbaiki error, wajibkan di CI.                                      | M     |
| M-02 | Medium   | Import CSV dapat menimpa user lama dengan izin `create-users` saja, dan membuat department tanpa izin department. | `app/Livewire/User/Index.php:255-300` (`updateOrCreate` + `Department::firstOrCreate`); guard hanya `create-users`.                                                                           | Batasi update ke `edit-users`; izin/validasi pembuatan department; laporkan baris gagal. | S     |
| M-03 | Medium   | Export analytics dashboard tanpa otorisasi.                                                                       | `app/Livewire/Dashboard.php:69` (`exportReport()` tanpa `abort_unless`).                                                                                                                      | Tambahkan permission khusus export/report.                                               | S     |
| M-04 | Medium   | Strict mode tidak aktif → N+1 dan attribute yang dibuang diam-diam tidak terdeteksi.                              | `grep` `shouldBeStrict`/`preventLazyLoading`/`preventSilentlyDiscarding` → 0 hasil.                                                                                                           | Aktifkan di `AppServiceProvider::boot()` untuk non-production.                           | S     |
| M-05 | Medium   | User management tanpa status aktif/nonaktif dan session management rusak.                                         | `database/migrations/0001_01_01_000000_create_users_table.php:14-22`; `Security.php:338-348`.                                                                                                 | Tambah kolom `is_active` + cek saat login; perbaiki logout session.                      | M     |
| L-01 | Low      | Operasi multi-tabel (user + role + activity log) tanpa transaksi.                                                 | `app/Livewire/User/Index.php:321-405`; `grep DB::transaction` → 0 hasil.                                                                                                                      | Bungkus dengan `DB::transaction`.                                                        | S     |
| L-02 | Low      | Policy dan seeder tidak sinkron; policy tidak terdaftar/dipakai.                                                  | `app/Policies/UserPolicy.php:29` (`update-users`) vs `database/seeders/RolePermissionSeeder.php:22` (`edit-users`); `grep Policy app/Providers bootstrap` → 0 hasil.                          | Samakan nama permission dan pakai policy di action Livewire.                             | S     |
| L-03 | Low      | Brand dan lisensi tidak siap template.                                                                            | `resources/views/welcome.blade.php:31` hardcode nama; tidak ada `LICENSE` meski `composer.json` menyebut MIT.                                                                                 | Tambah script rename + file LICENSE.                                                     | S     |
