<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">

<head>
    @include('partials.head')
</head>

<body class="min-h-screen bg-white dark:bg-zinc-800">
    <flux:sidebar sticky collapsible="mobile"
        class="border-e border-zinc-200 bg-zinc-50 dark:border-zinc-700 dark:bg-zinc-900">

        <flux:sidebar.header class="flex items-center justify-between">
            <x-app-logo :sidebar="true" href="{{ route('dashboard') }}" wire:navigate />
            <div class="flex items-center gap-1.5">
                @if (app()->getLocale() === 'id')
                    <flux:button href="{{ route('locale.switch', 'en') }}" variant="subtle" size="sm"
                        title="Switch to English">
                        🇬🇧
                    </flux:button>
                @else
                    <flux:button href="{{ route('locale.switch', 'id') }}" variant="subtle" size="sm"
                        title="Switch to Indonesian">
                        🇮🇩
                    </flux:button>
                @endif
                <livewire:notifications-menu />
            </div>
            <flux:sidebar.collapse class="lg:hidden" />
        </flux:sidebar.header>

        <livewire:global-search />

        <flux:sidebar.nav>
            <flux:sidebar.item icon="home" :href="route('dashboard')" :current="request()->routeIs('dashboard')"
                wire:navigate>
                {{ __('Dashboard') }}
            </flux:sidebar.item>

            <flux:sidebar.item icon="globe-alt" :href="route('home')" :current="request()->routeIs('home')"
                wire:navigate>
                {{ __('Landing Page') }}
            </flux:sidebar.item>

            @canany(['view-users', 'view-roles', 'view-departments', 'view-business-units'])
                <flux:sidebar.group expandable heading="{{ __('Master Data') }}" class="grid"
                    :expanded="request()->routeIs('users.index', 'roles.index', 'departments.index', 'business-units.index')">
                    @can('view-users')
                        <flux:sidebar.item icon="users" :href="route('users.index')"
                            :current="request()->routeIs('users.index')" wire:navigate>
                            {{ __('Users') }}
                        </flux:sidebar.item>
                    @endcan
                    @can('view-roles')
                        <flux:sidebar.item icon="shield-check" :href="route('roles.index')"
                            :current="request()->routeIs('roles.index')" wire:navigate>
                            {{ __('Roles') }}
                        </flux:sidebar.item>
                    @endcan
                    @can('view-departments')
                        <flux:sidebar.item icon="building-office" :href="route('departments.index')"
                            :current="request()->routeIs('departments.index')" wire:navigate>
                            {{ __('Departments') }}
                        </flux:sidebar.item>
                    @endcan
                    @can('view-business-units')
                        <flux:sidebar.item icon="building-office-2" :href="route('business-units.index')"
                            :current="request()->routeIs('business-units.index')" wire:navigate>
                            {{ __('Business Units') }}
                        </flux:sidebar.item>
                    @endcan
                </flux:sidebar.group>
            @endcanany
        </flux:sidebar.nav>

        <flux:spacer />

        <flux:sidebar.nav>
            @if (config('modules.files.enabled'))
                @can('manage-files')
                    <flux:sidebar.item icon="folder" :href="route('files.index')"
                        :current="request()->routeIs('files.index')" wire:navigate>
                        {{ __('Files') }}
                    </flux:sidebar.item>
                @endcan
            @endif
            @can('view-activity-logs')
                <flux:sidebar.item icon="clipboard-document-list" :href="route('activity-logs')"
                    :current="request()->routeIs('activity-logs')" wire:navigate>
                    {{ __('Activity Logs') }}
                </flux:sidebar.item>
            @endcan
            @can('manage-queue')
                <flux:sidebar.item icon="queue-list" :href="route('queue.index')"
                    :current="request()->routeIs('queue.index')" wire:navigate>
                    {{ __('Queue Monitor') }}
                </flux:sidebar.item>
            @endcan
        </flux:sidebar.nav>

        <x-desktop-user-menu class="hidden lg:block" :name="auth()->user()->name" />
    </flux:sidebar>

    <!-- Mobile User Menu -->
    <flux:header class="lg:hidden">
        <flux:sidebar.toggle class="lg:hidden" icon="bars-2" inset="left" />

        <div class="ms-auto flex items-center gap-1">
            <button type="button" @click="$dispatch('open-global-search')"
                class="p-2 text-zinc-500 hover:text-zinc-700 dark:text-zinc-400 dark:hover:text-zinc-200"
                title="{{ __('Quick search...') }}">
                <flux:icon icon="magnifying-glass" variant="micro" class="size-5" />
            </button>
            <livewire:notifications-menu />
        </div>

        <flux:dropdown position="top" align="end">
            <flux:profile :initials="auth()->user()->initials()" icon-trailing="chevron-down" />

            <flux:menu>
                <flux:menu.radio.group>
                    <div class="p-0 text-sm font-normal">
                        <div class="flex items-center gap-2 px-1 py-1.5 text-start text-sm">
                            <flux:avatar :name="auth()->user()->name" :initials="auth()->user()->initials()" />

                            <div class="grid flex-1 text-start text-sm leading-tight">
                                <flux:heading class="truncate">{{ auth()->user()->name }}</flux:heading>
                                <flux:text class="truncate">{{ auth()->user()->email }} |
                                    {{ auth()->user()->roles->pluck('name')->join(', ') ?: __('User') }}</flux:text>
                            </div>
                        </div>
                    </div>
                </flux:menu.radio.group>

                <flux:menu.separator />

                <div class="px-2 py-1.5">
                    <flux:field variant="inline" class="cursor-pointer">
                        <flux:label class="text-xs text-zinc-700 dark:text-zinc-300 select-none">{{ __('Dark Mode') }}
                        </flux:label>
                        <flux:switch x-data x-model="$flux.dark" />
                    </flux:field>
                </div>

                <flux:menu.separator />

                <flux:menu.radio.group>
                    <flux:menu.item :href="route('profile.edit')" icon="cog" wire:navigate>
                        {{ __('Settings') }}
                    </flux:menu.item>
                </flux:menu.radio.group>

                <flux:menu.separator />

                <flux:modal.trigger name="confirm-logout">
                    <flux:menu.item as="button" type="button" icon="arrow-right-start-on-rectangle"
                        class="w-full cursor-pointer" data-test="logout-button">
                        {{ __('Log out') }}
                    </flux:menu.item>
                </flux:modal.trigger>
            </flux:menu>
        </flux:dropdown>
    </flux:header>

    {{ $slot }}

    <x-logout-confirm />

    @persist('toast')
        <flux:toast.group position="top-right">
            <flux:toast />
        </flux:toast.group>
    @endpersist

    @fluxScripts
</body>

</html>
