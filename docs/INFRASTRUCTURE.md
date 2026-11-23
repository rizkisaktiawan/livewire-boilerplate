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
