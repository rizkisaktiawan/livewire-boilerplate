# System Architecture — Laravel Livewire Boilerplate

## 1. Overview
The application follows a monolithic MVC architecture augmented with **Livewire 4** and **Flux UI**, providing reactive full-stack web components without requiring a separate SPA frontend framework like Vue or React.

```
[ Client Browser ] <---> [ Vite Plus Assets ]
         |
         v
[ Laravel HTTP / Router ]
         |
         v
[ Middleware Stack (Auth, Verified, Passkeys) ]
         |
         v
[ Controllers / Livewire Components ]
         |
         v
[ Eloquent ORM / Database (MySQL / SQLite) ]
```

---

## 2. Directory Structure & Responsibilities

- `app/Actions/Fortify/`: Encapsulates user onboarding logic (registration, password reset, profile updates).
- `app/Livewire/`: Livewire stateful components handling reactive UI interactions (Settings, Profile, 2FA, Security).
- `app/Models/`: Eloquent models representing database entities (e.g., `User`).
- `app/Providers/`: Service providers including AppServiceProvider and FortifyServiceProvider.
- `routes/`: Routing definitions (`web.php` for primary views, `settings.php` for account management).
- `resources/views/`: Blade templates, Flux components, layouts, and Livewire component views.

---

## 3. Request Lifecycle & Security Model

1. **Routing**: Incoming HTTP requests hit `routes/web.php` or `routes/settings.php`.
2. **Middleware**: Requests pass through standard Laravel middleware (`web`, `auth`, `verified`, and optional `password.confirm`).
3. **Authentication**: Managed securely via **Laravel Fortify** utilizing session-based authentication with HttpOnly/Secure cookies.
4. **Passkeys & 2FA**: Integrated support for hardware-backed passkeys (`@laravel/passkeys`) and Time-based One-Time Passwords (TOTP).
