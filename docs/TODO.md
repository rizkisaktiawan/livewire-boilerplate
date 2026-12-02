# Project Roadmap & TODO — Laravel Livewire Boilerplate

## 1. Completed Milestones
- [x] Base Laravel 13 + Livewire 4 + Flux UI setup.
- [x] Fortify authentication, password management, and 2FA integration.
- [x] Account settings modules (Profile, Appearance, Security, Passkeys).
- [x] User Management & Role-Based Access Control (RBAC) powered by Spatie Permission.
- [x] Department Management & Organizational Hierarchy.
- [x] Spatie Activity Logs audit trails with search and CSV export.
- [x] High-performance Bun package management and asset bundling.
- [x] Automated CI/CD pipeline configuration (GitHub Actions with Bun & Pest).
- [x] Comprehensive documentation hub created in `docs/` (SSOT).
- [x] Security headers middleware (X-Frame-Options, CSP, Permissions-Policy, etc.).
- [x] Health check endpoint for monitoring and orchestration (liveness `/up` + readiness `/health`).
- [x] Database backups and pruning scheduled via `spatie/laravel-backup` (failure-only notifications).
- [x] Global rate limiting for page views and Livewire updates (300 req/min per user or IP).
- [x] Static analysis (PHPStan level 7) enforced in CI alongside Pint and Pest.
- [x] Production container images and `docker-compose.yml` (php-fpm, nginx, queue worker, scheduler, MySQL).

---

## 2. Upcoming Features & Backlog
- [x] Advanced reporting & analytics dashboards.
- [-] Multi-tenant organization workspace support (Skipped - not currently needed).
