<p align="center">
    <h1 align="center">Laravel Livewire Boilerplate</h1>
    <p align="center">
        A robust, production-ready enterprise starter kit built with Laravel 13, Livewire 4, Flux UI, and Tailwind CSS v4.
    </p>
</p>

<p align="center">
    <img src="https://img.shields.io/badge/Laravel-13.x-FF2D20?style=flat-square&logo=laravel&logoColor=white" alt="Laravel">
    <img src="https://img.shields.io/badge/Livewire-4.x-4E56A6?style=flat-square&logo=livewire&logoColor=white" alt="Livewire">
    <img src="https://img.shields.io/badge/Flux_UI-2.x-000000?style=flat-square&logo=tailwindcss&logoColor=white" alt="Flux UI">
    <img src="https://img.shields.io/badge/PHP-%5E8.3-777BB4?style=flat-square&logo=php&logoColor=white" alt="PHP">
    <img src="https://img.shields.io/badge/License-MIT-blue.svg?style=flat-square" alt="License">
</p>

---

## 🚀 About The Project

**Laravel Livewire Boilerplate** is an enterprise-grade starter template crafted for high-performance internal tools and SaaS platforms. It combines the reactivity of Livewire 4 with the elegance of Flux UI and Tailwind CSS v4, backed by Laravel Fortify for secure authentication and account management.

---

## 🛠️ Tech Stack

- **Backend**: Laravel 13 (PHP ^8.3), Laravel Fortify, Eloquent ORM.
- **Frontend**: Livewire 4, Livewire Blaze, Laravel Flux, Tailwind CSS v4.
- **Bundler**: Vite Plus (`vite-plus`).
- **Security**: Passkeys support (`@laravel/passkeys`), 2FA, CSRF protection.
- **Quality Assurance**: Pest PHP (testing), Larastan (static analysis), Laravel Pint (formatting).
- **AI Tooling**: Laravel Boost (guidelines, agent skills, MCP server).

---

## ⚙️ Quick Start

### Prerequisites

- PHP `>= 8.3` with required extensions
- Bun (`>= 1.0`)
- Composer

### Installation

1. Clone the repository and install dependencies:

    ```bash
    composer setup
    ```

    _(This automatically copies `.env`, generates the app key, runs migrations, installs bun packages, and builds frontend assets)._

2. Start the development servers:
    ```bash
    composer dev
    ```

---

## 🤖 AI Tooling

[Laravel Boost](https://laravel.com/docs/boost) gives AI agents version-aware guidelines, skills, and an MCP server. After cloning, run `php artisan boost:install`. Setup choices, Hermes integration, and safety notes are in [Developer & AI Workflow](docs/WORKFLOW.md#ai-tooling-laravel-boost).

---

## 📚 Documentation

Full documentation lives in [`docs/`](docs/README.md), the Single Source of Truth. Start with the [Documentation Hub](docs/README.md).

---

## 🧪 Testing & Code Quality

```bash
# Run tests, static analysis, and linters
composer test

# Format code with Pint
composer lint
```

---

## 📄 License

The Laravel Livewire Boilerplate is open-sourced software licensed under the [MIT license](LICENSE).
