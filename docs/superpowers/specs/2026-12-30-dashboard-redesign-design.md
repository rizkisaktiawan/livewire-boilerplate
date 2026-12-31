# Dashboard redesign (Flux-native, alive & informative)

## Intent

The dashboard currently looks flat ("hambar") and gives little context. Rebuild it so it
feels alive and informative while staying Flux-free native, with no AI-slop styling.

## Goals

- Every card, table, badge, progress bar uses Flux (free edition) components.
- More useful context per metric: period delta, active users, activity trend.
- Consistent visual language: zinc base, one accent (indigo), a small set of semantic
  icon tile colors, no gradients/glow/emoji/marketing copy.
- All copy in `__()` with `lang/en.json` + `lang/id.json` entries.

## Non-goals

- No new dependencies, no JS chart library, no permission or schema changes.
- No new database tables.

## Chosen approach (A)

1. `App\Actions\Reports\BuildDashboardReport`
   - Add `activityChart` (activity logs per day in range) and `activeUsersCount`
     (`is_active = true`), plus `totalUsersCount` context already available.
   - Keep existing keys used by export and tests.
2. `resources/views/dashboard.blade.php`
   - KPI row uses `flux:card` with colored icon tile, big value, delta/context badge.
   - Chart card: tabs "User Registrations" and "Activity Log" (replaces duplicate
     Department Shares tab). Uses existing bar rendering, accent via theme classes.
   - Recent activity: `flux:table` with user avatar, action badge, relative time.
   - Action breakdown + department summary: `flux:card`, `flux:progress` or slim bar,
     consistent spacing.
3. `resources/views/dashboard/widgets/system-status.blade.php`
   - Replace gradient banner with `flux:callout` (icon, "System Status: Operational",
     compact metadata: PHP version, DB connected, date). Keeps existing test string.
4. Shared sub-components in `resources/views/components/dashboard/` updated in place
   (`kpi-card`, `analytics-chart`, `recent-activity`, `action-breakdown`,
   `department-summary`, `header`).

## Styling rules (anti AI-slop)

- No gradient text, no glassmorphism, no emoji, no decorative copy.
- One accent color; semantic colors only for status/delta.
- Numbers and labels aligned; consistent `flux:card` padding and `flux:separator`.
- Empty states keep short plain text + icon, translated.

## Testing & verification

- Extend `tests/Feature/DashboardTest.php` for active users metric, activity trend
  presence, and date-range behavior.
- `composer ci:check` (Pint, PHPStan level 8, Pest), then curl the dashboard HTML.
