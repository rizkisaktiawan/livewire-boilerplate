@props([
    'users',
    'subjectTypes',
    'activeFilterCount' => 0,
    'dateRangePreset' => '',
])

@php
    $presets = [
        ['label' => __('24h'), 'action' => "setDateRange('24h')", 'active' => $dateRangePreset === '24h'],
        ['label' => __('7 days'), 'action' => "setDateRange('7d')", 'active' => $dateRangePreset === '7d'],
        ['label' => __('30 days'), 'action' => "setDateRange('30d')", 'active' => $dateRangePreset === '30d'],
        ['label' => __('All time'), 'action' => "setDateRange('all')", 'active' => $dateRangePreset === 'all'],
    ];
@endphp

<div class="rounded-xl border border-zinc-200 dark:border-zinc-800 bg-white dark:bg-zinc-900 p-4 shadow-xs space-y-4">
    <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-3">
        <div class="flex items-center gap-2">
            <flux:icon name="funnel" class="size-4 text-zinc-500" />
            <span class="text-xs font-semibold uppercase tracking-wider text-zinc-500 dark:text-zinc-400">
                {{ __('Filters') }}
            </span>
            @if ($activeFilterCount > 0)
                <flux:badge size="sm" variant="subtle">
                    {{ __(':count active', ['count' => $activeFilterCount]) }}
                </flux:badge>
                <flux:button wire:click="clearFilters" variant="subtle" size="sm" icon="x-mark">
                    {{ __('Reset') }}
                </flux:button>
            @endif
        </div>

        <div class="flex flex-col sm:flex-row sm:items-center gap-2">
            <span class="text-[11px] text-zinc-400 dark:text-zinc-500">{{ __('Quick range:') }}</span>
            <x-modules.segmented :aria-label="__('Quick date range')" :options="$presets" />
        </div>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
        <div class="space-y-1">
            <label for="filter-user" class="text-[11px] font-medium text-zinc-500 dark:text-zinc-400">
                {{ __('User') }}
            </label>
            <flux:select wire:model.live="filterUser" id="filter-user" size="sm">
                <option value="">{{ __('All users') }}</option>
                @foreach ($users as $user)
                    <option value="{{ $user->id }}">{{ $user->name }}</option>
                @endforeach
            </flux:select>
        </div>

        <div class="space-y-1">
            <label for="filter-model" class="text-[11px] font-medium text-zinc-500 dark:text-zinc-400">
                {{ __('Model') }}
            </label>
            <flux:select wire:model.live="filterModel" id="filter-model" size="sm">
                <option value="">{{ __('All models') }}</option>
                @foreach ($subjectTypes as $subjectType)
                    <option value="{{ $subjectType }}">{{ class_basename($subjectType) }}</option>
                @endforeach
            </flux:select>
        </div>

        <div class="grid grid-cols-2 gap-3 sm:col-span-2 lg:col-span-2">
            <div class="space-y-1">
                <label for="filter-date-from" class="text-[11px] font-medium text-zinc-500 dark:text-zinc-400">
                    {{ __('From') }}
                </label>
                <flux:input wire:model.live="filterDateFrom" id="filter-date-from" type="date" size="sm" />
            </div>
            <div class="space-y-1">
                <label for="filter-date-to" class="text-[11px] font-medium text-zinc-500 dark:text-zinc-400">
                    {{ __('To') }}
                </label>
                <flux:input wire:model.live="filterDateTo" id="filter-date-to" type="date" size="sm" />
            </div>
        </div>
    </div>
</div>
