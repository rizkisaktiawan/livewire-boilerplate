# Infrastructure & Deployment — Laravel Livewire Boilerplate

## 1. System Requirements
- **PHP**: `>= 8.3` with required extensions (OpenSSL, PDO, Mbstring, Tokenizer, XML, Ctype, JSON, BCMath).
- **Bun**: `>= 1.0` (high-performance JavaScript runtime and package manager).
- **Database**: MySQL 8.x / MariaDB or SQLite for local development.

---

## 2. Environment Setup
1. Copy environment template:
   ```bash
   cp .env.example .env
   ```
2. Configure database credentials and application URL in `.env`.
3. Generate application key:
   ```bash
   php artisan key:generate
   ```

---

## 3. Installation & Setup Command
Run the automated setup script defined in `composer.json`:
```bash
composer setup
```
This command installs dependencies, copies environment files, generates keys, runs migrations, installs bun packages, and builds frontend assets.

---

## 4. Health Check Endpoint

The application provides a health check endpoint for monitoring and orchestration:

- **Endpoint**: `GET /health`
- **Route Name**: `health`
- **Response**: JSON with status, timestamp, and service checks (database, redis, mail)

Example response:
```json
{
    "status": "healthy",
    "timestamp": "2024-01-15T10:00:00+00:00",
    "checks": {
        "database": true,
        "redis": true,
        "mail": true
    }
}
```

This endpoint is unauthenticated and suitable for load balancer health checks.

---

## 5. Security Headers

The application applies security headers globally via middleware:

| Header | Value (Production) |
|--------|-------------------|
| X-Frame-Options | DENY |
| X-XSS-Protection | 1; mode=block |
| X-Content-Type-Options | nosniff |
| Referrer-Policy | strict-origin-when-cross-origin |
| Content-Security-Policy | Strict CSP without unsafe-inline/unsafe-eval |
| Permissions-Policy | Geolocation, camera, microphone, etc. disabled |

**Note**: In development mode (local), CSP is relaxed to support Vite dev server with unsafe-inline/unsafe-eval.

---

## 6. Deployment Considerations

### Production Environment Variables
Set the following in production:
```env
APP_ENV=production
APP_DEBUG=false
```

### Health Checks for Container Orchestration
Use `/health` endpoint for Docker/Kubernetes health probes.

### Asset Builds
- Development: `bun run dev` (Vite hot reload)
- Production: `bun run build` (production-ready assets)
