@props([
    'label',
    'value',
    'icon',
    'href' => null,
    'linkLabel' => null,
    'badge' => null,
    'context' => null,
    'tone' => 'indigo',
])

@php
    $tones = [
        'indigo' => 'bg-indigo-50 text-indigo-600 dark:bg-indigo-500/10 dark:text-indigo-400',
        'violet' => 'bg-violet-50 text-violet-600 dark:bg-violet-500/10 dark:text-violet-400',
        'sky' => 'bg-sky-50 text-sky-600 dark:bg-sky-500/10 dark:text-sky-400',
        'amber' => 'bg-amber-50 text-amber-600 dark:bg-amber-500/10 dark:text-amber-400',
    ];
@endphp

<flux:card class="flex flex-col gap-3">
    <div class="flex items-start justify-between gap-2">
        <flux:text size="sm">{{ $label }}</flux:text>
        <span class="flex size-8 shrink-0 items-center justify-center rounded-lg {{ $tones[$tone] ?? $tones['indigo'] }}">
            <flux:icon :name="$icon" variant="outline" class="size-4" />
        </span>
    </div>

    <div class="flex items-baseline gap-2">
        <flux:heading size="xl">{{ $value }}</flux:heading>

        @if ($badge)
            <flux:badge size="sm" color="green" inset="top bottom">{{ $badge }}</flux:badge>
        @endif
    </div>

    <div class="flex items-center justify-between gap-2">
        @if ($context)
            <flux:text size="sm">{{ $context }}</flux:text>
        @else
            <span></span>
        @endif

        @if ($href && $linkLabel)
            <flux:link href="{{ $href }}" variant="subtle" class="text-sm">{{ $linkLabel }}</flux:link>
        @endif
    </div>
</flux:card>
