# Project Roadmap & TODO — Laravel Livewire Boilerplate

> **Cara pakai dokumen ini**
>
> - **Manusia:** kerjakan item dari §4 sesuai urutan prioritas; centang `[x]` saat selesai dan catat di §6.
> - **AI agent:** baca §3 dulu untuk konteks, lalu ambil **satu** item `[ ]` dari §4. Item memuat ID temuan (`H-01`), bukti, dan kriteria selesai — jangan menambah scope di luar itu.
> - **Laporan audit lengkap:** [AUDIT.md](AUDIT.md) (snapshot beku + bukti per kriteria). Dokumen ini hanya berisi **progres**, bukan bukti.
> - Aturan proyek: `AGENTS.md` (root & `docs/`). Setelah mengubah kode: `vendor/bin/pint --dirty --format agent` + test terkait.

**Legenda status:** `[ ]` belum · `[~]` sedang dikerjakan · `[x]` selesai · `[-]` dibatalkan/tidak perlu.

---

## 1. Completed Milestones

- [x] Base Laravel 13 + Livewire 4 + Flux UI.
- [x] Fortify authentication, password management, 2FA, passkeys.
- [x] Account settings (Profile, Appearance, Security, Passkeys).
- [x] User Management & RBAC (Spatie Permission).
- [x] Department Management & hierarchy.
- [x] Activity Logs audit trail + search + CSV export.
- [x] Bun package management & asset bundling.
- [x] GitHub Actions CI (Bun & Pest).
- [x] Documentation hub `docs/` (SSOT).
- [x] Security headers middleware.
- [x] Health endpoints (`/up` liveness, `/health` readiness).
- [x] Scheduled backup & pruning (`spatie/laravel-backup`).
- [x] Global rate limiting (300 req/min per user/IP).
- [x] Static analysis (PHPStan level 7) in CI.
- [x] Production Docker images + `docker-compose.yml`.

---

## 2. Backlog (bukan audit)

- [x] Advanced reporting & analytics dashboard.
- [-] Multi-tenant organization workspace (tidak dibutuhkan saat ini).

---

## 3. Ringkasan Audit (2026-12-03)

Detail & bukti: **[AUDIT.md](AUDIT.md)**. Angka di bawah adalah **status pasca-perbaikan**; snapshot awal ada di AUDIT.md.

| Kategori                  | PASS | PARTIAL | FAIL |  Skor |
| ------------------------- | ---: | ------: | ---: | ----: |
| 1. Enterprise Ready       |    3 |       3 |    0 |   50% |
| 2. Robust                 |    5 |       3 |    0 |   63% |
| 3. Scalable as a Template |    7 |       1 |    0 |   88% |
| 4. Production Ready       |    3 |       5 |    0 |   38% |
| **Total**                 |   18 |      12 |    0 |   60% |

**Status perintah (terakhir dijalankan):**

| Perintah                        | Status                                |
| ------------------------------- | ------------------------------------- |
| `composer audit`                | ✅ bersih                             |
| `bun audit`                     | ✅ bersih                             |
| Pint                            | ✅ passed                             |
| PHPStan (level 8)               | ✅ 0 error                            |
| Pest                            | ✅ 156 passed / 458 assertions        |
| `bun install --frozen-lockfile` | ✅ no changes                         |
| `bun run build`                 | ✅ passed                             |
| `composer ci:check`             | ✅ hijau (Pint + Pest + PHPStan L8)   |

**Definition of Done:** 5/5 lolos — modul contoh, CI hijau, runbook, `composer setup` di clone bersih (5,6 detik), dan image Docker `app`/`web` build + `php artisan` jalan via Podman.

---

## 4. Rencana Perbaikan (kerja di sini)

Urutan prioritas mengikuti `BOILERPLATE_AUDIT.md` §Bagian 3. Setiap item punya **kriteria selesai** agar bisa diverifikasi.

### P1 — Keamanan & CI (kerjakan pertama)

| #   | Item                                                        | ID Audit    | Usaha | Dependensi | Selesai bila                                                                                                                  |
| --- | ----------------------------------------------------------- | ----------- | ----- | ---------- | ----------------------------------------------------------------------------------------------------------------------------- |
| [x] | Matikan registrasi publik                                   | H-01        | S     | —          | `Features::registration()` dihapus; route `/register` tidak ada; test registrasi dihapus/disesuaikan.                         |
| [x] | Perbaiki "Log out other sessions"                           | H-02        | S     | —          | `logoutOtherSessions()` memakai `Auth::logoutOtherDevices()` + validasi `current_password`; ada test sukses & password salah. |
| [x] | Upgrade `vite-plus`/`oxlint` (2 high)                       | H-03        | S     | —          | `bun audit` bersih; `bun run build` lolos; `bun.lock` di-commit.                                                              |
| [x] | CI hijau: PHPStan level 8 + 20 error                        | M-01        | M     | H-03       | `phpstan analyse` 0 error di level 8; Pint lolos; `composer ci:check` hijau.                                                  |
| [x] | Tambah `composer audit`, `bun audit`, `bun run build` ke CI | P-4.6/P-4.8 | S     | H-03       | Workflow menjalankan keempat langkah; gagal bila audit/build gagal.                                                           |
| [x] | Tutup celah otorisasi Livewire                              | M-02, M-03  | M     | —          | `exportReport()` punya permission; import CSV update butuh `edit-users`; pembuatan department divalidasi; ada test negatif.   |
| [x] | Status aktif/nonaktif user + enforcement login              | M-05        | M     | —          | Migrasi `is_active`; user nonaktif tidak bisa login; toggle di UI; test.                                                      |

### P2 — Fondasi kualitas & fitur inti

| #   | Item                                         | ID Audit            | Usaha | Dependensi | Selesai bila                                                                                    |
| --- | -------------------------------------------- | ------------------- | ----- | ---------- | ----------------------------------------------------------------------------------------------- |
| [x] | Aktifkan strict mode non-production          | M-04                | S     | —          | `Model::shouldBeStrict()` di `AppServiceProvider` untuk non-production; test suite tetap hijau. |
| [x] | Bungkus operasi multi-tabel dengan transaksi | L-01                | S     | —          | Save/import user memakai `DB::transaction`; test rollback.                                      |
| [x] | Samakan permission policy vs seeder          | L-02                | S     | —          | `UserPolicy` memakai `edit-users`; policy dipakai di action; test.                              |
| [x] | Pindahkan logika bisnis ke Action/Service    | R-2.4               | L     | P1 selesai | Komponen Livewire tipis; action punya test sendiri.                                             |
| [x] | Settings App berbasis DB                     | §5 Settings App     | M     | —          | Nama app, logo, timezone, locale, data perusahaan dari DB; ada halaman admin.                   |
| [x] | Filter audit log per user/model/tanggal      | §5 Audit Log        | S     | —          | Filter berfungsi + test.                                                                        |
| [x] | Breadcrumb + slot widget dashboard           | §5 Layout/Dashboard | M     | —          | Breadcrumb di semua halaman; dashboard memakai slot widget.                                     |

### P3 — Modul pendukung

| #   | Item                                              | ID Audit         | Usaha | Dependensi | Selesai bila                                      |
| --- | ------------------------------------------------- | ---------------- | ----- | ---------- | ------------------------------------------------- |
| [x] | Abstraksi notifikasi mail/Telegram/database       | §5 Notifikasi    | M     | —          | Satu channel abstraction; bell tetap jalan; test. |
| [~] | Export/import Excel/PDF + laporan error per baris | §5 Import/Export | M     | —          | CSV import melaporkan baris gagal; Excel/PDF butuh persetujuan dependency. |
| [x] | File Manager (validasi mime/size, disk config)    | §5 File Manager  | M     | —          | Upload tervalidasi; disk S3/MinIO via config.     |
| [x] | Perluas System Health                             | §5 System Health | S     | —          | Cek queue, disk, versi app, last backup.          |
| [x] | Job/Queue monitor                                 | §5 Job/Queue     | M     | —          | Daftar failed jobs + retry dari UI.               |

### P4 — Template & operasional

| #   | Item                                                             | ID Audit     | Usaha | Dependensi        | Selesai bila                                                    |
| --- | ---------------------------------------------------------------- | ------------ | ----- | ----------------- | --------------------------------------------------------------- |
| [x] | Struktur `app/Modules/*` + `config/modules.php` + `make:module`  | S-3.4, S-3.8 | L     | P2 selesai        | Satu modul contoh pindah; generator jalan; test.                |
| [x] | Stubs custom                                                     | S-3.5        | M     | P4 struktur modul | `stub:publish` menghasilkan stub proyek.                        |
| [x] | Feature toggle via config                                        | S-3.8        | M     | P4 struktur modul | Sidebar/route/seeder hanya memuat modul aktif.                  |
| [x] | Script rename/brand + LICENSE                                    | S-3.2, L-03  | S     | —                 | Satu perintah mengganti nama/namespace; `LICENSE` ada.          |
| [x] | Runbook deploy/rollback/backup-restore                           | DoD #5       | M     | —                 | `docs/INFRASTRUCTURE.md` memuat ketiga prosedur.                |
| [x] | Verifikasi Docker build & clone bersih                           | DoD #1, #4   | M     | P1 selesai        | Image build & jalan; `composer setup` <5 menit di clone bersih. |
| [x] | CHANGELOG + semantic versioning + CONTRIBUTING/issue/PR template | S-3.6/S-3.7  | S     | —                 | File ada; versi tercatat.                                       |

### P5 — Opsional (hanya jika ada kebutuhan nyata)

| #   | Item                                                   | ID Audit | Usaha | Dependensi      |
| --- | ------------------------------------------------------ | -------- | ----- | --------------- |
| [ ] | SSO (LDAP/OIDC/Azure AD) via config                    | §5 SSO   | L     | Kebutuhan nyata |
| [ ] | Approval/Workflow                                      | §5       | L     | Kebutuhan nyata |
| [ ] | Document Numbering (`001/INV/XII/2026`, reset periode) | §5       | L     | Kebutuhan nyata |

---

## 5. Perintah Verifikasi

Jalankan sebelum menandai item selesai:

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

## 6. Log Progres

| Tanggal    | Item       | Perubahan                      | Verifikasi                               |
| ---------- | ---------- | ------------------------------ | ---------------------------------------- |
| 2026-12-03 | Audit awal | Isi `AUDIT.md` + rencana di §4 | 7 perintah dijalankan; kode tidak diubah |
| 2026-12-03 | P1 selesai | H-01, H-02, H-03, M-01, CI audit/build, M-02, M-03, M-05 | PHPStan L8 0 error; Pint passed; 131 test passed; `bun audit` bersih; build lolos |
| 2026-12-03 | P2 selesai | M-04, L-01, L-02, R-2.4, filter audit log, Settings App DB, breadcrumb + widget dashboard | PHPStan L8 0 error; Pint passed; 140+ test passed; `composer ci:check` hijau |
| 2026-12-03 | P3 selesai (kecuali Excel/PDF) | Notifikasi, File Manager, System Health, Queue Monitor, laporan error import | PHPStan L8 0 error; Pint passed; 154 test passed / 451 assertion |
| 2026-12-03 | P4 selesai (Docker belum diverifikasi) | Modul `app/Modules`, `make:module`, feature toggle, stubs, rename script, LICENSE, runbook, CHANGELOG, CONTRIBUTING, template issue/PR | PHPStan L8 0 error; Pint passed; 156 test passed / 458 assertion |
| 2026-12-03 | P4 verifikasi Docker & clone | Perbaiki `Dockerfile` (opcache sudah built-in di PHP 8.5, `public/storage` symlink) + `.dockerignore`; `composer setup` di clone bersih | Image `app` & `web` build via Podman; `php artisan --version` = Laravel 13.45.0; setup 5,6 detik |
