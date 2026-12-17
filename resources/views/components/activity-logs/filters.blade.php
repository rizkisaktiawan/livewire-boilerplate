@props(['users', 'subjectTypes', 'activeFilterCount' => 0, 'dateRangePreset' => ''])

@php
    $presets = [
        ['label' => __('24h'), 'action' => "setDateRange('24h')", 'active' => $dateRangePreset === '24h'],
        ['label' => __('7 days'), 'action' => "setDateRange('7d')", 'active' => $dateRangePreset === '7d'],
        ['label' => __('30 days'), 'action' => "setDateRange('30d')", 'active' => $dateRangePreset === '30d'],
        ['label' => __('All time'), 'action' => "setDateRange('all')", 'active' => $dateRangePreset === 'all'],
    ];
@endphp

<div data-modules-toolbar
    class="bg-white dark:bg-zinc-900 border border-zinc-200/80 dark:border-zinc-800/80 rounded-xl p-4 space-y-4 shadow-xs transition-all duration-200">
    <!-- Top Row: Search Input & Quick Range Presets / Clear Filters -->
    <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-3">
        <div class="w-full sm:max-w-sm" data-modules-search>
            <flux:input icon="magnifying-glass" wire:model.live.debounce.300ms="search"
                placeholder="{{ __('Search activity logs...') }}" aria-label="{{ __('Search activity logs...') }}"
                role="searchbox" enterkeyhint="search" autocomplete="off" class="w-full" clearable />
        </div>

        <div class="flex items-center justify-between md:justify-end gap-3">
            @if ($activeFilterCount > 0)
                <flux:button variant="ghost" size="xs" wire:click="clearFilters" icon="x-mark"
                    class="text-zinc-500 hover:text-zinc-800 dark:text-zinc-400 dark:hover:text-white transition-colors">
                    {{ __('Clear Filters') }}
                    <span
                        class="inline-flex items-center justify-center px-1.5 py-0.5 ms-1 text-xs font-semibold bg-zinc-100 dark:bg-zinc-800 text-zinc-700 dark:text-zinc-300 rounded-full">
                        {{ $activeFilterCount }}
                    </span>
                </flux:button>
            @endif

            <div class="flex items-center gap-2">
                <span class="text-xs text-zinc-400 dark:text-zinc-500 hidden sm:inline">{{ __('Range:') }}</span>
                <x-modules.segmented :aria-label="__('Quick date range')" :options="$presets" />
            </div>
        </div>
    </div>

    <!-- Bottom Row: Filter Dropdowns & Dates -->
    <div
        class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3 pt-3 border-t border-zinc-100 dark:border-zinc-800/60">
        <!-- User Filter -->
        <div class="space-y-1">
            <flux:select wire:model.live="filterUser" placeholder="{{ __('All users') }}" class="w-full">
                <flux:select.option value="">{{ __('All users') }}</flux:select.option>
                @foreach ($users as $user)
                    <flux:select.option value="{{ $user->id }}">{{ $user->name }}</flux:select.option>
                @endforeach
            </flux:select>
        </div>

        <!-- Model Filter -->
        <div class="space-y-1">
            <flux:select wire:model.live="filterModel" placeholder="{{ __('All models') }}" class="w-full">
                <flux:select.option value="">{{ __('All models') }}</flux:select.option>
                @foreach ($subjectTypes as $subjectType)
                    <flux:select.option value="{{ $subjectType }}">{{ class_basename($subjectType) }}
                    </flux:select.option>
                @endforeach
            </flux:select>
        </div>

        <!-- Date From -->
        <div class="space-y-1">
            <flux:input wire:model.live="filterDateFrom" type="date" placeholder="{{ __('From date') }}"
                class="w-full" />
        </div>

        <!-- Date To -->
        <div class="space-y-1">
            <flux:input wire:model.live="filterDateTo" type="date" placeholder="{{ __('To date') }}"
                class="w-full" />
        </div>
    </div>
</div>
