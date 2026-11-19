<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Laravel Livewire Boilerplate</title>

    <link rel="icon" href="/favicon.ico" sizes="any">
    <link rel="icon" href="/favicon.svg" type="image/svg+xml">
    
    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @fluxAppearance
</head>

<body class="h-full bg-zinc-50 dark:bg-zinc-950 text-zinc-900 dark:text-zinc-100 flex flex-col justify-between font-sans antialiased selection:bg-red-500 selection:text-white">
    <!-- Header -->
    <header class="w-full max-w-7xl mx-auto px-6 py-6 flex items-center justify-between border-b border-zinc-200/80 dark:border-zinc-800/80">
        <div class="flex items-center gap-3">
            <div class="size-9 rounded-lg bg-zinc-900 dark:bg-zinc-100 text-white dark:text-zinc-900 flex items-center justify-center font-bold text-base shadow-sm">
                LB
            </div>
            <div>
                <span class="font-semibold text-sm tracking-tight text-zinc-900 dark:text-zinc-100 block">Laravel Livewire Boilerplate</span>
                <span class="text-[11px] text-zinc-500 dark:text-zinc-400 block font-mono">Production Starter Kit</span>
            </div>
        </div>

        <nav class="flex items-center gap-2.5">
            <!-- Flux UI Theme Toggle Buttons -->
            <flux:button 
                x-data=""
                x-on:click="$flux.appearance = $flux.appearance === 'dark' ? 'light' : 'dark'"
                variant="subtle"
                size="sm"
                icon="sun"
                x-show="$flux.appearance === 'dark'"
                title="Switch to light mode"
            />
            <flux:button 
                x-data=""
                x-on:click="$flux.appearance = $flux.appearance === 'dark' ? 'light' : 'dark'"
                variant="subtle"
                size="sm"
                icon="moon"
                x-show="$flux.appearance !== 'dark'"
                title="Switch to dark mode"
            />

            @auth
                <flux:button href="{{ url('/dashboard') }}" variant="primary" size="sm">
                    {{ __('Dashboard') }}
                </flux:button>
            @else
                <flux:button href="{{ route('login') }}" variant="primary" size="sm">
                    {{ __('Log in') }}
                </flux:button>
            @endauth
        </nav>
    </header>

    <!-- Hero Section -->
    <main class="max-w-6xl mx-auto px-6 py-16 space-y-16">
        <div class="text-center max-w-3xl mx-auto pt-4">
            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-md bg-zinc-200/60 dark:bg-zinc-900 text-zinc-700 dark:text-zinc-300 text-xs font-medium mb-6 border border-zinc-300/50 dark:border-zinc-800">
                <span class="size-2 rounded-full bg-emerald-500 inline-block"></span>
                <span>Production Ready</span>
                <span class="text-zinc-400">•</span>
                <span>Livewire 4 & Flux UI</span>
                <span class="text-zinc-400">•</span>
                <span>Internal Mode (Reg. Disabled)</span>
            </div>

            <h1 class="text-4xl sm:text-6xl font-semibold tracking-tight mb-6 text-zinc-900 dark:text-white">
                Laravel Livewire <span class="text-red-600 dark:text-red-500">Boilerplate</span>
            </h1>

            <p class="text-lg text-zinc-600 dark:text-zinc-400 mb-10 leading-relaxed">
                A modern, production-ready Laravel starter kit engineered with Livewire 4, Flux UI, and enterprise-grade authentication. Tailored for internal projects with public registration disabled.
            </p>

            <div class="flex flex-wrap items-center justify-center gap-3">
                @auth
                    <flux:button href="{{ url('/dashboard') }}" variant="primary">
                        {{ __('Go to Dashboard') }}
                    </flux:button>
                @else
                    <flux:button href="{{ route('login') }}" variant="primary">
                        {{ __('Log in') }}
                    </flux:button>
                @endauth
                <flux:button href="docs/README.md" target="_blank" variant="subtle">
                    {{ __('View Documentation') }}
                </flux:button>
            </div>
        </div>

        <!-- Boilerplate Features & Architecture Overview Card -->
        <div class="max-w-4xl mx-auto rounded-xl bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 shadow-sm overflow-hidden">
            <div class="px-6 py-4 border-b border-zinc-200 dark:border-zinc-800 flex items-center justify-between bg-zinc-50 dark:bg-zinc-900/50">
                <div class="flex items-center gap-2">
                    <span class="text-xs font-semibold text-zinc-700 dark:text-zinc-300 uppercase tracking-wider">Boilerplate Stack & Configuration</span>
                </div>
                <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[11px] font-medium bg-emerald-500/10 text-emerald-600 dark:text-emerald-400 border border-emerald-500/20">
                    <span class="size-1.5 rounded-full bg-emerald-500 animate-pulse"></span>
                    Configured for Internal Use
                </span>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 divide-y md:divide-y-0 md:divide-x divide-zinc-200 dark:divide-zinc-800 text-xs">
                <div class="p-5 space-y-1">
                    <div class="text-zinc-500 dark:text-zinc-400 font-medium">Registration Status</div>
                    <div class="text-zinc-900 dark:text-zinc-100 font-semibold text-sm">Disabled on Welcome</div>
                    <p class="text-zinc-500 dark:text-zinc-400 text-[11px]">Public signups turned off for internal deployment.</p>
                </div>
                <div class="p-5 space-y-1">
                    <div class="text-zinc-500 dark:text-zinc-400 font-medium">Authentication Stack</div>
                    <div class="text-zinc-900 dark:text-zinc-100 font-semibold text-sm">Fortify + Passkeys + 2FA</div>
                    <p class="text-zinc-500 dark:text-zinc-400 text-[11px]">Secure auth with multi-factor authentication support.</p>
                </div>
                <div class="p-5 space-y-1">
                    <div class="text-zinc-500 dark:text-zinc-400 font-medium">SSOT Documentation</div>
                    <div class="text-zinc-900 dark:text-zinc-100 font-semibold text-sm">Complete Guides in <code class="text-red-600 dark:text-red-400">docs/</code></div>
                    <p class="text-zinc-500 dark:text-zinc-400 text-[11px]">PRD, architecture, workflow, and AGENTS guide.</p>
                </div>
            </div>
        </div>

        <!-- Detailed Features Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <div class="p-6 rounded-xl bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800">
                <div class="size-8 rounded-lg bg-red-500/10 text-red-600 dark:text-red-400 flex items-center justify-center font-bold mb-4 text-sm">⚡</div>
                <h3 class="font-semibold text-base mb-2 text-zinc-900 dark:text-white">Livewire 4 & Flux UI</h3>
                <p class="text-xs text-zinc-600 dark:text-zinc-400 leading-relaxed">Reactive full-stack components without SPA complexity. Built with Tailwind CSS v4 primitives and gorgeous Flux components.</p>
            </div>

            <div class="p-6 rounded-xl bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800">
                <div class="size-8 rounded-lg bg-red-500/10 text-red-600 dark:text-red-400 flex items-center justify-center font-bold mb-4 text-sm">🔒</div>
                <h3 class="font-semibold text-base mb-2 text-zinc-900 dark:text-white">Advanced Security</h3>
                <p class="text-xs text-zinc-600 dark:text-zinc-400 leading-relaxed">Enterprise-grade protection with Laravel Fortify, Two-Factor Authentication (2FA), and biometric Passkeys integration.</p>
            </div>

            <div class="p-6 rounded-xl bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800">
                <div class="size-8 rounded-lg bg-red-500/10 text-red-600 dark:text-red-400 flex items-center justify-center font-bold mb-4 text-sm">📖</div>
                <h3 class="font-semibold text-base mb-2 text-zinc-900 dark:text-white">SSOT Documentation</h3>
                <p class="text-xs text-zinc-600 dark:text-zinc-400 leading-relaxed">Comprehensive documentation hub in <code class="text-red-600 dark:text-red-400">docs/</code> covering architecture, PRD, design rules, and workflows.</p>
            </div>

            <div class="p-6 rounded-xl bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800">
                <div class="size-8 rounded-lg bg-red-500/10 text-red-600 dark:text-red-400 flex items-center justify-center font-bold mb-4 text-sm">⚙️</div>
                <h3 class="font-semibold text-base mb-2 text-zinc-900 dark:text-white">Account Management</h3>
                <p class="text-xs text-zinc-600 dark:text-zinc-400 leading-relaxed">Pre-built profile updates, password modification, security logs, and theme appearance controls.</p>
            </div>

            <div class="p-6 rounded-xl bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800">
                <div class="size-8 rounded-lg bg-red-500/10 text-red-600 dark:text-red-400 flex items-center justify-center font-bold mb-4 text-sm">🧪</div>
                <h3 class="font-semibold text-base mb-2 text-zinc-900 dark:text-white">Quality Assurance</h3>
                <p class="text-xs text-zinc-600 dark:text-zinc-400 leading-relaxed">Rigorously tested with Pest PHP, statically analyzed with Larastan, and formatted with Laravel Pint.</p>
            </div>

            <div class="p-6 rounded-xl bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800">
                <div class="size-8 rounded-lg bg-red-500/10 text-red-600 dark:text-red-400 flex items-center justify-center font-bold mb-4 text-sm">🤖</div>
                <h3 class="font-semibold text-base mb-2 text-zinc-900 dark:text-white">AI Agent Ready</h3>
                <p class="text-xs text-zinc-600 dark:text-zinc-400 leading-relaxed">Standardized patterns and strict guardrails designed for seamless collaboration between human developers and AI agents.</p>
            </div>
        </div>
    </main>

    <!-- Footer -->
    <footer class="w-full max-w-7xl mx-auto px-6 py-8 mt-20 border-t border-zinc-200/80 dark:border-zinc-800/80 flex flex-col sm:flex-row items-center justify-between text-xs text-zinc-500 gap-4">
        <div>&copy; {{ date('Y') }} Laravel Livewire Boilerplate. Open Source & Production Ready.</div>
        <div class="flex items-center gap-6">
            <a href="docs/PRD.md" target="_blank" class="hover:text-zinc-900 dark:hover:text-zinc-100 transition">PRD</a>
            <a href="docs/ARCHITECTURE.md" target="_blank" class="hover:text-zinc-900 dark:hover:text-zinc-100 transition">Architecture</a>
            <a href="docs/WORKFLOW.md" target="_blank" class="hover:text-zinc-900 dark:hover:text-zinc-100 transition">Workflow</a>
            <a href="docs/AGENTS.md" target="_blank" class="hover:text-zinc-900 dark:hover:text-zinc-100 transition">AI Guidelines</a>
        </div>
    </footer>
    @fluxScripts
</body>

</html>
