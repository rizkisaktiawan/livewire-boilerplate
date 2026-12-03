@props([
    'logs',
])

<div {{ $attributes->class(['p-6 rounded-xl border border-zinc-200 dark:border-zinc-800 bg-white dark:bg-zinc-900 shadow-sm space-y-4']) }}>
    <div class="flex items-center justify-between">
        <div>
            <h3 class="text-base font-semibold text-zinc-900 dark:text-zinc-100">{{ __('Recent System Activity') }}</h3>
            <p class="text-xs text-zinc-500 dark:text-zinc-400">
                {{ __('Latest audited actions within the selected period.') }}</p>
        </div>
        <flux:button href="{{ route('activity-logs') }}" variant="ghost" size="sm">
            {{ __('View All') }}
        </flux:button>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left text-xs">
            <thead class="border-b border-zinc-200 dark:border-zinc-800 text-zinc-500 font-medium">
                <tr>
                    <th class="pb-3">{{ __('User') }}</th>
                    <th class="pb-3">{{ __('Action') }}</th>
                    <th class="pb-3">{{ __('Description') }}</th>
                    <th class="pb-3 text-end">{{ __('Time') }}</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-zinc-100 dark:divide-zinc-800/60">
                @forelse ($logs as $log)
                    <tr>
                        <td class="py-3 font-medium text-zinc-900 dark:text-zinc-100">
                            {{ $log->user?->name ?? __('System') }}
                        </td>
                        <td class="py-3">
                            <span class="px-2 py-0.5 rounded font-mono text-[10px] bg-zinc-100 dark:bg-zinc-800 text-zinc-800 dark:text-zinc-200">
                                {{ $log->action }}
                            </span>
                        </td>
                        <td class="py-3 text-zinc-600 dark:text-zinc-400 truncate max-w-xs">
                            {{ $log->description ?? '-' }}
                        </td>
                        <td class="py-3 text-end text-zinc-400 dark:text-zinc-500">
                            {{ $log->created_at?->diffForHumans() }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="py-6 text-center text-zinc-500">
                            {{ __('No activity logs found for this period.') }}
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
