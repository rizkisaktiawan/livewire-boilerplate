<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full scroll-smooth">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Laravel Livewire Boilerplate | Enterprise Starter Kit</title>

    <link rel="icon" href="/favicon.ico" sizes="any">
    <link rel="icon" href="/favicon.svg" type="image/svg+xml">

    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @php($cspNonce = \Illuminate\Support\Facades\Vite::cspNonce())
    @fluxAppearance(['nonce' => $cspNonce])
</head>

<body
    class="h-full bg-zinc-50 dark:bg-zinc-950 text-zinc-900 dark:text-zinc-100 flex flex-col justify-between font-sans antialiased selection:bg-rose-500 selection:text-white">
    <!-- Sticky Glass Header -->
    <header
        class="sticky top-0 z-50 backdrop-blur-md bg-white/80 dark:bg-zinc-950/80 border-b border-zinc-200/80 dark:border-zinc-800/80 transition-colors">
        <div class="max-w-7xl mx-auto px-6 h-16 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <div
                    class="size-9 rounded-xl bg-gradient-to-tr from-rose-600 to-rose-500 text-white flex items-center justify-center font-bold text-base shadow-md shadow-rose-500/20">
                    LB
                </div>
                <div>
                    <span class="font-bold text-sm tracking-tight text-zinc-900 dark:text-zinc-100 block">Laravel
                        Livewire Boilerplate</span>
                    <span
                        class="text-[10px] text-zinc-500 dark:text-zinc-400 block font-mono uppercase tracking-wider">Enterprise
                        Starter Kit</span>
                </div>
            </div>

            <nav class="flex items-center gap-3">
                <!-- Theme Toggle -->
                <flux:button x-data=""
                    x-on:click="$flux.appearance = $flux.appearance === 'dark' ? 'light' : 'dark'" variant="subtle"
                    size="sm" icon="sun" x-show="$flux.appearance === 'dark'" title="Switch to light mode" />
                <flux:button x-data=""
                    x-on:click="$flux.appearance = $flux.appearance === 'dark' ? 'light' : 'dark'" variant="subtle"
                    size="sm" icon="moon" x-show="$flux.appearance !== 'dark'" title="Switch to dark mode" />

                @auth
                    <flux:button href="{{ url('/dashboard') }}" variant="primary" size="sm" icon="home">
                        {{ __('Dashboard') }}
                    </flux:button>
                @else
                    <flux:button href="{{ route('login') }}" variant="primary" size="sm" icon="arrow-right">
                        {{ __('Log in') }}
                    </flux:button>
                @endauth
            </nav>
        </div>
    </header>

    <!-- Hero Section -->
    <main class="max-w-7xl mx-auto px-6 py-20 space-y-24">
        <div class="text-center max-w-4xl mx-auto space-y-8 pt-6">
            <!-- Badge -->
            <div
                class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-rose-500/10 text-rose-600 dark:text-rose-400 text-xs font-semibold border border-rose-500/20 shadow-xs">
                <span class="size-2 rounded-full bg-rose-500 animate-pulse"></span>
                <span>Production Ready</span>
                <span class="text-zinc-300 dark:text-zinc-700">•</span>
                <span>Livewire 4 & Flux UI</span>
                <span class="text-zinc-300 dark:text-zinc-700">•</span>
                <span>Spatie Activity Log</span>
            </div>

            <h1 class="text-4xl sm:text-7xl font-extrabold tracking-tight text-zinc-900 dark:text-white leading-[1.1]">
                Modern Enterprise Apps, <br class="hidden sm:inline">
                <span
                    class="bg-gradient-to-r from-rose-600 via-rose-500 to-amber-500 bg-clip-text text-transparent">Built
                    at Lightning Speed</span>
            </h1>

            <p
                class="text-lg sm:text-xl text-zinc-600 dark:text-zinc-400 max-w-2xl mx-auto leading-relaxed font-normal">
                A fully-equipped, beautifully crafted Laravel starter kit featuring reactive Livewire components, Spatie
                audit logging, advanced RBAC, and biometric passkeys security.
            </p>

            <div class="flex flex-wrap items-center justify-center gap-4 pt-2">
                @auth
                    <flux:button href="{{ url('/dashboard') }}" variant="primary" icon="home">
                        {{ __('Go to Dashboard') }}
                    </flux:button>
                @else
                    <flux:button href="{{ route('login') }}" variant="primary" icon="arrow-right">
                        {{ __('Sign In to Portal') }}
                    </flux:button>
                @endauth
                <flux:button href="https://github.com/rizkisaktiawan/livewire-boilerplate/blob/main/docs/README.md" target="_blank" variant="subtle">
                    {{ __('Explore Documentation') }}
                </flux:button>
            </div>
        </div>

        <!-- System Architecture Highlights Banner -->
        <div
            class="max-w-5xl mx-auto rounded-2xl bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 shadow-xl shadow-zinc-950/5 overflow-hidden">
            <div
                class="px-6 py-4 border-b border-zinc-200 dark:border-zinc-800 flex items-center justify-between bg-zinc-50/70 dark:bg-zinc-900/80">
                <div class="flex items-center gap-2">
                    <span class="size-2 rounded-full bg-emerald-500"></span>
                    <span
                        class="text-xs font-semibold text-zinc-700 dark:text-zinc-300 uppercase tracking-wider">Enterprise
                        Feature Matrix</span>
                </div>
                <span
                    class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-md text-[11px] font-medium bg-zinc-200/60 dark:bg-zinc-800 text-zinc-600 dark:text-zinc-400">
                    Laravel 12 • PHP 8.5
                </span>
            </div>
            <div
                class="grid grid-cols-1 md:grid-cols-4 divide-y md:divide-y-0 md:divide-x divide-zinc-200 dark:divide-zinc-800 text-xs">
                <div class="p-6 space-y-2">
                    <div class="text-rose-600 dark:text-rose-400 font-bold text-sm">RBAC & Users</div>
                    <div class="text-zinc-900 dark:text-zinc-100 font-semibold">Roles & Permissions</div>
                    <p class="text-zinc-500 dark:text-zinc-400 text-[11px] leading-relaxed">Granular access control
                        powered by Spatie Permission with soft deletes & CSV export/import.</p>
                </div>
                <div class="p-6 space-y-2">
                    <div class="text-rose-600 dark:text-rose-400 font-bold text-sm">Audit Trails</div>
                    <div class="text-zinc-900 dark:text-zinc-100 font-semibold">Spatie Activity Log</div>
                    <p class="text-zinc-500 dark:text-zinc-400 text-[11px] leading-relaxed">Comprehensive tracking of
                        user actions, IP addresses, and system events with exportable CSVs.</p>
                </div>
                <div class="p-6 space-y-2">
                    <div class="text-rose-600 dark:text-rose-400 font-bold text-sm">Departments</div>
                    <div class="text-zinc-900 dark:text-zinc-100 font-semibold">Organizational Units</div>
                    <p class="text-zinc-500 dark:text-zinc-400 text-[11px] leading-relaxed">Manage departments, user
                        assignments, and operational hierarchies seamlessly.</p>
                </div>
                <div class="p-6 space-y-2">
                    <div class="text-rose-600 dark:text-rose-400 font-bold text-sm">Zero Trust Security</div>
                    <div class="text-zinc-900 dark:text-zinc-100 font-semibold">2FA & Biometric Passkeys</div>
                    <p class="text-zinc-500 dark:text-zinc-400 text-[11px] leading-relaxed">Enterprise auth with
                        Fortify, TOTP 2FA, password confirmation, and WebAuthn passkeys.</p>
                </div>
            </div>
        </div>

        <!-- Detailed Features Grid -->
        <div class="max-w-6xl mx-auto space-y-12">
            <div class="text-center max-w-2xl mx-auto space-y-3">
                <h2 class="text-2xl sm:text-3xl font-bold tracking-tight text-zinc-900 dark:text-white">Engineered for
                    Excellence</h2>
                <p class="text-sm text-zinc-600 dark:text-zinc-400">Every component and feature is crafted adhering to
                    highest quality standards, robust testing, and modern UI paradigms.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <!-- Card 1 -->
                <div
                    class="p-6 rounded-2xl bg-white dark:bg-zinc-900 border border-zinc-200/80 dark:border-zinc-800/80 hover:border-rose-500/40 transition shadow-xs group">
                    <div
                        class="size-10 rounded-xl bg-rose-500/10 text-rose-600 dark:text-rose-400 flex items-center justify-center font-bold mb-4 text-base group-hover:scale-110 transition-transform">
                        ⚡</div>
                    <h3 class="font-semibold text-base mb-2 text-zinc-900 dark:text-white">Livewire 4 & Flux UI</h3>
                    <p class="text-xs text-zinc-600 dark:text-zinc-400 leading-relaxed">Reactive full-stack components
                        without SPA complexity. Styled with Tailwind CSS v4 and polished Flux primitives.</p>
                </div>

                <!-- Card 2 -->
                <div
                    class="p-6 rounded-2xl bg-white dark:bg-zinc-900 border border-zinc-200/80 dark:border-zinc-800/80 hover:border-rose-500/40 transition shadow-xs group">
                    <div
                        class="size-10 rounded-xl bg-rose-500/10 text-rose-600 dark:text-rose-400 flex items-center justify-center font-bold mb-4 text-base group-hover:scale-110 transition-transform">
                        📋</div>
                    <h3 class="font-semibold text-base mb-2 text-zinc-900 dark:text-white">Spatie Activity Log</h3>
                    <p class="text-xs text-zinc-600 dark:text-zinc-400 leading-relaxed">Full audit trails capturing user
                        actions, IP addresses, timestamps, and detailed event payloads with live search & CSV export.
                    </p>
                </div>

                <!-- Card 3 -->
                <div
                    class="p-6 rounded-2xl bg-white dark:bg-zinc-900 border border-zinc-200/80 dark:border-zinc-800/80 hover:border-rose-500/40 transition shadow-xs group">
                    <div
                        class="size-10 rounded-xl bg-rose-500/10 text-rose-600 dark:text-rose-400 flex items-center justify-center font-bold mb-4 text-base group-hover:scale-110 transition-transform">
                        🛡️</div>
                    <h3 class="font-semibold text-base mb-2 text-zinc-900 dark:text-white">Advanced Security & Passkeys
                    </h3>
                    <p class="text-xs text-zinc-600 dark:text-zinc-400 leading-relaxed">Enterprise-grade protection
                        with Laravel Fortify, Two-Factor Authentication (TOTP), and biometric Passkeys integration.</p>
                </div>

                <!-- Card 4 -->
                <div
                    class="p-6 rounded-2xl bg-white dark:bg-zinc-900 border border-zinc-200/80 dark:border-zinc-800/80 hover:border-rose-500/40 transition shadow-xs group">
                    <div
                        class="size-10 rounded-xl bg-rose-500/10 text-rose-600 dark:text-rose-400 flex items-center justify-center font-bold mb-4 text-base group-hover:scale-110 transition-transform">
                        👥</div>
                    <h3 class="font-semibold text-base mb-2 text-zinc-900 dark:text-white">User & Role RBAC Management
                    </h3>
                    <p class="text-xs text-zinc-600 dark:text-zinc-400 leading-relaxed">Complete user management with
                        bulk actions, soft deletes, CSV import/export, and Spatie Permission role assignment.</p>
                </div>

                <!-- Card 5 -->
                <div
                    class="p-6 rounded-2xl bg-white dark:bg-zinc-900 border border-zinc-200/80 dark:border-zinc-800/80 hover:border-rose-500/40 transition shadow-xs group">
                    <div
                        class="size-10 rounded-xl bg-rose-500/10 text-rose-600 dark:text-rose-400 flex items-center justify-center font-bold mb-4 text-base group-hover:scale-110 transition-transform">
                        🧪</div>
                    <h3 class="font-semibold text-base mb-2 text-zinc-900 dark:text-white">Rigorous Testing & Quality
                    </h3>
                    <p class="text-xs text-zinc-600 dark:text-zinc-400 leading-relaxed">Tested with Pest PHP,
                        statically analyzed with Larastan, and strictly formatted with Laravel Pint for clean
                        maintainable code.</p>
                </div>

                <!-- Card 6 -->
                <div
                    class="p-6 rounded-2xl bg-white dark:bg-zinc-900 border border-zinc-200/80 dark:border-zinc-800/80 hover:border-rose-500/40 transition shadow-xs group">
                    <div
                        class="size-10 rounded-xl bg-rose-500/10 text-rose-600 dark:text-rose-400 flex items-center justify-center font-bold mb-4 text-base group-hover:scale-110 transition-transform">
                        🤖</div>
                    <h3 class="font-semibold text-base mb-2 text-zinc-900 dark:text-white">AI-Powered Workflow</h3>
                    <p class="text-xs text-zinc-600 dark:text-zinc-400 leading-relaxed">Includes Laravel Boost MCP
                        integration, agent rules, and structured docs as single source of truth for seamless
                        collaboration.</p>
                </div>
            </div>
        </div>
    </main>

    <!-- Footer -->
    <footer
        class="w-full max-w-7xl mx-auto px-6 py-8 mt-24 border-t border-zinc-200/80 dark:border-zinc-800/80 flex flex-col sm:flex-row items-center justify-between text-xs text-zinc-500 gap-4">
        <div>&copy; {{ date('Y') }} Laravel Livewire Boilerplate. All rights reserved.</div>
        <div class="flex items-center gap-6">
            <a href="https://github.com/rizkisaktiawan/livewire-boilerplate/blob/main/docs/PRD.md" target="_blank"
                class="hover:text-zinc-900 dark:hover:text-zinc-100 transition">PRD</a>
            <a href="https://github.com/rizkisaktiawan/livewire-boilerplate/blob/main/docs/ARCHITECTURE.md" target="_blank"
                class="hover:text-zinc-900 dark:hover:text-zinc-100 transition">Architecture</a>
            <a href="https://github.com/rizkisaktiawan/livewire-boilerplate/blob/main/docs/WORKFLOW.md" target="_blank"
                class="hover:text-zinc-900 dark:hover:text-zinc-100 transition">Workflow</a>
            <a href="https://github.com/rizkisaktiawan/livewire-boilerplate/blob/main/docs/AGENTS.md" target="_blank"
                class="hover:text-zinc-900 dark:hover:text-zinc-100 transition">AI Guidelines</a>
        </div>
    </footer>
    @fluxScripts
</body>

</html>
