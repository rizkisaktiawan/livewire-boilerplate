<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">

<head>
    @include('partials.head')
</head>

<body class="min-h-screen bg-white dark:bg-zinc-800">
    <flux:header container class="border-b border-zinc-200 bg-zinc-50 dark:border-zinc-700 dark:bg-zinc-900">
        <flux:sidebar.toggle class="lg:hidden mr-2" icon="bars-2" inset="left" />

        <x-app-logo href="{{ route('dashboard') }}" wire:navigate />

        <flux:navbar class="-mb-px max-lg:hidden">
            <flux:navbar.item icon="layout-grid" :href="route('dashboard')" :current="request()->routeIs('dashboard')"
                wire:navigate>
                {{ __('Dashboard') }}
            </flux:navbar.item>

            @canany(['view-users', 'view-roles', 'view-departments'])
                <flux:navbar.dropdown icon="users" :label="__('Master Data')">
                    <flux:menu>
                        @can('view-users')
                            <flux:menu.item :href="route('users.index')" icon="users" wire:navigate>
                                {{ __('Users') }}
                            </flux:menu.item>
                        @endcan
                        @can('view-roles')
                            <flux:menu.item :href="route('roles.index')" icon="shield-check" wire:navigate>
                                {{ __('Roles') }}
                            </flux:menu.item>
                        @endcan
                        @can('view-departments')
                            <flux:menu.item :href="route('departments.index')" icon="building-office" wire:navigate>
                                {{ __('Departments') }}
                            </flux:menu.item>
                        @endcan
                    </flux:menu>
                </flux:navbar.dropdown>
            @endcanany
        </flux:navbar>

        <flux:spacer />

        <flux:navbar class="me-1.5 space-x-0.5 rtl:space-x-reverse py-0!">
            <flux:tooltip :content="__('Search')" position="bottom">
                <flux:navbar.item class="!h-10 [&>div>svg]:size-5" icon="magnifying-glass" href="#"
                    :label="__('Search')" />
            </flux:tooltip>
            {{-- Repository and Documentation disabled for internal project usage --}}
            {{--
                <flux:tooltip :content="__('Repository')" position="bottom">
                    <flux:navbar.item
                        class="h-10 max-lg:hidden [&>div>svg]:size-5"
                        icon="folder-git-2"
                        href="https://github.com/laravel/livewire-starter-kit"
                        target="_blank"
                        :label="__('Repository')"
                    />
                </flux:tooltip>
                <flux:tooltip :content="__('Documentation')" position="bottom">
                    <flux:navbar.item
                        class="h-10 max-lg:hidden [&>div>svg]:size-5"
                        icon="book-open-text"
                        href="https://laravel.com/docs/starter-kits#livewire"
                        target="_blank"
                        :label="__('Documentation')"
                    />
                </flux:tooltip>
                --}}
        </flux:navbar>

        <x-desktop-user-menu />
    </flux:header>

    <!-- Mobile Menu -->
    <flux:sidebar collapsible="mobile" sticky
        class="lg:hidden border-e border-zinc-200 bg-zinc-50 dark:border-zinc-700 dark:bg-zinc-900">
        <flux:sidebar.header>
            <x-app-logo :sidebar="true" href="{{ route('dashboard') }}" wire:navigate />
            <flux:sidebar.collapse
                class="in-data-flux-sidebar-on-desktop:not-in-data-flux-sidebar-collapsed-desktop:-mr-2" />
        </flux:sidebar.header>

        <flux:sidebar.nav>
            <flux:sidebar.item icon="layout-grid" :href="route('dashboard')" :current="request()->routeIs('dashboard')"
                wire:navigate>
                {{ __('Dashboard') }}
            </flux:sidebar.item>
        </flux:sidebar.nav>

        <flux:spacer />

        @canany(['view-users', 'view-roles', 'view-departments'])
            <flux:sidebar.nav>
                <flux:sidebar.group :heading="__('Master Data')">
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
                </flux:sidebar.group>
            </flux:sidebar.nav>
        @endcanany

        <flux:spacer />

        @can('view-activity-logs')
            <flux:sidebar.nav>
                <flux:sidebar.item icon="clipboard-document-list" :href="route('activity-logs')"
                    :current="request()->routeIs('activity-logs')" wire:navigate>
                    {{ __('Activity Logs') }}
                </flux:sidebar.item>
            </flux:sidebar.nav>
        @endcan

        {{--
            <flux:sidebar.nav>
                <flux:sidebar.item icon="folder-git-2" href="https://github.com/laravel/livewire-starter-kit" target="_blank">
                    {{ __('Repository') }}
                </flux:sidebar.item>
                <flux:sidebar.item icon="book-open-text" href="https://laravel.com/docs/starter-kits#livewire" target="_blank">
                    {{ __('Documentation') }}
                </flux:sidebar.item>
            </flux:sidebar.nav>
            --}}
    </flux:sidebar>

    {{ $slot }}

    @persist('toast')
        <flux:toast.group>
            <flux:toast />
        </flux:toast.group>
    @endpersist

    @fluxScripts
</body>

</html>
