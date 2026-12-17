@props([
    'departments' => [],
    'roles' => [],
    'activeFilterCount' => 0,
    'trashedFilter' => '',
])

<div data-modules-toolbar
    class="bg-white dark:bg-zinc-900 border border-zinc-200/80 dark:border-zinc-800/80 rounded-xl p-4 space-y-4 shadow-xs transition-all duration-200">
    <!-- Top Row: Search Input & Status Switch / Clear Filters -->
    <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-3">
        <div class="w-full sm:max-w-sm" data-modules-search>
            <flux:input icon="magnifying-glass" wire:model.live.debounce.300ms="search"
                placeholder="{{ __('Search users by name or email...') }}" aria-label="{{ __('Search users...') }}"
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

            <x-modules.status-switch :current="$trashedFilter" />
        </div>
    </div>

    <!-- Bottom Row: Filter Dropdowns -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 pt-3 border-t border-zinc-100 dark:border-zinc-800/60">
        <!-- Department Filter -->
        <div>
            <flux:select wire:model.live="filterDepartment" placeholder="{{ __('All departments') }}" class="w-full">
                <flux:select.option value="">{{ __('All departments') }}</flux:select.option>
                @foreach ($departments as $dept)
                    <flux:select.option value="{{ $dept->id }}">{{ $dept->name }}</flux:select.option>
                @endforeach
            </flux:select>
        </div>

        <!-- Role Filter -->
        <div>
            <flux:select wire:model.live="filterRole" placeholder="{{ __('All roles') }}" class="w-full">
                <flux:select.option value="">{{ __('All roles') }}</flux:select.option>
                @foreach ($roles as $role)
                    <flux:select.option value="{{ $role->id }}">{{ $role->name }}</flux:select.option>
                @endforeach
            </flux:select>
        </div>

        <!-- Status Filter -->
        <div>
            <flux:select wire:model.live="filterStatus" placeholder="{{ __('All statuses') }}" class="w-full">
                <flux:select.option value="">{{ __('All statuses') }}</flux:select.option>
                <flux:select.option value="1">{{ __('Active') }}</flux:select.option>
                <flux:select.option value="0">{{ __('Inactive') }}</flux:select.option>
            </flux:select>
        </div>
    </div>
</div>
