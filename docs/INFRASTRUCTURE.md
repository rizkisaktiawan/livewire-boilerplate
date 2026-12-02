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

## 4. Health Check Endpoints

Two separate probes are exposed so orchestrators can distinguish "the process is
alive" from "the application can serve traffic":

| Endpoint | Kind | Checks | Use for |
|----------|------|--------|---------|
| `GET /up` | Liveness | Nothing — the framework responds immediately, no database, cache or mail access | Kubernetes `livenessProbe`, Docker `HEALTHCHECK` fallback |
| `GET /health` (route name `health`) | Readiness | Database connection, Redis (only when the cache store is `redis`) | `readinessProbe`, load balancer target health |

`/health` returns `200` when every check passes and `503` when any of them fails.
Mail is intentionally **not** probed: opening an SMTP connection on every probe is
slow and flaky, and a broken mailer must not take the application out of rotation.

Example response:
```json
{
    "status": "healthy",
    "timestamp": "2024-01-15T10:00:00+00:00",
    "checks": {
        "database": true,
        "redis": true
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
| X-Content-Type-Options | nosniff |
| Cross-Origin-Opener-Policy | same-origin |
| X-Permitted-Cross-Domain-Policies | none |
| Referrer-Policy | strict-origin-when-cross-origin |
| Strict-Transport-Security | max-age=31536000; includeSubDomains (only sent over TLS) |
| Content-Security-Policy | Nonce-based (`script-src`/`style-src`); `'unsafe-eval'` and `style-src-attr 'unsafe-inline'` are still required by Alpine and inline style attributes |
| Permissions-Policy | Geolocation, camera, microphone, etc. disabled |

The deprecated `X-XSS-Protection` header is deliberately not sent: modern browsers
ignore it and it can introduce vulnerabilities in older ones.

**Note**: In development mode (local), CSP is relaxed to support Vite dev server with unsafe-inline/unsafe-eval.

### Rate Limiting

Every request in the `web` middleware group — page views **and** Livewire update
calls — is throttled by the `web` limiter in `AppServiceProvider` (300 requests per
minute, keyed by authenticated user ID or IP address). Responses carry
`X-RateLimit-Limit` / `X-RateLimit-Remaining` headers and return `429` with a
`Retry-After` header once the bucket is empty. Authentication endpoints keep their
own, stricter limiters.

---

## 6. Deployment Considerations

### Production Environment Variables
Set the following in production:
```env
APP_ENV=production
APP_DEBUG=false
```

### Health Checks for Container Orchestration
Use `/up` for liveness probes and `/health` for readiness probes (see section 4).

### Asset Builds
- Development: `bun run dev` (Vite hot reload)
- Production: `bun run build` (production-ready assets)
