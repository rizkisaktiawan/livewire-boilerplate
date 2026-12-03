# Frontend Architecture — Laravel Livewire Boilerplate

## 1. Technologies & Core Stack

- **Reactive framework**: Livewire 4 (`livewire/livewire`) with class-based components in `app/Livewire`.
- **UI component library**: Livewire Flux (`livewire/flux`) — see [fluxui.dev](https://fluxui.dev).
- **Styling**: Tailwind CSS v4 (`tailwindcss`, `@tailwindcss/vite`).
- **Build tool**: Vite Plus (`vite-plus`) driven by Bun.
- **Selects**: `rishadblack/wire-tomselect` for searchable department selects.
- **Passkeys**: `@laravel/passkeys` for WebAuthn registration and login.

## 2. Component Hierarchy & Layouts

- **Layouts**: `resources/views/layouts/app.blade.php` (authenticated app) and
  `resources/views/layouts/auth.blade.php` (guest pages).
- **Navigation**: sidebar and header in `resources/views/layouts/app/`.
- **Breadcrumbs**: `resources/views/components/breadcrumbs.blade.php`, rendered in the app layout.
- **Livewire views**: `resources/views/livewire/`, `resources/views/user/`, `resources/views/role/`,
  `resources/views/activityLogs/`, `resources/views/dashboard.blade.php`.
- **Module views**: `app/Modules/*/Views`, registered by `ModuleServiceProvider` and addressed
  with the module namespace (for example `files::index`).
- **Shared components**: `resources/views/components/modules/` (header, toolbar, flash,
  bulk actions, status switch, empty state).

## 3. Flux UI Conventions

- Use native Flux components (`<flux:button>`, `<flux:input>`, `<flux:select>`, `<flux:modal>`,
  `<flux:dropdown>`, `<flux:table>`) instead of custom markup where a component exists.
- Match the existing neutral zinc palette, compact data tables and semantic status colors.
- Dark mode is handled by Flux theming; do not hard-code light-only colors.
- The installed Flux package is the free edition: Pro-only features such as `searchable`
  selects are not available.

## 4. Asset Compilation

```bash
bun run dev      # Vite Plus dev server with hot reload
bun run build    # production assets in public/build
```

If the UI shows an old build or a "Unable to locate file in Vite manifest" error, rerun
`bun run build` (or start `bun run dev` / `composer run dev`).

## 5. Dashboard Widgets

`config/dashboard.php` lists Blade partials included by `resources/views/dashboard.blade.php`.
Add a new widget by creating a partial under `resources/views/dashboard/widgets/` and adding
its view name to that config array.
