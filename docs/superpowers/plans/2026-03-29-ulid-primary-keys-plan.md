# ULID Primary Keys Implementation Plan

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:subagent-driven-development (recommended) or superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** Migrate all primary keys and foreign keys across `users`, `departments`, `roles`, `permissions`, `activity_log`, and Spatie permission tables to ULID.

**Architecture:** Use Laravel's native `ulid()` migration definitions and `HasUlids` Eloquent trait.

**Tech Stack:** Laravel, MySQL/SQLite, Eloquent, Spatie Permission & Activitylog.

**Spec:** `docs/superpowers/specs/2026-03-29-ulid-primary-keys-design.md`

## Global Constraints

- Must use ULID (`char(26)`) for primary keys on users, departments, roles, permissions, and activity logs.
- Must maintain all foreign key constraints and morph relations correctly.
- All tests must pass after migration.

## Review Focus

- **Morph Relations:** Ensure polymorphic relations (`model_has_roles`, `activity_log` subject/causer) correctly store and retrieve ULID strings.
- **Foreign Key Cascades:** Ensure department deletion and role/permission bindings work properly with ULIDs.

---

### Task 1: Update Migrations for ULIDs

**Files:**

- Modify: `database/migrations/0001_01_01_000000_create_users_table.php`
- Modify: `database/migrations/2026_11_19_000001_create_departments_and_roles_tables.php`
- Modify: `database/migrations/2026_11_19_042944_create_permission_tables.php`
- Modify: `database/migrations/2026_11_20_083436_create_activity_log_table.php`

- [ ] **Step 1: Update users table migration to use `$table->ulid('id')->primary()` and sessions table `user_id` to `foreignUlid`.**
- [ ] **Step 2: Update departments and roles migrations to use `ulid('id')` and `foreignUlid('department_id')`.**
- [ ] **Step 3: Update permission tables migration to use `ulid` for permissions, roles, and morph keys (`model_id`).**
- [ ] **Step 4: Update activity_log table migration to use `ulid` for `id`, `subject_id`, and `causer_id`.**

### Task 2: Update Eloquent Models with HasUlids Trait

**Files:**

- Modify: `app/Models/User.php`
- Modify: `app/Models/Role.php`
- Modify: `app/Models/Department.php`
- Modify: `app/Models/ActivityLog.php`

- [ ] **Step 1: Add `HasUlids` trait and update type annotations in `User.php`.**
- [ ] **Step 2: Add `HasUlids` trait in `Role.php`.**
- [ ] **Step 3: Add `HasUlids` trait in `Department.php`.**
- [ ] **Step 4: Add `HasUlids` trait in `ActivityLog.php`.**

### Task 3: Run Fresh Migrations and Verify Tests

**Files:**

- None (CLI test execution)

- [ ] **Step 1: Run `php artisan migrate:fresh`**
- [ ] **Step 2: Run `php artisan test --compact` to verify all tests pass.**
- [ ] **Step 3: Run `vendor/bin/pint --format agent` to ensure code formatting.**
