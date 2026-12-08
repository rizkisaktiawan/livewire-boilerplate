# Toast Notifications & Flash Conversion Implementation Plan

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:subagent-driven-development (recommended) or superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** Convert all flash notifications and system notifications in the Laravel + Livewire application to use Flux toast notifications positioned in the top-right corner.

**Architecture:** Update all layout toast groups (`<flux:toast.group>`) to specify `position="top-right"`, and update the session flash component (`<x-modules.flash />`) to dispatch/trigger client-side Flux toasts on page load so session flashes render as top-right toasts. Livewire components already utilize `Flux::toast()` which inherits the top-right toast group position.

**Tech Stack:** Laravel, Livewire 4, Flux UI, Tailwind CSS.

**Spec:** User request to make all flash messages/notifications into top-right toast notifications.

## Global Constraints

- PHP 8.5 / Laravel application conventions.
- Maintain existing code structure and formatting.
- Run Laravel Pint (`vendor/bin/pint --format agent`) after PHP file modifications.

## Review Focus

1. **Session Flash Conversion:** Ensuring session flash messages (`success`, `error`) correctly map to `Flux.toast` on initial page load.
2. **Layout Consistency:** All layout files containing toast groups must specify `position="top-right"`.
3. **Visual Placement:** Toasts must consistently appear in the top-right corner across authenticated and guest layouts.

---

### Task 1: Update Layout Toast Groups to Top-Right Position

**Files:**
- Modify: `resources/views/layouts/app/sidebar.blade.php`
- Modify: `resources/views/layouts/auth/simple.blade.php`
- Modify: `resources/views/layouts/auth/split.blade.php`
- Modify: `resources/views/layouts/auth/card.blade.php`

**Interfaces:**
- Consumes: `<flux:toast.group>`
- Produces: `<flux:toast.group position="top-right">`

- [ ] **Step 1: Update `resources/views/layouts/app/sidebar.blade.php`**
  Change `<flux:toast.group>` to `<flux:toast.group position="top-right">`.
- [ ] **Step 2: Update `resources/views/layouts/auth/simple.blade.php`**
  Change `<flux:toast.group>` to `<flux:toast.group position="top-right">`.
- [ ] **Step 3: Update `resources/views/layouts/auth/split.blade.php`**
  Change `<flux:toast.group>` to `<flux:toast.group position="top-right">`.
- [ ] **Step 4: Update `resources/views/layouts/auth/card.blade.php`**
  Change `<flux:toast.group>` to `<flux:toast.group position="top-right">`.
- [ ] **Step 5: Verify changes**
  Run grep to confirm all `<flux:toast.group>` instances have `position="top-right"`.

---

### Task 2: Convert Session Flash Component to Flux Toasts

**Files:**
- Modify: `resources/views/components/modules/flash.blade.php`

**Interfaces:**
- Consumes: `session('success')`, `session('error')`
- Produces: Client-side `Flux.toast()` execution on page load.

- [ ] **Step 1: Edit `resources/views/components/modules/flash.blade.php`**
  Replace static HTML alert boxes with inline scripts that call `Flux.toast()` when `session('success')` or `session('error')` are present.
- [ ] **Step 2: Verify application tests pass**
  Run `php artisan test`.
