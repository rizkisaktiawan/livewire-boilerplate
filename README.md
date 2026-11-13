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

---

## ⚙️ Quick Start

### Prerequisites

- PHP `>= 8.3` with required extensions
- Node.js `>= 20.x` & npm
- Composer

### Installation

1. Clone the repository and install dependencies:

    ```bash
    composer setup
    ```

    _(This automatically copies `.env`, generates the app key, runs migrations, installs npm packages, and builds frontend assets)._

2. Start the development servers:
    ```bash
    composer dev
    ```

---

## 📚 Documentation Hub

This project follows a strict **Single Source of Truth (SSOT)** documentation structure located in the [`docs/`](docs/) directory:

- [Product Requirements (PRD)](docs/PRD.md)
- [System Architecture](docs/ARCHITECTURE.md)
- [Backend Documentation](docs/BACKEND.md)
- [Frontend Documentation](docs/FRONTEND.md)
- [UI/UX Design Guidelines](docs/DESIGN.md)
- [Infrastructure & Setup](docs/INFRASTRUCTURE.md)
- [Developer & AI Workflow](docs/WORKFLOW.md)
- [AI Agents Guidelines](docs/AGENTS.md)
- [Project Roadmap (TODO)](docs/TODO.md)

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
