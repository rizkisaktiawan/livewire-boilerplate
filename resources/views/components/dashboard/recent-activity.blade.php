@props([
    'logs',
])

<flux:card {{ $attributes->class('space-y-4') }}>
    <div class="flex items-center justify-between gap-2">
        <div class="space-y-1">
            <flux:heading size="lg">{{ __('Recent System Activity') }}</flux:heading>
            <flux:text size="sm">{{ __('Latest audited actions within the selected period.') }}</flux:text>
        </div>
        <flux:button href="{{ route('activity-logs') }}" variant="ghost" size="sm">
            {{ __('View all') }}
        </flux:button>
    </div>

    <flux:table>
        <flux:table.columns>
            <flux:table.column>{{ __('User') }}</flux:table.column>
            <flux:table.column>{{ __('Action') }}</flux:table.column>
            <flux:table.column>{{ __('Description') }}</flux:table.column>
            <flux:table.column align="end">{{ __('Time') }}</flux:table.column>
        </flux:table.columns>

        <flux:table.rows>
            @forelse ($logs as $log)
                <flux:table.row :key="$log->id">
                    <flux:table.cell>
                        <div class="flex items-center gap-2">
                            <flux:avatar size="xs" :name="$log->user?->name ?? __('System')" />
                            <span class="font-medium text-zinc-800 dark:text-white">
                                {{ $log->user?->name ?? __('System') }}
                            </span>
                        </div>
                    </flux:table.cell>
                    <flux:table.cell>
                        <flux:badge size="sm" color="zinc" class="font-mono">{{ $log->action }}</flux:badge>
                    </flux:table.cell>
                    <flux:table.cell class="max-w-xs truncate">{{ $log->description ?? '-' }}</flux:table.cell>
                    <flux:table.cell align="end" class="whitespace-nowrap">
                        {{ $log->created_at?->diffForHumans() }}
                    </flux:table.cell>
                </flux:table.row>
            @empty
                <flux:table.row>
                    <flux:table.cell colspan="4" class="py-6 text-center">
                        {{ __('No activity logs found for this period.') }}
                    </flux:table.cell>
                </flux:table.row>
            @endforelse
        </flux:table.rows>
    </flux:table>
</flux:card>
