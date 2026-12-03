# UI/UX Design Guidelines — Laravel Livewire Boilerplate

## 1. Design Philosophy: Anti-"AI Slop" Manifesto

The interface must stay professional, fast and usable in data-dense enterprise environments.
All components must avoid "AI slop" patterns.

### Forbidden patterns

- **Gratuitous gradients**: no random purple-to-pink gradient text, glowing background halos
  or flashy color morphs without a functional meaning.
- **Meaningless floating cards**: no glassmorphism or 3D tilt effects that hinder data scanning.
- **Decorative clutter**: no floating blobs, meaningless star ratings or stock AI iconography
  without a navigational or informational purpose.
- **Rainbow badges**: status colors must follow semantic rules (green = success/active,
  red = danger/error, yellow = warning, zinc = neutral).
- **Excessive whitespace**: avoid over-padded layouts that force extra scrolling in dashboards.

### Encouraged patterns

- **High information density**: clean tables, crisp borders, compact padding, immediate
  scannability (in the spirit of Linear, Stripe and Vercel).
- **Monochrome neutral foundation**: zinc/slate surfaces (`bg-zinc-50 dark:bg-zinc-900`) with
  subtle borders (`border-zinc-200 dark:border-zinc-800`).
- **Purposeful interaction**: every button, input and modal must have a clear reason to exist.

## 2. Typography & Colors

- **Font**: the project font stack with crisp antialiasing (`antialiased`).
- **Palette**: Tailwind v4 zinc/slate neutrals with one intentional brand accent.
- **Dark mode**: supported through Flux UI theming and the appearance settings, without a
  flash of unstyled content.

## 3. Component Standards

- **Flux primitives**: use `<flux:button>`, `<flux:input>`, `<flux:select>`, `<flux:modal>`,
  `<flux:dropdown>`, `<flux:table>` instead of custom markup where a component exists.
- **Data tables**: wrapped in clean container cards with sticky headers, pagination and clear
  item counts; shared toolbar, bulk-action and empty-state components live in
  `resources/views/components/modules/`.
- **Forms**: label, error and required markers come from Flux field components; validation
  messages are shown next to the field.
- **Feedback**: use `session()->flash()` + `<x-modules.flash />` for success/error messages.
- **Accessibility**: keep visible focus states, `aria-label` on icon-only controls and
  keyboard-operable menus (Flux provides these by default).
