<section class="w-full space-y-6">
    <x-modules.header :title="__('Activity Logs')" :description="__('Monitor system activity, user actions, and audit trails.')">
        <flux:button variant="outline" icon="arrow-down-tray" wire:click="exportLogs" size="sm">
            {{ __('Export CSV') }}
        </flux:button>
    </x-modules.header>

    <x-modules.flash />

    <div
        class="flex flex-col sm:flex-row items-center justify-between gap-4 bg-white dark:bg-zinc-900 p-4 rounded-xl border border-zinc-200 dark:border-zinc-800 shadow-xs">
        <div class="w-full sm:max-w-sm">
            <flux:input wire:model.live.debounce.300ms="search" icon="magnifying-glass"
                :placeholder="__('Search activity logs...')" />
        </div>
    </div>

    @include('activityLogs.table')

    @include('activityLogs.modal')
</section>