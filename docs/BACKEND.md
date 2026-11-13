# Backend Architecture — Laravel Livewire Boilerplate

## 1. Technologies & Core Stack
- **Framework**: Laravel 13 (`laravel/framework`)
- **Authentication**: Laravel Fortify (`laravel/fortify`) for backend authentication logic without pre-built UI controllers.
- **Database ORM**: Eloquent ORM supporting MySQL and SQLite.
- **Static Analysis**: Larastan (`larastan/larastan`) for PHPStan level analysis.
- **Code Styling**: Laravel Pint.

---

## 2. Directory & Component Organization

- `app/Actions/`: Encapsulates business logic into invokable action classes (e.g., `CreateNewUser`, `ResetUserPassword`).
- `app/Livewire/`: Livewire component classes handling state, validation, and database interactions for reactive UI views.
- `app/Models/`: Eloquent models with strict typing, mass-assignment protection, and relationship definitions.
- `app/Providers/`: Service providers including `AppServiceProvider` and `FortifyServiceProvider`.

---

## 3. Database & Migrations
- Standard Laravel migration files located in `database/migrations/`.
- Seeders located in `database/seeders/` for populating initial testing or production data.

---

## 4. Testing & Quality Assurance
- Pest PHP (`pestphp/pest`) is utilized for feature and unit testing located in `tests/`.
- Run tests via composer:
  ```bash
  composer test
  ```
