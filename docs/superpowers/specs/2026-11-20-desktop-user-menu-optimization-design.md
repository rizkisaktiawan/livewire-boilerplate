# Desktop User Menu UI/UX Optimization Design

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:writing-plans to create implementation plans.

## Intent and Why

The sidebar user menu button (`resources/views/components/desktop-user-menu.blade.php`) handles user identity display, dark mode toggling, settings navigation, and logout. Optimizing its UI/UX enhances visual polish, interaction feedback (hover, active, focus states), responsive spacing, and accessibility across light and dark themes.

## Goals

1. **Refined Trigger Interaction**: Improve click/hover target padding, smooth color transitions, and explicit keyboard focus rings.
2. **Visual Hierarchy & Typography**: Enhance contrast, text truncation, and alignment of avatar, user name, role badge, and the dropdown chevron icon.
3. **Menu Polish**: Refine internal padding and separation inside `<flux:menu>` for an elevated dropdown experience.

## Non-Goals

- Changing authentication logic or routing.
- Introducing Pro-only Flux components (sticking to free edition `<flux:dropdown>`, `<flux:menu>`, `<flux:avatar>`, etc.).

## Approaches Considered

1. **Minimalist Refinement (Recommended)**: Polish existing custom trigger and menu layout with improved Tailwind utility classes, smoother transitions, better focus states, and cleaner spacing.
2. **Component-Driven Replacement**: Rebuild using `<flux:profile>` component. (Trade-off: `<flux:profile>` has fixed layout structures that make custom role subtitle placement less flexible than our custom trigger layout).

**Chosen Approach**: Approach 1 (Minimalist Refinement), as it preserves exact layout requirements while delivering superior polish and interactivity.
