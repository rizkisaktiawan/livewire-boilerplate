# UI/UX Design Guidelines — Laravel Livewire Boilerplate

## 1. Design Philosophy: Anti-"AI Slop" Manifesto

To ensure the user interface remains professional, high-performance, and genuinely usable for enterprise environments, **all components must strictly avoid "AI Slop" patterns**.

### 🚫 Forbidden Patterns (AI Slop to Reject)

- **Gratuitous Gradients**: No random purple-to-pink gradient text, glowing ambient background halos, or flashy color morphs without functional meaning.
- **Meaningless Floating Cards**: No excessive glassmorphism or floating cards with random 3D tilt effects that hinder data scanning.
- **Decorative Clutter**: No floating decorative blobs, meaningless star ratings, or stock AI iconography that serves no navigational or informational purpose.
- **Rainbow Badges**: No chaotic, random-colored pill badges for every status; colors must strictly follow semantic rules (Green = Success/Active, Red = Danger/Error, Yellow = Warning, Zinc = Neutral).
- **Excessive Whitespace**: Avoid empty, overly-padded layouts that force excessive scrolling in data-dense enterprise dashboards.

### ✅ Encouraged Patterns (Clean Enterprise Standard)

- **High Information Density**: Clean tables, crisp borders, compact padding, and immediate scannability (inspired by Linear, Stripe, and Vercel design systems).
- **Monochrome Neutral Foundation**: Clean zinc/slate surfaces (`bg-zinc-50 dark:bg-zinc-900`) with subtle borders (`border-zinc-200 dark:border-zinc-800`).
- **Purposeful Interaction**: Every button, input, and modal must have a clear, functional reason to exist.

---

## 2. Typography & Colors

- **Font Family**: Inter / system sans-serif stack with crisp antialiasing (`antialiased`).
- **Color Palette**: Tailwind v4 zinc/slate neutrals paired with a singular intentional brand accent (e.g., red or indigo).
- **Dark Mode**: Fully supported natively via Flux UI theme switching and appearance settings without jarring flash of unstyled content (FOUC).

---

## 3. Component Standards

- **Livewire Flux Primitives**: All interactive elements (buttons, inputs, dropdowns, modals) must utilize **Livewire Flux** components (`<flux:button>`, `<flux:input>`, `<flux:modal>`, etc.) to maintain visual and functional consistency.
- **Data Tables**: Encapsulated in clean container cards with sticky headers, pagination, and clear item counts.
