# ULID Primary Keys Design Specification

**Goal:** Migrate all primary keys (`users`, `departments`, `roles`, `permissions`, `activity_log`, and Spatie permission tables) from auto-incrementing `bigint` to `ulid` (26-character unique string IDs) to prevent IDOR and ID enumeration attacks.

## Architecture & Approach

1. **Primary Key Type:** Change from `$table->id()` (`bigint unsigned`) to `$table->ulid('id')->primary()` (`char(26)`).
2. **Foreign Keys & Morph Columns:**
    - `users.department_id`: `$table->foreignUlid('department_id')...`
    - Spatie tables (`model_has_roles`, `model_has_permissions`, `activity_log` morph columns like `subject_id`, `causer_id`, `model_id`): Change to `char(26)` or `ulidMorphs` / `foreignUlid`.
3. **Eloquent Models:**
    - Add `Illuminate\Database\Eloquent\Concerns\HasUlids` trait to `User`, `Role`, `Permission`, `Department`, `ActivityLog`.
4. **Seeders & Factories:**
    - Ensure factories work seamlessly with string/ULID primary keys (Laravel's `HasUlids` automatically generates ULIDs upon creation).

## Scope of Changes

- **Migrations:**
    - `0001_01_01_000000_create_users_table.php`
    - `2026_11_19_000001_create_departments_and_roles_tables.php`
    - `2026_11_19_042944_create_permission_tables.php`
    - `2026_11_20_083436_create_activity_log_table.php`
- **Models:**
    - `User.php`
    - `Role.php`
    - `Department.php`
    - `ActivityLog.php`
- **Tests:**
    - Update any explicit integer ID assertions or seeders if necessary.
