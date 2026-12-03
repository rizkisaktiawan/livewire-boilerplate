# Contributing

## Setup

```bash
composer setup
```

## Before opening a pull request

```bash
composer ci:check   # Pint + PHPStan level 8 + Pest
bun run build
```

## Conventions

- Follow the existing Laravel, Livewire and Spatie code style. Run `vendor/bin/pint --dirty --format agent`.
- Keep Livewire components thin; put business logic in `app/Actions`.
- Every change that alters behavior needs a Pest test.
- Use named routes and `route()` when generating links.
- Do not add dependencies without discussing them first.
- Commit messages follow [Conventional Commits](https://www.conventionalcommits.org/).
