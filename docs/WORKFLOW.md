# Developer & AI Workflow — Laravel Livewire Boilerplate

## 1. Package-First Principle (Mandatory)

- Before building any feature or module manually from scratch (e.g., Roles & Permissions, Authorization, Media Library, Search, etc.), **always check if a trusted Laravel package exists** (e.g., `spatie/laravel-permission`). If a robust package is available, use it rather than writing custom boilerplate logic.

## 2. Adding a New Module / Feature

When adding a new module (e.g., Data Master -> Users):

1. **Volt / Livewire Page**: Create `resources/views/pages/⚡module-name.blade.php` using the datatable pattern (Search, Pagination, perPage).
2. **Routes**: Add route to `routes/web.php` inside `['auth', 'verified']` middleware.
3. **Sidebar**: Add entry to `resources/views/layouts/app/sidebar.blade.php` with appropriate group and icon.
4. **Documentation**: Update `docs/TODO.md` and related documentation.

---

## 2. Code Quality & Linting

- **PHP Styling (Pint)**:
    ```bash
    composer lint
    ```
- **Static Analysis (Larastan)**:
    ```bash
    composer types:check
    ```
- **Testing (Pest)**:
    ```bash
    composer test
    ```

## 3. AI Tooling (Laravel Boost)

[Laravel Boost](https://laravel.com/docs/boost) (`laravel/boost`, dev dependency) gives AI coding agents version-aware guidelines, on-demand skills, and an MCP server that can read the app's database schema, logs, and docs.

### Setup after cloning

Boost's generated files (`.agents/skills/`, agent guideline files, MCP config) are machine-local and may be git-ignored (check `.gitignore`). Regenerate them after cloning:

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

Installed skills: `livewire-development`, `fluxui-development`, `fortify-development`, `laravel-permission-development`, `activitylog-development`, `blaze-optimize`, `tailwindcss-development`, `testing-best-practices`, `laravel-best-practices`, `infer-conventions`.

### Keeping it up to date

```bash
php artisan boost:update              # refresh guidelines and skills
php artisan boost:update --discover   # also offer resources for newly installed packages
```

`boost:update` also runs from the `post-update-cmd` script in `composer.json`, but only after `boost:install` has been run once.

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

- The MCP server can run database queries and Tinker code. Use it only against a **development** database, never production.
- Read a third-party `SKILL.md` before installing it.

### Custom skills and guidelines

Project-specific conventions go in `.ai/skills/{skill-name}/SKILL.md` and `.ai/guidelines/`. `boost:update` installs them alongside the built-in ones.
