# Documentation Hub — Laravel Livewire Boilerplate

This is the single source of truth (SSOT) for developers and AI agents working on this
codebase. Start here, then follow the document that matches your task.

## Start here

| I want to…                                        | Read                                                       |
| ------------------------------------------------- | ---------------------------------------------------------- |
| Understand what the product does                  | [Product Requirements (PRD)](PRD.md)                       |
| Understand how the code is organized              | [System Architecture](ARCHITECTURE.md)                     |
| Work on PHP / Livewire / Eloquent                 | [Backend Architecture](BACKEND.md)                         |
| Work on views, Flux UI or Tailwind                | [Frontend Architecture](FRONTEND.md)                       |
| Match the UI/UX style                             | [Design Guidelines](DESIGN.md)                             |
| Set up, deploy, roll back or restore a backup     | [Infrastructure & Deployment](INFRASTRUCTURE.md)           |
| Add a module, run tests or set up AI tooling      | [Developer & AI Workflow](WORKFLOW.md)                     |
| Follow the rules for AI-assisted changes          | [AI Agent Guidelines](AGENTS.md)                           |
| See what is planned or in progress                | [Project Roadmap & TODO](TODO.md)                          |
| Read the readiness audit and its evidence         | [Boilerplate Readiness Audit](AUDIT.md)                    |

## Quick start

```bash
composer setup    # install, .env, key, migrate, seed, bun install, bun run build
composer dev      # app server + queue listener + Vite dev server
```

For prerequisites and environment details see [Infrastructure & Deployment](INFRASTRUCTURE.md).

## Documentation rules

- Documents are written in English so both humans and AI agents can follow them.
- Keep documents short and task-oriented; link instead of duplicating.
- [TODO.md](TODO.md) tracks progress and [AUDIT.md](AUDIT.md) holds the frozen audit evidence.
  Update both when a change affects them.
- Do not create new documentation files without a real need; extend the existing ones.
