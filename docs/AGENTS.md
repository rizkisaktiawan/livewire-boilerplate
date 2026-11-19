# AI Agents Guidelines — Laravel Livewire Boilerplate

## 1. Operational Principles

- **Single Source of Truth**: Always consult and update documentation in `docs/` when introducing architecture changes or new features.
- **Modular Code**: Avoid god components. Encapsulate datatables, forms, and UI widgets into reusable Blade/Livewire components.
- **Strict Typing & Quality**: Ensure all PHP code passes Pint formatting and Larastan static analysis without errors.

---

## 2. Security Rules

- **Disable Public Registration**: If building an internal enterprise tool, remove public registration routes and Fortify registration features as specified in security guidelines.
- **Sanitization & Validation**: Always validate user inputs rigorously via Livewire component rules or Form Request classes.
