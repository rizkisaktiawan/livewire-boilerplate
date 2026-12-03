<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full scroll-smooth">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name') }} — Enterprise Starter Kit</title>
    <meta name="description"
        content="Production-ready Laravel starter kit with Livewire, Flux UI, RBAC, audit trails, 2FA, and passkeys.">

    <link rel="icon" href="/favicon.ico" sizes="any">
    <link rel="icon" href="/favicon.svg" type="image/svg+xml">

    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @php($cspNonce = \Illuminate\Support\Facades\Vite::cspNonce())
    @fluxAppearance(['nonce' => $cspNonce])
</head>

<body
    class="h-full bg-zinc-50 dark:bg-zinc-950 text-zinc-900 dark:text-zinc-100 flex flex-col font-sans antialiased selection:bg-rose-500 selection:text-white">
    <x-welcome.header />

    <main class="flex-1">
        <x-welcome.hero />
        <x-welcome.stats />
        <x-welcome.features />
        <x-welcome.tech-stack />
        <x-welcome.cta />
    </main>

    <x-welcome.footer />

    @fluxScripts
</body>

</html>
