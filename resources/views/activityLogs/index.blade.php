<section class="w-full space-y-6">
    <x-modules.header :title="__('Activity Logs')" :description="__('Monitor system activity, user actions, and audit trails.')">
        <flux:button variant="outline" icon="arrow-down-tray" wire:click="exportLogs" size="sm">
            {{ __('Export CSV') }}
        </flux:button>
    </x-modules.header>

    <x-modules.flash />

    <x-modules.toolbar :placeholder="__('Search activity logs...')" />

    @include('activityLogs.table')

    @include('activityLogs.modal')
</section>