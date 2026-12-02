@props(['search' => '', 'label' => __('No records found.')])

@php($isSearching = filled($search))

<div class="flex flex-col items-center justify-center gap-2">
    @if ($isSearching)
        <p class="text-sm text-zinc-500 dark:text-zinc-400">
            {{ __('No results for ":search".', ['search' => $search]) }}
        </p>

        <flux:button size="sm" variant="subtle" icon="x-mark" wire:click="clearSearch">
            {{ __('Clear search') }}
        </flux:button>
    @else
        <p class="text-sm text-zinc-500 dark:text-zinc-400">{{ $label }}</p>
    @endif
</div>
