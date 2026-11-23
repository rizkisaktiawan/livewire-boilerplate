# Frontend Architecture — Laravel Livewire Boilerplate

## 1. Technologies & Core Stack
- **Reactive Framework**: Livewire 4 (`livewire/livewire`, `livewire/blaze`)
- **UI Component Library**: Livewire Flux (`livewire/flux`)
- **Styling**: Tailwind CSS v4 (`@tailwindcss/vite`, `tailwindcss`)
- **Bundler**: Vite Plus (`vite-plus`, `@voidzero-dev/vite-plus-core`)

---

## 2. Component Hierarchy & Layouts
- **Layouts**: Located in `resources/views/layouts/` (`app.blade.php`, `auth.blade.php`).
- **Navigation**: Sidebar and header components located in `resources/views/layouts/app/`.
- **UI Elements**: Flux UI components integrated directly into Blade templates and Livewire views.
- **Shared Datatables**: Encapsulated datatable components located in `resources/views/components/datatable/` featuring pagination, row counting, and per-page selection.

---

## 3. Asset Compilation & Development
- Development server with hot module replacement:
  ```bash
  bun run dev
  ```
- Production build:
  ```bash
  bun run build
  ```
