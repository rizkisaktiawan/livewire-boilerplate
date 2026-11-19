<section class="w-full space-y-6">
    <div>
        <flux:heading level="1" size="xl">{{ __('Activity Logs') }}</flux:heading>
        <flux:subheading>{{ __('Monitor system activity, user actions, and audit trails.') }}</flux:subheading>
    </div>

    <div class="flex items-center justify-between gap-4">
        <div class="w-full max-w-sm">
            <flux:input wire:model.live.debounce.300ms="search" icon="magnifying-glass" placeholder="{{ __('Search activity logs...') }}" />
        </div>
    </div>

    <div class="rounded-xl border border-zinc-200 bg-white dark:border-zinc-700 dark:bg-zinc-900 overflow-hidden shadow-xs">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-zinc-50 dark:bg-zinc-800/50 text-zinc-500 uppercase font-medium border-b border-zinc-200 dark:border-zinc-700">
                    <tr>
                        <th class="px-4 py-3.5 w-12">{{ __('No') }}</th>
                        <th class="px-6 py-3.5">{{ __('User') }}</th>
                        <th class="px-6 py-3.5">{{ __('Action') }}</th>
                        <th class="px-6 py-3.5">{{ __('Description') }}</th>
                        <th class="px-6 py-3.5">{{ __('IP Address') }}</th>
                        <th class="px-6 py-3.5">{{ __('Time') }}</th>
                        <th class="px-6 py-3.5 text-end">{{ __('Actions') }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-zinc-200 dark:divide-zinc-700 text-zinc-700 dark:text-zinc-300">
                    @forelse ($logs as $index => $log)
                        <tr class="hover:bg-zinc-50/50 dark:hover:bg-zinc-800/35 transition">
                            <td class="px-4 py-4 text-zinc-500">
                                {{ $logs->firstItem() + $index }}
                            </td>
                            <td class="px-6 py-4 font-medium text-zinc-900 dark:text-zinc-100 flex items-center gap-2">
                                <flux:avatar :name="$log->user->name ?? 'System'" :initials="optional($log->user)->initials() ?? 'SYS'" size="xs" />
                                {{ optional($log->user)->name ?? __('System / Guest') }}
                            </td>
                            <td class="px-6 py-4">
                                <span class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-medium bg-zinc-100 dark:bg-zinc-800 text-zinc-800 dark:text-zinc-200 border border-zinc-200 dark:border-zinc-700">
                                    {{ $log->action }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-zinc-600 dark:text-zinc-400 max-w-xs truncate">
                                {{ $log->description ?? '-' }}
                            </td>
                            <td class="px-6 py-4 font-mono text-zinc-500">
                                {{ $log->ip_address ?? '-' }}
                            </td>
                            <td class="px-6 py-4 text-zinc-500 whitespace-nowrap">
                                {{ $log->created_at?->diffForHumans() ?? '-' }}
                            </td>
                            <td class="px-6 py-4 text-end whitespace-nowrap">
                                <flux:dropdown align="end">
                                    <flux:button variant="ghost" size="sm" icon="ellipsis-horizontal" inset="top bottom" />

                                    <flux:menu>
                                        <flux:menu.item icon="eye" wire:click="showDetails({{ $log->id }})">
                                            {{ __('View Detail') }}
                                        </flux:menu.item>
                                    </flux:menu>
                                </flux:dropdown>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-12 text-center text-zinc-500">
                                {{ __('No activity logs found.') }}
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($logs->hasPages())
            <div class="p-4 border-t border-zinc-200 dark:border-zinc-700 bg-zinc-50 dark:bg-zinc-800/30">
                {{ $logs->links() }}
            </div>
        @endif
    </div>

    <!-- Details Modal -->
    <flux:modal wire:model="showLogModal" class="md:w-lg space-y-6">
        <div>
            <flux:heading size="lg">{{ __('Activity Log Details') }}</flux:heading>
            <flux:subheading>{{ __('Detailed information about the selected system event.') }}</flux:subheading>
        </div>

        @if ($selectedLog)
            <div class="space-y-4 text-sm">
                <div class="grid grid-cols-3 gap-2 py-2 border-b border-zinc-100 dark:border-zinc-800">
                    <span class="font-medium text-zinc-500">{{ __('Log ID') }}</span>
                    <span class="col-span-2 text-zinc-800 dark:text-zinc-200 font-mono">#{{ $selectedLog->id }}</span>
                </div>

                <div class="grid grid-cols-3 gap-2 py-2 border-b border-zinc-100 dark:border-zinc-800">
                    <span class="font-medium text-zinc-500">{{ __('User') }}</span>
                    <span class="col-span-2 text-zinc-800 dark:text-zinc-200 flex items-center gap-2">
                        <flux:avatar :name="$selectedLog->user->name ?? 'System'" :initials="optional($selectedLog->user)->initials() ?? 'SYS'" size="xs" />
                        {{ optional($selectedLog->user)->name ?? __('System / Guest') }} ({{ optional($selectedLog->user)->email ?? '-' }})
                    </span>
                </div>

                <div class="grid grid-cols-3 gap-2 py-2 border-b border-zinc-100 dark:border-zinc-800">
                    <span class="font-medium text-zinc-500">{{ __('Action') }}</span>
                    <span class="col-span-2">
                        <span class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-medium bg-zinc-100 dark:bg-zinc-800 text-zinc-800 dark:text-zinc-200 border border-zinc-200 dark:border-zinc-700">
                            {{ $selectedLog->action }}
                        </span>
                    </span>
                </div>

                <div class="grid grid-cols-3 gap-2 py-2 border-b border-zinc-100 dark:border-zinc-800">
                    <span class="font-medium text-zinc-500">{{ __('Description') }}</span>
                    <span class="col-span-2 text-zinc-800 dark:text-zinc-200 whitespace-pre-wrap">
                        {{ $selectedLog->description ?? '-' }}
                    </span>
                </div>

                <div class="grid grid-cols-3 gap-2 py-2 border-b border-zinc-100 dark:border-zinc-800">
                    <span class="font-medium text-zinc-500">{{ __('IP Address') }}</span>
                    <span class="col-span-2 text-zinc-800 dark:text-zinc-200 font-mono">
                        {{ $selectedLog->ip_address ?? '-' }}
                    </span>
                </div>

                <div class="grid grid-cols-3 gap-2 py-2">
                    <span class="font-medium text-zinc-500">{{ __('Timestamp') }}</span>
                    <span class="col-span-2 text-zinc-800 dark:text-zinc-200">
                        {{ $selectedLog->created_at?->format('Y-m-d H:i:s') }} ({{ $selectedLog->created_at?->diffForHumans() }})
                    </span>
                </div>
            </div>
        @endif

        <div class="flex justify-end">
            <flux:modal.close>
                <flux:button variant="primary">{{ __('Close') }}</flux:button>
            </flux:modal.close>
        </div>
    </flux:modal>
</section>
