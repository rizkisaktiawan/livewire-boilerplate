@php
    $docs = [
        'PRD.md' => __('PRD'),
        'ARCHITECTURE.md' => __('Architecture'),
        'WORKFLOW.md' => __('Workflow'),
        'AGENTS.md' => __('AI Guidelines'),
    ];
@endphp

<footer class="w-full border-t border-zinc-200/80 dark:border-zinc-800/80 bg-white dark:bg-zinc-900/50">
    <div class="max-w-7xl mx-auto px-6 py-10 flex flex-col md:flex-row items-center justify-between gap-6">
        <div class="flex items-center gap-3">
            <x-welcome.logo-mark compact />
            <span class="text-xs text-zinc-500">&copy; {{ date('Y') }} {{ config('app.name') }}.
                {{ __('All rights reserved.') }}</span>
        </div>
        <div class="flex flex-wrap items-center justify-center gap-6 text-xs text-zinc-500">
            @foreach ($docs as $file => $label)
                <a href="https://github.com/rizkisaktiawan/livewire-boilerplate/blob/main/docs/{{ $file }}"
                    target="_blank"
                    class="hover:text-zinc-900 dark:hover:text-zinc-100 transition">{{ $label }}</a>
            @endforeach
        </div>
    </div>
</footer>
