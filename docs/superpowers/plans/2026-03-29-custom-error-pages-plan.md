# Custom Error Pages Implementation Plan

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:subagent-driven-development (recommended) or superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** Create customized, professional error pages (403, 404, 419, 429, 500, 503) using Flux UI and Tailwind CSS.

**Architecture:** A shared error layout (`resources/views/errors/layout.blade.php`) containing common branding, styling, dark mode support, and card containers, extended by individual error view files (`403.blade.php`, `404.blade.php`, `419.blade.php`, `429.blade.php`, `500.blade.php`, `503.blade.php`) passing status code, title, and message.

**Tech Stack:** Laravel Blade, Flux UI, Tailwind CSS, Alpine.js.

**Spec:** `docs/superpowers/specs/2026-03-29-custom-error-pages-design.md`

## Global Constraints

- Must be located in `resources/views/errors/`.
- Must support dark mode (`dark:bg-zinc-900`, etc.).
- Must use Flux UI components where appropriate (`<flux:button>`, `<flux:card>`, etc.) or clean Tailwind styles matching the app layout.

## Review Focus

- **Responsive Layout:** Check mobile and desktop viewports.
- **Dark Mode Contrast:** Ensure text readability in dark mode.
- **Action Links:** Verify working action links ("Back to Dashboard", "Go Back", "Reload").

---

### Task 1: Create Shared Error Layout

**Files:**

- Create: `resources/views/errors/layout.blade.php`

**Interfaces:**

- Consumes: Tailwind CSS, Flux UI components, App assets (`resources/css/app.css`, etc.)
- Produces: Base wrapper layout for all error pages with slot support for code, title, message, and actions.

- [ ] **Step 1: Create `resources/views/errors/layout.blade.php` with layout structure, dark mode, and asset inclusion.**

```html
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
    <head>
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1.0" />
        <title>
            {{ $title ?? __('Error') }} — {{ config('app.name', 'Laravel') }}
        </title>
        @vite(['resources/css/app.css', 'resources/js/app.js']) @fluxStyles
    </head>
    <body
        class="h-full bg-zinc-50 dark:bg-zinc-950 text-zinc-900 dark:text-zinc-100 font-sans antialiased flex items-center justify-center p-6"
    >
        <div class="max-w-md w-full text-center">
            <div class="mb-6 flex justify-center">
                <a href="{{ url('/') }}" class="inline-flex items-center gap-2">
                    <x-app-logo class="w-10 h-10" />
                </a>
            </div>
            <div
                class="bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 rounded-xl p-8 shadow-sm"
            >
                <div
                    class="text-6xl font-black text-zinc-300 dark:text-zinc-700 mb-4 tracking-tight"
                >
                    {{ $code ?? 'Error' }}
                </div>
                <h1
                    class="text-xl font-semibold mb-2 text-zinc-900 dark:text-zinc-100"
                >
                    {{ $title ?? __('An error occurred') }}
                </h1>
                <p class="text-sm text-zinc-600 dark:text-zinc-400 mb-6">
                    {{ $message ?? __('We are unable to process your request.')
                    }}
                </p>
                <div
                    class="flex flex-col sm:flex-row items-center justify-center gap-3"
                >
                    {{ $actions ?? '' }}
                </div>
            </div>
            <div class="mt-6 text-xs text-zinc-500 dark:text-zinc-500">
                &copy; {{ date('Y') }} {{ config('app.name', 'Laravel') }}. All
                rights reserved.
            </div>
        </div>
        @fluxScripts
    </body>
</html>
```

- [ ] **Step 2: Verify layout syntax and structure.**

---

### Task 2: Create Specific Error View Files (403, 404, 419, 429, 500, 503)

**Files:**

- Create: `resources/views/errors/403.blade.php`
- Create: `resources/views/errors/404.blade.php`
- Create: `resources/views/errors/419.blade.php`
- Create: `resources/views/errors/429.blade.php`
- Create: `resources/views/errors/500.blade.php`
- Create: `resources/views/errors/503.blade.php`

**Interfaces:**

- Consumes: `resources/views/errors/layout.blade.php`
- Produces: Fully rendered custom error pages for respective status codes.

- [ ] **Step 1: Create `resources/views/errors/403.blade.php`**

```html
@extends('errors.layout', [ 'code' => '403', 'title' => __('Forbidden'),
'message' => __($exception->getMessage() ?: 'Sorry, you are not authorized to
access this page.') ]) @section('actions')
<flux:button
    href="{{ url('/dashboard') }}"
    variant="primary"
    class="w-full sm:w-auto"
>
    {{ __('Back to Dashboard') }}
</flux:button>
<flux:button
    href="javascript:history.back()"
    variant="subtle"
    class="w-full sm:w-auto"
>
    {{ __('Go Back') }}
</flux:button>
@endsection
```

- [ ] **Step 2: Create `resources/views/errors/404.blade.php`**

```html
@extends('errors.layout', [ 'code' => '404', 'title' => __('Page Not Found'),
'message' => __('Sorry, the page you are looking for could not be found.') ])
@section('actions')
<flux:button
    href="{{ url('/dashboard') }}"
    variant="primary"
    class="w-full sm:w-auto"
>
    {{ __('Back to Dashboard') }}
</flux:button>
<flux:button
    href="javascript:history.back()"
    variant="subtle"
    class="w-full sm:w-auto"
>
    {{ __('Go Back') }}
</flux:button>
@endsection
```

- [ ] **Step 3: Create `resources/views/errors/419.blade.php`**

```html
@extends('errors.layout', [ 'code' => '419', 'title' => __('Page Expired'),
'message' => __('Sorry, your session has expired. Please refresh and try
again.') ]) @section('actions')
<flux:button
    href="{{ url()->current() }}"
    variant="primary"
    class="w-full sm:w-auto"
>
    {{ __('Refresh Page') }}
</flux:button>
<flux:button
    href="{{ url('/login') }}"
    variant="subtle"
    class="w-full sm:w-auto"
>
    {{ __('Log In') }}
</flux:button>
@endsection
```

- [ ] **Step 4: Create `resources/views/errors/429.blade.php`**

```html
@extends('errors.layout', [ 'code' => '429', 'title' => __('Too Many Requests'),
'message' => __('Sorry, you are making too many requests to our servers. Please
slow down.') ]) @section('actions')
<flux:button
    href="{{ url('/dashboard') }}"
    variant="primary"
    class="w-full sm:w-auto"
>
    {{ __('Back to Dashboard') }}
</flux:button>
@endsection
```

- [ ] **Step 5: Create `resources/views/errors/500.blade.php`**

```html
@extends('errors.layout', [ 'code' => '500', 'title' => __('Server Error'),
'message' => __('Whoops, something went wrong on our servers.') ])
@section('actions')
<flux:button
    href="{{ url('/dashboard') }}"
    variant="primary"
    class="w-full sm:w-auto"
>
    {{ __('Back to Dashboard') }}
</flux:button>
<flux:button
    href="{{ url()->current() }}"
    variant="subtle"
    class="w-full sm:w-auto"
>
    {{ __('Try Again') }}
</flux:button>
@endsection
```

- [ ] **Step 6: Create `resources/views/errors/503.blade.php`**

```html
@extends('errors.layout', [ 'code' => '503', 'title' => __('Service
Unavailable'), 'message' => __('Service is temporarily unavailable. Please check
back soon.') ]) @section('actions')
<flux:button
    href="{{ url()->current() }}"
    variant="primary"
    class="w-full sm:w-auto"
>
    {{ __('Try Again') }}
</flux:button>
@endsection
```

---

### Task 3: Build Assets and Verify

**Files:**

- None (Build process)

- [ ] **Step 1: Run build to ensure Vite compiles successfully**

Run: `bun run build`
Expected: Build succeeds with 0 errors.
