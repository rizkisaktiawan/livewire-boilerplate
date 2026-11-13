# Developer & AI Workflow — Laravel Livewire Boilerplate

## 1. Adding a New Module / Feature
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
