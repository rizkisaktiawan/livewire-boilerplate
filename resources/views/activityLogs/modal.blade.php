<!-- Details Modal -->
<flux:modal wire:model="showLogModal" class="md:w-xl">
    <div class="space-y-6">
        <div>
            <flux:heading size="lg">{{ __('Activity Log Details') }}</flux:heading>
            <flux:text class="mt-2">{{ __('Detailed information and system payload for the selected event.') }}
            </flux:text>
        </div>

        @if ($selectedLog)
            <div class="space-y-4 text-xs">
                <!-- Top Summary Card: ID, Action, IP -->
                <div
                    class="grid grid-cols-2 sm:grid-cols-3 gap-3 p-3.5 rounded-xl bg-zinc-50 dark:bg-zinc-900/60 border border-zinc-200/80 dark:border-zinc-800">
                    <div>
                        <span class="text-zinc-400 block font-medium">{{ __('Log ID') }}</span>
                        <span
                            class="font-mono font-semibold text-zinc-900 dark:text-zinc-100 mt-0.5 block">#{{ $selectedLog->id }}</span>
                    </div>
                    <div>
                        <span class="text-zinc-400 block font-medium">{{ __('Action') }}</span>
                        <span class="mt-0.5 inline-block">
                            <flux:badge size="sm" variant="subtle">{{ $selectedLog->action }}</flux:badge>
                        </span>
                    </div>
                    <div class="col-span-2 sm:col-span-1">
                        <span class="text-zinc-400 block font-medium">{{ __('IP Address') }}</span>
                        <span
                            class="font-mono text-zinc-900 dark:text-zinc-100 mt-0.5 block">{{ $selectedLog->ip_address ?? '-' }}</span>
                    </div>
                </div>

                <!-- User Information Card -->
                <div
                    class="p-3.5 rounded-xl bg-zinc-50 dark:bg-zinc-900/60 border border-zinc-200/80 dark:border-zinc-800 space-y-2">
                    <span class="text-zinc-400 block font-medium">{{ __('Causer / User') }}</span>
                    <div class="flex items-center gap-3">
                        <flux:avatar :name="$selectedLog->user->name ?? 'System'"
                            :initials="optional($selectedLog->user)->initials() ?? 'SYS'" size="sm" />
                        <div>
                            <div class="font-semibold text-zinc-900 dark:text-zinc-100">
                                {{ optional($selectedLog->user)->name ?? __('System / Guest') }}</div>
                            <div class="text-zinc-500 font-mono text-[11px]">
                                {{ optional($selectedLog->user)->email ?? __('No email associated') }}</div>
                        </div>
                    </div>
                </div>

                <!-- Description Card -->
                <div
                    class="p-3.5 rounded-xl bg-zinc-50 dark:bg-zinc-900/60 border border-zinc-200/80 dark:border-zinc-800 space-y-2">
                    <span class="text-zinc-400 block font-medium">{{ __('Description / Activity Details') }}</span>
                    <p
                        class="text-zinc-900 dark:text-zinc-100 whitespace-pre-wrap leading-relaxed font-mono bg-white dark:bg-zinc-950 p-2.5 rounded-lg border border-zinc-200 dark:border-zinc-800 max-h-40 overflow-y-auto">
                        {{ $selectedLog->description ?? '-' }}</p>
                </div>

                <!-- Timestamp Footer info -->
                <div class="flex justify-between items-center px-1 text-[11px] text-zinc-500">
                    <span>{{ __('Recorded at') }}</span>
                    <span class="font-medium text-zinc-700 dark:text-zinc-300">
                        @datetime($selectedLog->created_at) ({{ $selectedLog->created_at?->diffForHumans() }})
                    </span>
                </div>
            </div>
        @endif

        <div class="flex">
            <flux:spacer />
            <flux:modal.close>
                <flux:button variant="primary" size="sm">{{ __('Close') }}</flux:button>
            </flux:modal.close>
        </div>
    </div>
</flux:modal>
