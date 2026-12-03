@props([
    'actions',
    'maxCount',
])

<div class="p-6 rounded-xl border border-zinc-200 dark:border-zinc-800 bg-white dark:bg-zinc-900 shadow-sm space-y-4">
    <div>
        <h3 class="text-base font-semibold text-zinc-900 dark:text-zinc-100">{{ __('Action Breakdown') }}</h3>
        <p class="text-xs text-zinc-500 dark:text-zinc-400">
            {{ __('Audited activity distribution & frequency.') }}</p>
    </div>

    <div class="space-y-3">
        @forelse ($actions as $action)
            @php
                $percentage = round(($action->count / $maxCount) * 100);
            @endphp
            <div class="space-y-1">
                <div class="flex items-center justify-between text-xs">
                    <span class="font-mono text-zinc-700 dark:text-zinc-300">{{ $action->action }}</span>
                    <span class="font-semibold text-zinc-900 dark:text-zinc-100">{{ $action->count }}</span>
                </div>
                <div class="w-full bg-zinc-100 dark:bg-zinc-800 rounded-full h-2 overflow-hidden">
                    <div class="bg-zinc-800 dark:bg-zinc-200 h-2 rounded-full transition-all duration-500"
                        style="width: {{ max($percentage, 5) }}%;"></div>
                </div>
            </div>
        @empty
            <div class="py-4 text-center text-zinc-500 text-xs">
                {{ __('No actions recorded.') }}
            </div>
        @endforelse
    </div>
</div>
