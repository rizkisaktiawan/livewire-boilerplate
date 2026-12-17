@php
    $route = request()->route()?->getName() ?? '';

    $settingsRoutes = [
        'profile.edit' => __('Profile'),
        'security.edit' => __('Security'),
        'appearance.edit' => __('Appearance'),
        'settings.application' => __('Application'),
    ];

    $labels = [
        'dashboard' => __('Dashboard'),
        'users.index' => __('Users'),
        'roles.index' => __('Roles'),
        'departments.index' => __('Departments'),
        'business-units.index' => __('Business Units'),
        'activity-logs' => __('Activity Logs'),
        'files.index' => config('modules.files.enabled') ? __('Files') : null,
        'queue.index' => __('Queue Monitor'),
    ];

    $isSettings = array_key_exists($route, $settingsRoutes);
    $current = $isSettings ? $settingsRoutes[$route] : ($labels[$route] ?? null);
@endphp

@if ($current !== null)
    <flux:breadcrumbs class="mb-4">
        <flux:breadcrumbs.item :href="route('dashboard')" icon="home" wire:navigate />

        @if ($isSettings)
            <flux:breadcrumbs.item :href="route('profile.edit')" wire:navigate>{{ __('Settings') }}</flux:breadcrumbs.item>
        @endif

        <flux:breadcrumbs.item>{{ $current }}</flux:breadcrumbs.item>
    </flux:breadcrumbs>
@endif
