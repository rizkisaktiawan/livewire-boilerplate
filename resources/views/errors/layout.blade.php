@php
    try {
        $settings = \App\Models\Setting::values();
    } catch (\Throwable $e) {
        $settings = [];
    }

    try {
        $locale = session('locale') ?: ($settings['locale'] ?? null) ?: config('app.locale');
        app()->setLocale($locale);
    } catch (\Throwable $e) {
        // Fallback
    }

    $appName = filled($settings['app_name'] ?? null) ? $settings['app_name'] : config('app.name', 'Laravel');
    config(['app.name' => $appName]);

    if (filled($settings['logo_path'] ?? null)) {
        config(['app.logo_path' => $settings['logo_path']]);
    }

    $companyName = $settings['company_name'] ?? null;
    $companyEmail = $settings['company_email'] ?? null;
    $companyAddress = $settings['company_address'] ?? null;
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? __('Error') }} — {{ $appName }}</title>
    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @php($cspNonce = \Illuminate\Support\Facades\Vite::cspNonce())
    @fluxAppearance(['nonce' => $cspNonce])
    <script @if ($cspNonce) nonce="{{ $cspNonce }}" @endif>
        // Automatically apply user theme preference on standalone error pages
        (function() {
            const appearance = localStorage.getItem('flux.appearance') || 'system';
            const systemDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
            if (appearance === 'dark' || (appearance === 'system' && systemDark)) {
                document.documentElement.classList.add('dark');
            } else {
                document.documentElement.classList.remove('dark');
            }
        })();
    </script>
</head>

<body
    class="h-full bg-zinc-50 dark:bg-zinc-950 text-zinc-900 dark:text-zinc-100 font-sans antialiased flex flex-col justify-between p-6 relative overflow-hidden transition-colors duration-300">
    <!-- Giant Background Watermark Error Code (Slightly scaled down via clamp) -->
    <div class="fixed inset-0 flex items-center justify-center pointer-events-none select-none z-0 overflow-hidden">
        <span style="font-size: clamp(18rem, 45vw, 55rem); line-height: 0.8;"
            class="font-black tracking-tighter text-zinc-300/80 dark:text-zinc-700/60 text-center">
            {{ $code ?? '404' }}
        </span>
    </div>

    <!-- Top Bar with Logo -->
    <div class="relative z-20 max-w-xl w-full mx-auto flex justify-start items-center">
        <x-app-logo href="{{ url('/') }}" class="transition-transform group-hover:scale-105" />
    </div>

    <!-- Foreground Content Card -->
    <div class="relative z-10 flex items-center justify-center my-auto py-8">
        <div class="max-w-md w-full text-center px-4 bg-white dark:bg-zinc-900 rounded-2xl p-8 shadow-2xl">
            <div
                class="inline-flex items-center justify-center px-3 py-1 mb-4 rounded-full bg-rose-500/10 text-rose-600 dark:text-rose-400 text-xs font-semibold tracking-wide uppercase border border-rose-500/20">
                {{ __('HTTP Error') }} {{ $code ?? '' }}
            </div>
            <h1 class="text-xl sm:text-2xl font-bold mb-2 text-zinc-900 dark:text-white tracking-tight">
                {{ $title ?? __('An error occurred') }}
            </h1>
            <p class="text-sm text-zinc-600 dark:text-zinc-400 mb-6 leading-relaxed">
                {{ $message ?? __('We are unable to process your request.') }}
            </p>
            <div class="flex flex-col sm:flex-row items-center justify-center gap-3">
                @yield('actions')
            </div>
        </div>
    </div>

    <!-- Footer -->
    <div class="relative z-20 max-w-xl w-full mx-auto text-center text-xs text-zinc-400 dark:text-zinc-600 space-y-1">
        <div>&copy; {{ date('Y') }} {{ filled($companyName) ? $companyName : $appName }}. {{ __('All rights reserved.') }}</div>
        @if (filled($companyAddress) || filled($companyEmail))
            <div class="text-[11px]">
                {{ collect([$companyAddress, $companyEmail])->filter()->implode(' · ') }}
            </div>
        @endif
    </div>

    @fluxScripts
</body>

</html>
