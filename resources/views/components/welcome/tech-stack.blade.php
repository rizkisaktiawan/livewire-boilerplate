@php
    $highlights = [
        __('Laravel Framework with Fortify for auth scaffolding'),
        __('Livewire for reactive components without JavaScript bundles'),
        __('Flux UI for accessible, Tailwind-native components'),
        __('Spatie Permission & Activity Log for RBAC and audit trails'),
        __('Laravel Pint, Pest PHP, and Larastan for code quality'),
    ];
@endphp

<section id="stack" class="py-24 border-y border-zinc-200 dark:border-zinc-800 bg-zinc-50 dark:bg-zinc-900/30 scroll-mt-20">
    <div class="max-w-7xl mx-auto px-6">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">
            <div class="space-y-6">
                <h2 class="text-3xl sm:text-4xl font-bold tracking-tight text-zinc-900 dark:text-white">
                    {{ __('Built on a Battle-Tested Stack') }}</h2>
                <p class="text-zinc-600 dark:text-zinc-400 leading-relaxed">
                    {{ __('No reinventing the wheel. The boilerplate combines the best Laravel ecosystem packages so you can focus on business logic instead of infrastructure.') }}
                </p>

                <ul class="space-y-3">
                    @foreach ($highlights as $highlight)
                        <li class="flex items-start gap-3 text-sm text-zinc-700 dark:text-zinc-300">
                            <flux:icon name="check-circle"
                                class="size-5 text-emerald-600 dark:text-emerald-400 shrink-0 mt-0.5" />
                            <span>{{ $highlight }}</span>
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
