@props([
    'actions',
    'maxCount',
])

<flux:card class="space-y-4">
    <div class="space-y-1">
        <flux:heading size="lg">{{ __('Action Breakdown') }}</flux:heading>
        <flux:text size="sm">{{ __('Audited activity distribution & frequency.') }}</flux:text>
    </div>

    <div class="space-y-4">
        @forelse ($actions as $action)
            @php
                $percentage = round(($action->count / $maxCount) * 100);
            @endphp
            <div class="space-y-1.5">
                <div class="flex items-center justify-between gap-2">
                    <flux:text size="sm" class="font-mono">{{ $action->action }}</flux:text>
                    <flux:text size="sm" variant="strong">{{ $action->count }}</flux:text>
                </div>
                <flux:progress value="{{ max($percentage, 5) }}" color="indigo" />
            </div>
        @empty
            <div class="flex flex-col items-center justify-center gap-2 py-6 text-zinc-400">
                <flux:icon name="chart-bar" variant="outline" class="size-6" />
                <flux:text size="sm">{{ __('No actions recorded.') }}</flux:text>
            </div>
        @endforelse
    </div>
</flux:card>
