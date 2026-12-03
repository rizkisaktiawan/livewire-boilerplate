# Developer & AI Workflow — Laravel Livewire Boilerplate

## 1. Package-First Principle (Mandatory)

Before building a feature from scratch (roles and permissions, audit logging, backups,
notifications, etc.), check whether a trusted Laravel package already solves it. This project
uses `spatie/laravel-permission`, `spatie/laravel-activitylog` and `spatie/laravel-backup`
for that reason. Adding a new dependency requires discussion first.

## 2. Adding a New Module / Feature

This project uses **class-based Livewire components** (`app/Livewire/...`) with views in
`resources/views/...`, not single-file Volt pages.

1. **Component**: create the class with `php artisan make:livewire User/Index --class`
   (or hand-write it following a sibling such as `app/Livewire/Department/Index.php`).
2. **Action**: put business logic in `app/Actions/<Domain>/<Verb><Model>.php`; keep the
   component thin and authorize inside the action or the component action.
3. **Route**: add it to `routes/web.php` inside the `auth`/`verified` middleware group with a
   `can:<permission>` guard, and give it a name.
4. **Permission**: add the permission to `database/seeders/RolePermissionSeeder.php` and use
   the same name in the policy/component guard.
5. **Sidebar**: add the entry in `resources/views/layouts/app/sidebar.blade.php`, gated with
   `@can(...)` (and `config('modules.<name>.enabled')` for optional modules).
6. **Tests**: add feature tests under `tests/Feature/`, covering the happy path and the
   authorization failure.
7. **Docs**: update [TODO.md](TODO.md) and any affected document in `docs/`.

For a self-contained module, use the generator:

```bash
php artisan make:module Reports
```

It creates `app/Modules/Reports/{Livewire,Models,Views}`. Register the module in
`config/modules.php`, then add its route and permission as above. Module views are addressed
with the lowercase module namespace, for example `reports::index`.

## 3. Code Quality & Linting

```bash
composer lint          # Pint (fix)
composer types:check   # PHPStan / Larastan level 8
composer test          # Pint check + Pest
composer ci:check      # everything CI runs
```

After editing PHP files always run `vendor/bin/pint --dirty --format agent` and the related
tests.

## 4. Testing

- Feature tests use Pest with `RefreshDatabase` (see `tests/Pest.php`).
- Helpers: `actingAsAdmin()` for an admin session; tests that need a *limited* user should log
  in directly (`Auth::guard('web')->setUser($user)`), because `Livewire::actingAs()` grants
  the Admin role.
- Eloquent strict mode is on outside production, so lazy-loading mistakes fail tests.
- Create tests with `php artisan make:test --pest SomeFeatureTest` (no `Feature/` prefix in the name).

## 5. AI Tooling (Laravel Boost)

[Laravel Boost](https://laravel.com/docs/boost) (`laravel/boost`, dev dependency) gives AI
coding agents version-aware guidelines, on-demand skills and an MCP server that can read the
app's database schema, logs and docs.

### Setup after cloning

Boost's generated files (`.agents/skills/`, agent guideline files, MCP config) are
machine-local and may be git-ignored. Regenerate them after cloning:

```bash
composer install
php artisan boost:install
```

Choices used in this project:

| Prompt       | Selection                                                                                                           |
| ------------ | ------------------------------------------------------------------------------------------------------------------- |
| Features     | AI Guidelines, Agent Skills, Boost MCP Server Configuration                                                         |
| Third-party  | `spatie/laravel-activitylog` (guidelines + skills), `livewire/blaze` (skills), `spatie/laravel-permission` (skills) |
| Integrations | none (Laravel Cloud unchecked)                                                                                      |
| Agent        | Codex (writes skills to `.agents/skills/`, which Hermes also reads)                                                 |

Installed skills: `livewire-development`, `fluxui-development`, `fortify-development`,
`laravel-permission-development`, `activitylog-development`, `blaze-optimize`,
`tailwindcss-development`, `testing-best-practices`, `laravel-best-practices`,
`infer-conventions`.

### Keeping it up to date

```bash
php artisan boost:update              # refresh guidelines and skills
php artisan boost:update --discover   # also offer resources for newly installed packages
```

`boost:update` also runs from the `post-update-cmd` script in `composer.json`, but only after
`boost:install` has been run once.

### Using it with Hermes Agent

Hermes is not in Boost's agent list, so connect it manually:

```bash
cd /path/to/livewire-boilerplate
hermes skills trust        # allow project skills from .agents/skills/ (once per repo)

hermes mcp add laravel-boost --command php --args /absolute/path/to/livewire-boilerplate/artisan boost:mcp
hermes mcp test laravel-boost
```

- Hermes MCP config is global (`~/.hermes/config.yaml`); each Laravel project needs its own entry.
- Use the absolute path to `artisan`.

### Safety

- The MCP server can run database queries and Tinker code. Use it only against a
  **development** database, never production.
- Read a third-party `SKILL.md` before installing it.

### Custom skills and guidelines

Project-specific conventions go in `.ai/skills/{skill-name}/SKILL.md` and `.ai/guidelines/`.
`boost:update` installs them alongside the built-in ones.
