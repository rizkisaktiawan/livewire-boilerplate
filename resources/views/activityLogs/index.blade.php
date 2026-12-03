<section class="w-full space-y-6">
    <x-modules.header :title="__('Activity Logs')" :description="__('Monitor system activity, user actions, and audit trails.')">
        <flux:dropdown>
            <flux:button variant="outline" icon="arrow-down-tray" size="sm">
                {{ __('Export') }}
            </flux:button>
            <flux:menu>
                <flux:menu.item wire:click="exportLogs('csv')">{{ __('CSV') }}</flux:menu.item>
                <flux:menu.item wire:click="exportLogs('xlsx')">{{ __('Excel') }}</flux:menu.item>
                <flux:menu.item wire:click="exportLogs('pdf')">{{ __('PDF') }}</flux:menu.item>
            </flux:menu>
        </flux:dropdown>
    </x-modules.header>

    <x-modules.flash />

    <x-modules.toolbar :placeholder="__('Search activity logs...')" />

    <x-activity-logs.filters :users="$users" :subject-types="$subjectTypes"
        :active-filter-count="$activeFilterCount" :date-range-preset="$dateRangePreset" />

    @include('activityLogs.table')

    @include('activityLogs.modal')
</section>
