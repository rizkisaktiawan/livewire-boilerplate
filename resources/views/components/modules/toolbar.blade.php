@props(['placeholder' => __('Search...'), 'search' => 'search', 'label' => null])

<div data-modules-toolbar
    class="flex flex-col sm:flex-row items-stretch sm:items-center justify-between gap-3 sm:gap-4 bg-white dark:bg-zinc-900 p-4 rounded-xl border border-zinc-200 dark:border-zinc-800 shadow-xs">
    <div class="w-full sm:max-w-sm" data-modules-search>
        <flux:input wire:model.live.debounce.300ms="{{ $search }}" icon="magnifying-glass" clearable
            role="searchbox" enterkeyhint="search" autocomplete="off"
            :placeholder="$placeholder" :aria-label="$label ?? $placeholder" />
    </div>

    @if (! $slot->isEmpty())
        <div class="flex flex-col sm:flex-row sm:flex-wrap items-stretch sm:items-center gap-2 sm:gap-3 w-full sm:w-auto">
            {{ $slot }}
        </div>
    @endif
</div>
