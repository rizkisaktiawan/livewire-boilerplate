<section class="w-full space-y-6">
    <x-modules.header :title="__('Activity Logs')" :description="__('Monitor system activity, user actions, and audit trails.')" />

    <div class="flex flex-col sm:flex-row items-center justify-between gap-4">
        <div class="w-full sm:max-w-sm">
            <flux:input wire:model.live.debounce.300ms="search" icon="magnifying-glass"
                placeholder="{{ __('Search activity logs...') }}" />
        </div>
        <div>
            <flux:button variant="outline" size="sm" icon="arrow-down-tray" wire:click="exportLogs">
                {{ __('Export CSV') }}
            </flux:button>
        </div>
    </div>

    @include('activityLogs.table')

    @include('activityLogs.modal')
</section>
