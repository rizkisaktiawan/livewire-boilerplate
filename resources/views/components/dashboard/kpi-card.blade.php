@props([
    'label',
    'value',
    'icon',
    'href' => null,
    'linkLabel' => null,
    'badge' => null,
])

<div class="p-5 rounded-xl border border-zinc-200 dark:border-zinc-800 bg-white dark:bg-zinc-900 shadow-sm flex flex-col justify-between">
    <div class="flex items-center justify-between">
        <span class="text-xs font-medium text-zinc-500 dark:text-zinc-400 uppercase tracking-wider">{{ $label }}</span>
        <div class="p-2 rounded-lg bg-zinc-100 dark:bg-zinc-800 text-zinc-700 dark:text-zinc-300">
            <flux:icon :name="$icon" class="size-5" />
        </div>
    </div>

    <div class="mt-4 flex items-baseline justify-between">
        <div>
            <span class="text-2xl font-semibold text-zinc-900 dark:text-zinc-100">{{ $value }}</span>
            @if ($badge)
                <span class="ml-2 text-xs text-emerald-600 dark:text-emerald-400 font-medium">{{ $badge }}</span>
            @endif
        </div>

        @if ($href && $linkLabel)
            <a href="{{ $href }}"
                class="text-xs font-medium text-zinc-600 dark:text-zinc-400 hover:underline flex items-center gap-1">
                {{ $linkLabel }} &rarr;
            </a>
        @endif
    </div>
</div>
