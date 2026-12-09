<header
    class="sticky top-0 z-50 backdrop-blur-xl bg-white/80 dark:bg-zinc-950/80 border-b border-zinc-200/80 dark:border-zinc-800/80">
    <div class="max-w-7xl mx-auto px-6 h-16 flex items-center justify-between">
        <a href="{{ url('/') }}" class="flex items-center gap-3 group">
            <x-welcome.logo-mark />
            <div>
                <span class="font-bold text-sm tracking-tight text-zinc-900 dark:text-zinc-100 block">{{ config('app.name') }}</span>
                <span class="text-[10px] text-zinc-500 dark:text-zinc-400 block font-mono uppercase tracking-wider">Enterprise
                    Starter Kit</span>
            </div>
        </a>

        <nav class="hidden md:flex items-center gap-1 text-sm font-medium text-zinc-600 dark:text-zinc-400">
            <a href="#features"
                class="px-3 py-2 hover:text-zinc-900 dark:hover:text-zinc-100 transition">{{ __('Features') }}</a>
            <a href="#stack"
                class="px-3 py-2 hover:text-zinc-900 dark:hover:text-zinc-100 transition">{{ __('Stack') }}</a>
            <a href="https://github.com/rizkisaktiawan/livewire-boilerplate/blob/main/docs/README.md" target="_blank"
                class="px-3 py-2 hover:text-zinc-900 dark:hover:text-zinc-100 transition inline-flex items-center gap-1">
                {{ __('Docs') }}
                <flux:icon name="arrow-top-right-on-square" class="size-3.5" />
            </a>
        </nav>

        <div class="flex items-center gap-2">
            @if (app()->getLocale() === 'id')
                <flux:button href="{{ route('locale.switch', 'en') }}" variant="subtle" size="sm" title="Switch to English">
                    🇮🇩 ID
                </flux:button>
            @else
                <flux:button href="{{ route('locale.switch', 'id') }}" variant="subtle" size="sm" title="Switch to Indonesian">
                    🇬🇧 EN
                </flux:button>
            @endif

            <flux:button x-data="" x-cloak
                x-on:click="$flux.appearance = $flux.appearance === 'dark' ? 'light' : 'dark'" variant="subtle"
                size="sm" icon="sun" x-show="$flux.appearance === 'dark'" title="Switch to light mode" />
            <flux:button x-data="" x-cloak
                x-on:click="$flux.appearance = $flux.appearance === 'dark' ? 'light' : 'dark'" variant="subtle"
                size="sm" icon="moon" x-show="$flux.appearance !== 'dark'" title="Switch to dark mode" />

            @auth
                <flux:button href="{{ url('/dashboard') }}" variant="primary" size="sm" icon="home">
                    {{ __('Dashboard') }}
                </flux:button>
            @else
                <flux:button href="{{ route('login') }}" variant="primary" size="sm" icon="arrow-right">
                    {{ __('Sign In') }}
                </flux:button>
            @endauth
        </div>
    </div>
</header>
