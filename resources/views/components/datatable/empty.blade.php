@props([
    'colspan',
    'search' => '',
    'label' => __('No records found.'),
    'filterAction' => null,
    'filterLabel' => null,
])

<tr>
    <td colspan="{{ $colspan }}" class="px-6 py-12 text-center text-zinc-500">
        <x-modules.no-results :search="$search" :label="$label" />

        @if ($filterAction && $filterLabel && ! filled($search))
            <flux:button size="sm" variant="subtle" icon="x-mark" wire:click="{{ $filterAction }}" class="mt-2">
                {{ $filterLabel }}
            </flux:button>
        @endif
    </td>
</tr>
