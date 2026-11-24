# Custom Error Pages Design Doc

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:writing-plans to build an implementation plan from this spec.

**Goal:** Create customized, production-ready error pages (403, 404, 419, 429, 500, 503) using Flux UI and Tailwind CSS that match the application's boilerplate aesthetic, including full dark mode support and helpful user actions.

## Intent and Why

Laravel applications come with default, unstyled or minimally styled error pages. To make this Livewire boilerplate feel professional, polished, and fully customized ("production-ready"), we need tailored error pages that match the Flux UI component styling used throughout the app (cards, buttons, typography, dark mode).

## Goals

- Provide custom error views for:
    - `403` (Forbidden / Unauthorized action)
    - `404` (Not Found / Page or resource missing)
    - `419` (Page Expired / CSRF token mismatch)
    - `429` (Too Many Requests / Rate limited)
    - `500` (Server Error / Internal exception)
    - `503` (Service Unavailable / Maintenance mode)
- Use a unified reusable layout or component structure (`resources/views/errors/layout.blade.php`) ensuring consistency across all error pages.
- Integrate Flux UI components (`<flux:button>`, `<flux:card>`, icons, etc.) and Tailwind CSS classes matching the existing layout (`resources/views/layouts/app.blade.php` or `auth.blade.php`).
- Support both light and dark mode seamlessly.
- Include clear error messages, status codes, and recovery actions (e.g., "Back to Dashboard", "Go Back", "Reload Page").

## Non-Goals

- Building custom backend rate-limiting middleware logic (we are styling the standard Laravel error views that Laravel's exception handler renders).
- Modifying core exception handling logic beyond publishing and customizing error views.

## Anti-Goals

- Hardcoding custom styles that break dark mode or contrast guidelines.
- Using heavy external JS/CSS dependencies.

## Constraints

- Must follow Laravel standard error view location (`resources/views/errors/{status}.blade.php`).
- Must utilize Flux UI / Tailwind CSS consistent with the project's design system.
- Must be responsive and accessible.

## Approaches Considered

1. **Individual Standalone Views:** Writing separate blade templates for each status code. (Rejected: code duplication across templates).
2. **Reusable Layout with Status-Specific Blade Views (Selected):** Creating `resources/views/errors/layout.blade.php` and rendering individual code views (`403.blade.php`, `404.blade.php`, etc.) extending or including the layout with custom title, message, and action button.
