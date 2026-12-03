# AI Agent Guidelines — Laravel Livewire Boilerplate

## 1. Operational Principles

- **Single source of truth**: consult and update `docs/` when introducing architecture changes
  or new features.
- **Thin components**: keep Livewire components focused on state, validation and
  authorization; put business logic in `app/Actions`.
- **Reuse before writing**: check `resources/views/components/modules/`, existing actions and
  installed packages before creating new code.
- **Quality gate**: every PHP change must pass Pint and PHPStan level 8; behavior changes
  need a Pest test.

## 2. Security Rules

- **No public registration**: this is an internal app; never re-enable Fortify registration.
- **Validate everything**: validate input in Livewire component rules or form requests.
- **Authorize every action**: use `Gate::allows()` or `$this->authorize()` (via policies)
  before reading or mutating data; never rely on the UI hiding a button.
- **Escape output**: Blade escapes by default; do not use `{!! !!}` with user input.

## 3. Code Review & Testing

- **Test first**: check whether tests cover the behavior; add tests for new behavior.
- **Pest**: create tests with `php artisan make:test --pest SomeFeatureTest`.
- **Coverage focus**: test the changed behavior and its important failure modes, nothing beyond.
- **Before finalizing**: run `composer ci:check` (Pint, PHPStan level 8, Pest).

## 4. Adding New Features

1. **Check for an existing solution**: prefer installed packages
   (`spatie/laravel-permission`, `spatie/laravel-activitylog`, `spatie/laravel-backup`) and
   existing helpers.
2. **Follow existing patterns**: read sibling files for structure, naming and conventions.
3. **Create the component and action**: class-based Livewire component plus an action class
   for business logic.
4. **Register route and permission**: add the route in `routes/web.php` with `auth`,
   `verified` and `can:<permission>` middleware, and add the permission to
   `database/seeders/RolePermissionSeeder.php`.
5. **Add sidebar entry**: gate it with `@can(...)` in `resources/views/layouts/app/sidebar.blade.php`.
6. **Update docs**: update `docs/TODO.md` and any affected document.

## 5. Database & Models

- **Migration first**: every schema change needs a migration with a working `down()`.
- **Factories**: add factories for new models.
- **Soft deletes**: use `SoftDeletes` for business records that may be restored.
- **Transactions**: wrap multi-table writes in `DB::transaction`.
- **Audit**: models using `LogsActivity` log changes automatically; use
  `ActivityLog::create()` for non-model events (imports, exports of sensitive data).

## 6. Error Handling

- **Fail loudly**: do not silently swallow exceptions in production code.
- **User feedback**: use `session()->flash('success'|'error', ...)` and `<x-modules.flash />`.
- **Validation errors**: surface them next to the field with Flux error components.

## 7. AI Tooling (Laravel Boost)

- Laravel Boost provides version-aware guidelines, skills and an MCP server.
- Run `php artisan boost:install` after cloning and `php artisan boost:update` to refresh.
- Never point the MCP server at a production database.
