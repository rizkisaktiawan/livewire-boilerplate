# AI Agents Guidelines — Laravel Livewire Boilerplate

## 1. Operational Principles

- **Single Source of Truth**: Always consult and update documentation in `docs/` when introducing architecture changes or new features.
- **Modular Code**: Avoid god components. Encapsulate datatables, forms, and UI widgets into reusable Blade/Livewire components.
- **Strict Typing & Quality**: Ensure all PHP code passes Pint formatting and Larastan static analysis without errors.
- **Ponytail Mode**: Be lazy - prefer the smallest change that fully solves the task. Delete dead code, reuse existing solutions, use platform features.

---

## 2. Security Rules

- **Disable Public Registration**: If building an internal enterprise tool, remove public registration routes and Fortify registration features as specified in security guidelines.
- **Sanitization & Validation**: Always validate user inputs rigorously via Livewire component rules or Form Request classes.

---

## 3. Code Review & Testing

- **Test-Driven Development**: Before writing implementation code, check if tests cover the functionality. Add tests for new behavior.
- **Pest Testing**: Use Pest PHP for feature tests. Create tests with `php artisan make:test --pest {Name}`.
- **Coverage Focus**: Test the changed behavior and its important failure modes, but don't add tests beyond them.
- **Code Review**: Before finalizing, run `composer test` to ensure all tests pass.

---

## 4. Adding New Features

1. **Check for existing solutions**: Before building from scratch, check if a Laravel package handles this (e.g., Spatie packages).
2. **Follow existing patterns**: Read sibling files to match structure, naming, and conventions.
3. **Add documentation**: Update `docs/TODO.md` and relevant documentation.
4. **Register routes**: Add routes in `routes/web.php` with appropriate middleware (`auth`, `verified`, `can:` permissions).

---

## 5. Database & Models

- **Migration First**: Every new column requires a migration. Run migrations after creation.
- **Factories**: Create factories for new models using `php artisan make:factory`.
- **Soft Deletes**: Use `SoftDeletes` trait for records that can be restored. Always add `soft_deletes` timestamps.
- **Activity Logging**: Models using Spatie ActivityLog should log important changes via `ActivityLog::create()`.

---

## 6. Error Handling

- **Fail loudly**: Don't silently swallow errors in production code.
- **User feedback**: Use `session()->flash()` for success/error messages.
- **Authorization**: Use `abort_unless(auth()->user()->can('action'), 403)` to guard sensitive actions.

---

## 7. AI Tooling (Laravel Boost)

- Laravel Boost provides version-aware guidelines, skills, and an MCP server.
- Use `php artisan boost:install` after cloning.
- Run `php artisan boost:update` to keep guidelines current.
