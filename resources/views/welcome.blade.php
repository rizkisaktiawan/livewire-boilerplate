<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full scroll-smooth">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name') }} — Enterprise Starter Kit</title>
    <meta name="description" content="Production-ready Laravel starter kit with Livewire, Flux UI, RBAC, audit trails, 2FA, and passkeys.">

    <link rel="icon" href="/favicon.ico" sizes="any">
    <link rel="icon" href="/favicon.svg" type="image/svg+xml">

    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @php($cspNonce = \Illuminate\Support\Facades\Vite::cspNonce())
    @fluxAppearance(['nonce' => $cspNonce])
</head>

<body
    class="h-full bg-zinc-50 dark:bg-zinc-950 text-zinc-900 dark:text-zinc-100 flex flex-col font-sans antialiased selection:bg-rose-500 selection:text-white">
    <!-- Sticky Glass Header -->
    <header
        class="sticky top-0 z-50 backdrop-blur-xl bg-white/80 dark:bg-zinc-950/80 border-b border-zinc-200/80 dark:border-zinc-800/80">
        <div class="max-w-7xl mx-auto px-6 h-16 flex items-center justify-between">
            <a href="{{ url('/') }}" class="flex items-center gap-3 group">
                <div
                    class="size-9 rounded-xl bg-gradient-to-tr from-rose-600 to-rose-500 text-white flex items-center justify-center font-bold text-base shadow-lg shadow-rose-500/20 group-hover:shadow-rose-500/30 transition">
                    {{ \Illuminate\Support\Str::of(config('app.name'))->explode(' ')->map(fn ($word) => \Illuminate\Support\Str::substr($word, 0, 1))->take(2)->implode('') }}
                </div>
                <div>
                    <span class="font-bold text-sm tracking-tight text-zinc-900 dark:text-zinc-100 block">{{ config('app.name') }}</span>
                    <span class="text-[10px] text-zinc-500 dark:text-zinc-400 block font-mono uppercase tracking-wider">Enterprise Starter Kit</span>
                </div>
            </a>

            <nav class="hidden md:flex items-center gap-1 text-sm font-medium text-zinc-600 dark:text-zinc-400">
                <a href="#features" class="px-3 py-2 hover:text-zinc-900 dark:hover:text-zinc-100 transition">{{ __('Features') }}</a>
                <a href="#stack" class="px-3 py-2 hover:text-zinc-900 dark:hover:text-zinc-100 transition">{{ __('Stack') }}</a>
                <a href="https://github.com/rizkisaktiawan/livewire-boilerplate/blob/main/docs/README.md" target="_blank" class="px-3 py-2 hover:text-zinc-900 dark:hover:text-zinc-100 transition inline-flex items-center gap-1">
                    {{ __('Docs') }}
                    <flux:icon name="arrow-top-right-on-square" class="size-3.5" />
                </a>
            </nav>

            <div class="flex items-center gap-2">
                <flux:button x-data="" x-cloak x-on:click="$flux.appearance = $flux.appearance === 'dark' ? 'light' : 'dark'" variant="subtle" size="sm" icon="sun" x-show="$flux.appearance === 'dark'" title="Switch to light mode" />
                <flux:button x-data="" x-cloak x-on:click="$flux.appearance = $flux.appearance === 'dark' ? 'light' : 'dark'" variant="subtle" size="sm" icon="moon" x-show="$flux.appearance !== 'dark'" title="Switch to dark mode" />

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

    <main class="flex-1">
        <!-- Hero Section -->
        <section class="relative overflow-hidden">
            <div class="absolute inset-0 -z-10">
                <div class="absolute top-0 left-1/2 -translate-x-1/2 w-[800px] h-[500px] bg-rose-500/10 rounded-full blur-3xl opacity-60"></div>
                <div class="absolute bottom-0 right-0 w-[600px] h-[400px] bg-indigo-500/10 rounded-full blur-3xl opacity-50"></div>
            </div>

            <div class="max-w-7xl mx-auto px-6 py-24 sm:py-32">
                <div class="text-center max-w-4xl mx-auto space-y-8">
                    <div
                        class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-rose-500/10 text-rose-600 dark:text-rose-400 text-xs font-semibold border border-rose-500/20 shadow-xs">
                        <span class="size-2 rounded-full bg-rose-500 animate-pulse"></span>
                        <span>{{ __('Production Ready') }}</span>
                        <span class="text-zinc-300 dark:text-zinc-700">•</span>
                        <span>{{ __('Livewire + Flux UI') }}</span>
                    </div>

                    <h1 class="text-4xl sm:text-6xl lg:text-7xl font-extrabold tracking-tight text-zinc-900 dark:text-white leading-[1.05]">
                        {{ __('Ship Enterprise Apps') }}<br class="hidden sm:inline">
                        <span class="bg-gradient-to-r from-rose-600 via-rose-500 to-amber-500 bg-clip-text text-transparent">{{ __('Without the Boilerplate') }}</span>
                    </h1>

                    <p class="text-lg sm:text-xl text-zinc-600 dark:text-zinc-400 max-w-2xl mx-auto leading-relaxed">
                        {{ __('A fully-equipped Laravel starter kit with reactive Livewire components, role-based access control, complete audit trails, and modern security out of the box.') }}
                    </p>

                    <div class="flex flex-wrap items-center justify-center gap-4">
                        @auth
                            <flux:button href="{{ url('/dashboard') }}" variant="primary" icon="home">
                                {{ __('Go to Dashboard') }}
                            </flux:button>
                        @else
                            <flux:button href="{{ route('login') }}" variant="primary" icon="arrow-right">
                                {{ __('Start Building') }}
                            </flux:button>
                        @endauth
                        <flux:button href="https://github.com/rizkisaktiawan/livewire-boilerplate" target="_blank" variant="outline">
                            <span class="flex items-center gap-2">
                                <svg class="size-4" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path fill-rule="evenodd" d="M12 2C6.477 2 2 6.484 2 12.017c0 4.425 2.865 8.18 6.839 9.504.5.092.682-.217.682-.483 0-.237-.008-.868-.013-1.703-2.782.605-3.369-1.343-3.369-1.343-.454-1.158-1.11-1.466-1.11-1.466-.908-.62.069-.608.069-.608 1.003.07 1.531 1.032 1.531 1.032.892 1.53 2.341 1.088 2.91.832.092-.647.35-1.088.636-1.338-2.22-.253-4.555-1.113-4.555-4.951 0-1.093.39-1.988 1.029-2.688-.103-.253-.446-1.272.098-2.65 0 0 .84-.27 2.75 1.026A9.564 9.564 0 0112 6.844c.85.004 1.705.115 2.504.337 1.909-1.296 2.747-1.027 2.747-1.027.546 1.379.202 2.398.1 2.651.64.7 1.028 1.595 1.028 2.688 0 3.848-2.339 4.695-4.566 4.943.359.309.678.92.678 1.855 0 1.338-.012 2.419-.012 2.747 0 .268.18.58.688.482A10.019 10.019 0 0022 12.017C22 6.484 17.522 2 12 2z" clip-rule="evenodd"></path></svg>
                                {{ __('View on GitHub') }}
                            </span>
                        </flux:button>
                    </div>
                </div>
            </div>
        </section>

        <!-- Trust / Stats Bar -->
        <section class="border-y border-zinc-200 dark:border-zinc-800 bg-white dark:bg-zinc-900/50">
            <div class="max-w-7xl mx-auto px-6 py-10">
                <div class="grid grid-cols-2 md:grid-cols-4 gap-8 text-center">
                    <div class="space-y-1">
                        <div class="text-3xl font-bold text-zinc-900 dark:text-white">125+</div>
                        <div class="text-xs text-zinc-500 dark:text-zinc-400 uppercase tracking-wider">{{ __('Tests Passing') }}</div>
                    </div>
                    <div class="space-y-1">
                        <div class="text-3xl font-bold text-zinc-900 dark:text-white">0</div>
                        <div class="text-xs text-zinc-500 dark:text-zinc-400 uppercase tracking-wider">{{ __('Known N+1 Issues') }}</div>
                    </div>
                    <div class="space-y-1">
                        <div class="text-3xl font-bold text-zinc-900 dark:text-white">6+</div>
                        <div class="text-xs text-zinc-500 dark:text-zinc-400 uppercase tracking-wider">{{ __('Core Modules') }}</div>
                    </div>
                    <div class="space-y-1">
                        <div class="text-3xl font-bold text-zinc-900 dark:text-white">100%</div>
                        <div class="text-xs text-zinc-500 dark:text-zinc-400 uppercase tracking-wider">{{ __('Pint Compliant') }}</div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Enterprise Feature Matrix -->
        <section id="features" class="py-24 scroll-mt-20">
            <div class="max-w-7xl mx-auto px-6 space-y-16">
                <div class="text-center max-w-2xl mx-auto space-y-4">
                    <h2 class="text-3xl sm:text-4xl font-bold tracking-tight text-zinc-900 dark:text-white">{{ __('Everything You Need to Launch') }}</h2>
                    <p class="text-zinc-600 dark:text-zinc-400">{{ __('From authentication to audit trails, every critical enterprise feature is pre-built, tested, and ready to customize.') }}</p>
                </div>

                <div
                    class="rounded-2xl bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 shadow-xl shadow-zinc-950/5 overflow-hidden">
                    <div
                        class="px-6 py-4 border-b border-zinc-200 dark:border-zinc-800 flex items-center justify-between bg-zinc-50/70 dark:bg-zinc-900/80">
                        <div class="flex items-center gap-2">
                            <span class="size-2 rounded-full bg-emerald-500"></span>
                            <span class="text-xs font-semibold text-zinc-700 dark:text-zinc-300 uppercase tracking-wider">{{ __('Enterprise Feature Matrix') }}</span>
                        </div>
                        <span
                            class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-md text-[11px] font-medium bg-zinc-200/60 dark:bg-zinc-800 text-zinc-600 dark:text-zinc-400">
                            Laravel {{ Illuminate\Foundation\Application::VERSION }}
                        </span>
                    </div>
                    <div
                        class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 divide-y lg:divide-y-0 lg:divide-x divide-zinc-200 dark:divide-zinc-800 text-xs">
                        <div class="p-6 space-y-3">
                            <div class="flex items-center gap-2 text-rose-600 dark:text-rose-400 font-bold text-sm">
                                <flux:icon name="users" class="size-4" />
                                <span>{{ __('RBAC & Users') }}</span>
                            </div>
                            <p class="text-zinc-500 dark:text-zinc-400 text-[11px] leading-relaxed">{{ __('Granular access control via Spatie Permission, bulk actions, soft deletes, and CSV import/export.') }}</p>
                        </div>
                        <div class="p-6 space-y-3">
                            <div class="flex items-center gap-2 text-rose-600 dark:text-rose-400 font-bold text-sm">
                                <flux:icon name="clipboard-document-list" class="size-4" />
                                <span>{{ __('Audit Trails') }}</span>
                            </div>
                            <p class="text-zinc-500 dark:text-zinc-400 text-[11px] leading-relaxed">{{ __('Track every user action, IP address, and system event with searchable logs and exportable reports.') }}</p>
                        </div>
                        <div class="p-6 space-y-3">
                            <div class="flex items-center gap-2 text-rose-600 dark:text-rose-400 font-bold text-sm">
                                <flux:icon name="building-office-2" class="size-4" />
                                <span>{{ __('Departments') }}</span>
                            </div>
                            <p class="text-zinc-500 dark:text-zinc-400 text-[11px] leading-relaxed">{{ __('Organize users into departments and hierarchies with clean management interfaces.') }}</p>
                        </div>
                        <div class="p-6 space-y-3">
                            <div class="flex items-center gap-2 text-rose-600 dark:text-rose-400 font-bold text-sm">
                                <flux:icon name="shield-check" class="size-4" />
                                <span>{{ __('Zero Trust Security') }}</span>
                            </div>
                            <p class="text-zinc-500 dark:text-zinc-400 text-[11px] leading-relaxed">{{ __('Fortify-powered auth with TOTP 2FA, password confirmation, and WebAuthn biometric passkeys.') }}</p>
                        </div>
                    </div>
                </div>

                <!-- Detailed Feature Cards -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    <div
                        class="p-6 rounded-2xl bg-white dark:bg-zinc-900 border border-zinc-200/80 dark:border-zinc-800/80 hover:border-rose-500/40 hover:shadow-lg hover:shadow-rose-500/5 transition group">
                        <div
                            class="size-10 rounded-xl bg-rose-500/10 text-rose-600 dark:text-rose-400 flex items-center justify-center mb-4 group-hover:scale-110 transition-transform">
                            <flux:icon name="bolt" class="size-5" />
                        </div>
                        <h3 class="font-semibold text-base mb-2 text-zinc-900 dark:text-white">{{ __('Livewire 4 & Flux UI') }}</h3>
                        <p class="text-xs text-zinc-600 dark:text-zinc-400 leading-relaxed">{{ __('Reactive full-stack components without SPA complexity. Styled with Tailwind CSS and polished Flux primitives.') }}</p>
                    </div>

                    <div
                        class="p-6 rounded-2xl bg-white dark:bg-zinc-900 border border-zinc-200/80 dark:border-zinc-800/80 hover:border-rose-500/40 hover:shadow-lg hover:shadow-rose-500/5 transition group">
                        <div
                            class="size-10 rounded-xl bg-rose-500/10 text-rose-600 dark:text-rose-400 flex items-center justify-center mb-4 group-hover:scale-110 transition-transform">
                            <flux:icon name="magnifying-glass" class="size-5" />
                        </div>
                        <h3 class="font-semibold text-base mb-2 text-zinc-900 dark:text-white">{{ __('Global Quick Search') }}</h3>
                        <p class="text-xs text-zinc-600 dark:text-zinc-400 leading-relaxed">{{ __('Instantly find users, roles, and departments across the admin panel with a keyboard-driven modal search.') }}</p>
                    </div>

                    <div
                        class="p-6 rounded-2xl bg-white dark:bg-zinc-900 border border-zinc-200/80 dark:border-zinc-800/80 hover:border-rose-500/40 hover:shadow-lg hover:shadow-rose-500/5 transition group">
                        <div
                            class="size-10 rounded-xl bg-rose-500/10 text-rose-600 dark:text-rose-400 flex items-center justify-center mb-4 group-hover:scale-110 transition-transform">
                            <flux:icon name="shield-check" class="size-5" />
                        </div>
                        <h3 class="font-semibold text-base mb-2 text-zinc-900 dark:text-white">{{ __('Advanced Security') }}</h3>
                        <p class="text-xs text-zinc-600 dark:text-zinc-400 leading-relaxed">{{ __('Enterprise-grade protection with two-factor authentication, password confirmation, and biometric passkeys.') }}</p>
                    </div>

                    <div
                        class="p-6 rounded-2xl bg-white dark:bg-zinc-900 border border-zinc-200/80 dark:border-zinc-800/80 hover:border-rose-500/40 hover:shadow-lg hover:shadow-rose-500/5 transition group">
                        <div
                            class="size-10 rounded-xl bg-rose-500/10 text-rose-600 dark:text-rose-400 flex items-center justify-center mb-4 group-hover:scale-110 transition-transform">
                            <flux:icon name="user-group" class="size-5" />
                        </div>
                        <h3 class="font-semibold text-base mb-2 text-zinc-900 dark:text-white">{{ __('User & Role Management') }}</h3>
                        <p class="text-xs text-zinc-600 dark:text-zinc-400 leading-relaxed">{{ __('Complete CRUD for users and roles, bulk actions, soft deletes, and granular permission assignment.') }}</p>
                    </div>

                    <div
                        class="p-6 rounded-2xl bg-white dark:bg-zinc-900 border border-zinc-200/80 dark:border-zinc-800/80 hover:border-rose-500/40 hover:shadow-lg hover:shadow-rose-500/5 transition group">
                        <div
                            class="size-10 rounded-xl bg-rose-500/10 text-rose-600 dark:text-rose-400 flex items-center justify-center mb-4 group-hover:scale-110 transition-transform">
                            <flux:icon name="beaker" class="size-5" />
                        </div>
                        <h3 class="font-semibold text-base mb-2 text-zinc-900 dark:text-white">{{ __('Tested & Typed') }}</h3>
                        <p class="text-xs text-zinc-600 dark:text-zinc-400 leading-relaxed">{{ __('Pest PHP test suite, Larastan static analysis, and Laravel Pint formatting keep the codebase production-ready.') }}</p>
                    </div>

                    <div
                        class="p-6 rounded-2xl bg-white dark:bg-zinc-900 border border-zinc-200/80 dark:border-zinc-800/80 hover:border-rose-500/40 hover:shadow-lg hover:shadow-rose-500/5 transition group">
                        <div
                            class="size-10 rounded-xl bg-rose-500/10 text-rose-600 dark:text-rose-400 flex items-center justify-center mb-4 group-hover:scale-110 transition-transform">
                            <flux:icon name="cpu-chip" class="size-5" />
                        </div>
                        <h3 class="font-semibold text-base mb-2 text-zinc-900 dark:text-white">{{ __('AI-Ready Workflow') }}</h3>
                        <p class="text-xs text-zinc-600 dark:text-zinc-400 leading-relaxed">{{ __('Structured documentation, MCP integration, and agent rules make collaboration with AI assistants seamless.') }}</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Tech Stack Section -->
        <section id="stack" class="py-24 border-y border-zinc-200 dark:border-zinc-800 bg-zinc-50 dark:bg-zinc-900/30 scroll-mt-20">
            <div class="max-w-7xl mx-auto px-6">
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">
                    <div class="space-y-6">
                        <h2 class="text-3xl sm:text-4xl font-bold tracking-tight text-zinc-900 dark:text-white">{{ __('Built on a Battle-Tested Stack') }}</h2>
                        <p class="text-zinc-600 dark:text-zinc-400 leading-relaxed">
                            {{ __('No reinventing the wheel. The boilerplate combines the best Laravel ecosystem packages so you can focus on business logic instead of infrastructure.') }}
                        </p>

                        <ul class="space-y-3">
                            @foreach ([
                                __('Laravel Framework with Fortify for auth scaffolding'),
                                __('Livewire for reactive components without JavaScript bundles'),
                                __('Flux UI for accessible, Tailwind-native components'),
                                __('Spatie Permission & Activity Log for RBAC and audit trails'),
                                __('Laravel Pint, Pest PHP, and Larastan for code quality'),
                            ] as $item)
                                <li class="flex items-start gap-3 text-sm text-zinc-700 dark:text-zinc-300">
                                    <flux:icon name="check-circle" class="size-5 text-emerald-600 dark:text-emerald-400 shrink-0 mt-0.5" />
                                    <span>{{ $item }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </div>

                    <div class="rounded-2xl bg-zinc-900 dark:bg-black border border-zinc-800 shadow-2xl overflow-hidden">
                        <div class="flex items-center gap-2 px-4 py-3 border-b border-zinc-800 bg-zinc-950">
                            <span class="size-3 rounded-full bg-red-500"></span>
                            <span class="size-3 rounded-full bg-amber-500"></span>
                            <span class="size-3 rounded-full bg-emerald-500"></span>
                            <span class="ml-2 text-[11px] text-zinc-500 font-mono">terminal</span>
                        </div>
                        <div class="p-6 font-mono text-xs sm:text-sm leading-relaxed overflow-x-auto">
                            <div class="text-zinc-500"># Clone the repository</div>
                            <div class="text-zinc-300">git clone https://github.com/rizkisaktiawan/livewire-boilerplate.git</div>
                            <div class="text-zinc-300">cd livewire-boilerplate</div>
                            <div class="mt-3 text-zinc-500"># Install dependencies and configure</div>
                            <div class="text-zinc-300">composer install && npm install</div>
                            <div class="text-zinc-300">cp .env.example .env && php artisan key:generate</div>
                            <div class="mt-3 text-zinc-500"># Run migrations and start development</div>
                            <div class="text-zinc-300">php artisan migrate --seed</div>
                            <div class="text-zinc-300">npm run dev</div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- CTA Section -->
        <section class="py-24">
            <div class="max-w-5xl mx-auto px-6">
                <div
                    class="relative rounded-3xl bg-gradient-to-br from-rose-600 to-rose-500 text-white p-10 sm:p-16 text-center overflow-hidden shadow-2xl shadow-rose-500/20">
                    <div class="absolute inset-0 opacity-10">
                        <div class="absolute -top-24 -right-24 size-64 bg-white rounded-full blur-3xl"></div>
                        <div class="absolute -bottom-24 -left-24 size-64 bg-white rounded-full blur-3xl"></div>
                    </div>

                    <div class="relative space-y-6">
                        <h2 class="text-3xl sm:text-4xl font-bold tracking-tight">{{ __('Ready to Ship Faster?') }}</h2>
                        <p class="text-rose-100 max-w-xl mx-auto leading-relaxed">{{ __('Stop rebuilding auth, RBAC, and admin panels. Start with a foundation that is secure, tested, and designed to scale.') }}</p>
                        <div class="flex flex-wrap items-center justify-center gap-4">
                            @auth
                                <flux:button href="{{ url('/dashboard') }}" variant="outline" class="border-white text-white hover:bg-white hover:text-rose-600" icon="home">
                                    {{ __('Open Dashboard') }}
                                </flux:button>
                            @else
                                <flux:button href="{{ route('login') }}" variant="outline" class="border-white text-white hover:bg-white hover:text-rose-600" icon="arrow-right">
                                    {{ __('Get Started Now') }}
                                </flux:button>
                            @endauth
                            <flux:button href="https://github.com/rizkisaktiawan/livewire-boilerplate/blob/main/docs/README.md" target="_blank" variant="outline" class="border-white/40 text-white hover:bg-white/10">
                                {{ __('Read the Docs') }}
                            </flux:button>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <!-- Footer -->
    <footer
        class="w-full border-t border-zinc-200/80 dark:border-zinc-800/80 bg-white dark:bg-zinc-900/50">
        <div class="max-w-7xl mx-auto px-6 py-10 flex flex-col md:flex-row items-center justify-between gap-6">
            <div class="flex items-center gap-3">
                <div class="size-7 rounded-lg bg-gradient-to-tr from-rose-600 to-rose-500 text-white flex items-center justify-center font-bold text-xs">LB</div>
                <span class="text-xs text-zinc-500">&copy; {{ date('Y') }} {{ config('app.name') }}. {{ __('All rights reserved.') }}</span>
            </div>
            <div class="flex flex-wrap items-center justify-center gap-6 text-xs text-zinc-500">
                <a href="https://github.com/rizkisaktiawan/livewire-boilerplate/blob/main/docs/PRD.md" target="_blank" class="hover:text-zinc-900 dark:hover:text-zinc-100 transition">{{ __('PRD') }}</a>
                <a href="https://github.com/rizkisaktiawan/livewire-boilerplate/blob/main/docs/ARCHITECTURE.md" target="_blank" class="hover:text-zinc-900 dark:hover:text-zinc-100 transition">{{ __('Architecture') }}</a>
                <a href="https://github.com/rizkisaktiawan/livewire-boilerplate/blob/main/docs/WORKFLOW.md" target="_blank" class="hover:text-zinc-900 dark:hover:text-zinc-100 transition">{{ __('Workflow') }}</a>
                <a href="https://github.com/rizkisaktiawan/livewire-boilerplate/blob/main/docs/AGENTS.md" target="_blank" class="hover:text-zinc-900 dark:hover:text-zinc-100 transition">{{ __('AI Guidelines') }}</a>
            </div>
        </div>
    </footer>

    @fluxScripts
</body>

</html>
