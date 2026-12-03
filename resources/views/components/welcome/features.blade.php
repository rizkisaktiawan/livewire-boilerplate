@php
    $features = [
        [
            'icon' => 'bolt',
            'title' => __('Livewire 4 & Flux UI'),
            'description' => __('Reactive full-stack components without SPA complexity. Styled with Tailwind CSS and polished Flux primitives.'),
        ],
        [
            'icon' => 'magnifying-glass',
            'title' => __('Global Quick Search'),
            'description' => __('Instantly find users, roles, and departments across the admin panel with a keyboard-driven modal search.'),
        ],
        [
            'icon' => 'shield-check',
            'title' => __('Advanced Security'),
            'description' => __('Enterprise-grade protection with two-factor authentication, password confirmation, and biometric passkeys.'),
        ],
        [
            'icon' => 'user-group',
            'title' => __('User & Role Management'),
            'description' => __('Complete CRUD for users and roles, bulk actions, soft deletes, and granular permission assignment.'),
        ],
        [
            'icon' => 'beaker',
            'title' => __('Tested & Typed'),
            'description' => __('Pest PHP test suite, Larastan static analysis, and Laravel Pint formatting keep the codebase production-ready.'),
        ],
        [
            'icon' => 'cpu-chip',
            'title' => __('AI-Ready Workflow'),
            'description' => __('Structured documentation, MCP integration, and agent rules make collaboration with AI assistants seamless.'),
        ],
    ];
@endphp

<section id="features" class="py-24 scroll-mt-20">
    <div class="max-w-7xl mx-auto px-6 space-y-16">
        <div class="text-center max-w-2xl mx-auto space-y-4">
            <h2 class="text-3xl sm:text-4xl font-bold tracking-tight text-zinc-900 dark:text-white">
                {{ __('Everything You Need to Launch') }}</h2>
            <p class="text-zinc-600 dark:text-zinc-400">
                {{ __('From authentication to audit trails, every critical enterprise feature is pre-built, tested, and ready to customize.') }}
            </p>
        </div>

        <x-welcome.feature-matrix />

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach ($features as $feature)
                <x-welcome.feature-card :icon="$feature['icon']" :title="$feature['title']"
                    :description="$feature['description']" />
            @endforeach
        </div>
    </div>
</section>
