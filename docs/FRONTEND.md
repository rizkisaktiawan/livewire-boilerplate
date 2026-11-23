# Frontend Architecture — Laravel Livewire Boilerplate

## 1. Technologies & Core Stack
- **Reactive Framework**: Livewire 4 (`livewire/livewire`, `livewire/blaze`)
- **UI Component Library**: Livewire Flux (`livewire/flux` — official docs: [fluxui.dev](https://fluxui.dev))
- **Styling**: Tailwind CSS v4 (`@tailwindcss/vite`, `tailwindcss`)
- **Bundler**: Bun (`bun run dev`, `bun run build`)

---

## 2. Component Hierarchy & Layouts
- **Layouts**: Located in `resources/views/layouts/` (`app.blade.php`, `auth.blade.php`).
- **Navigation**: Sidebar and header components located in `resources/views/layouts/app/`.
- **UI Elements**: Flux UI components integrated directly into Blade templates and Livewire views.
- **Shared Datatables**: Encapsulated datatable components located in `resources/views/components/datatable/` featuring pagination, row counting, and per-page selection.

---

## 3. Flux UI Compliance & Conventions (IMPORTANT)
- **Official Documentation**: Always follow component specifications, props, and variants outlined at [fluxui.dev](https://fluxui.dev).
- **Clean Code**: Avoid excessive custom `div` wrappers, inline styles, or arbitrary CSS class names when native Flux UI components (`<flux:input>`, `<flux:button>`, `<flux:modal>`, `<flux:table>`, etc.) already provide built-in props and styling.
- **UI/UX Consistency**: Maintain uniform padding, spacing, and styling consistent with Flux UI's design system across all modules (Users, Roles, Departments, Activity Logs).

---

## 4. Asset Compilation & Development
- Development server with hot module replacement:
  ```bash
  bun run dev
  ```
- Production build:
  ```bash
  bun run build
  ```
