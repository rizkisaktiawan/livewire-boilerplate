<section class="py-24">
    <div class="max-w-5xl mx-auto px-6">
        <div class="relative rounded-3xl bg-linear-to-br from-rose-600 to-rose-500 text-white p-10 sm:p-16 text-center overflow-hidden shadow-2xl shadow-rose-500/20">
            <div class="absolute inset-0 opacity-10">
                <div class="absolute -top-24 -right-24 size-64 bg-white rounded-full blur-3xl"></div>
                <div class="absolute -bottom-24 -left-24 size-64 bg-white rounded-full blur-3xl"></div>
            </div>

            <div class="relative space-y-6">
                <h2 class="text-3xl sm:text-4xl font-bold tracking-tight">{{ __('Ready to Ship Faster?') }}</h2>
                <p class="text-rose-100 max-w-xl mx-auto leading-relaxed">
                    {{ __('Stop rebuilding auth, RBAC, and admin panels. Start with a foundation that is secure, tested, and designed to scale.') }}
                </p>
                <div class="flex flex-wrap items-center justify-center gap-4">
                    @auth
                        <flux:button href="{{ url('/dashboard') }}" variant="outline"
                            class="border-white text-white hover:bg-white hover:text-rose-600" icon="home">
                            {{ __('Open Dashboard') }}
                        </flux:button>
                    @else
                        <flux:button href="{{ route('login') }}" variant="outline"
                            class="border-white text-white hover:bg-white hover:text-rose-600" icon="arrow-right">
                            {{ __('Get Started Now') }}
                        </flux:button>
                    @endauth
                    <flux:button href="https://github.com/rizkisaktiawan/livewire-boilerplate/blob/main/docs/README.md"
                        target="_blank" variant="outline" class="border-white/40 text-white hover:bg-white/10">
                        {{ __('Read the Docs') }}
                    </flux:button>
                </div>
            </div>
        </div>
    </div>
</section>
