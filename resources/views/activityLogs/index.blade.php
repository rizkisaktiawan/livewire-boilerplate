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

    <x-modules.toolbar :placeholder="__('Search activity logs...')">
        <div class="w-40">
            <flux:select wire:model.live="filterUser" size="sm" :aria-label="__('Filter by user')">
                <option value="">{{ __('All users') }}</option>
                @foreach ($users as $user)
                    <option value="{{ $user->id }}">{{ $user->name }}</option>
                @endforeach
            </flux:select>
        </div>
        <div class="w-44">
            <flux:select wire:model.live="filterModel" size="sm" :aria-label="__('Filter by model')">
                <option value="">{{ __('All models') }}</option>
                @foreach ($subjectTypes as $subjectType)
                    <option value="{{ $subjectType }}">{{ class_basename($subjectType) }}</option>
                @endforeach
            </flux:select>
        </div>
        <flux:input wire:model.live="filterDateFrom" type="date" size="sm" :aria-label="__('From date')" />
        <flux:input wire:model.live="filterDateTo" type="date" size="sm" :aria-label="__('To date')" />
        <flux:button wire:click="clearFilters" variant="ghost" size="sm">{{ __('Reset') }}</flux:button>
    </x-modules.toolbar>

    @include('activityLogs.table')

    @include('activityLogs.modal')
</section>