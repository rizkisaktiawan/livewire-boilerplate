@props([
    'selected' => [],
    'trashedFilter' => 'default',
    'restoreTrigger' => '',
    'forceDeleteTrigger' => '',
    'deleteTrigger' => '',
    'restoreLabel' => __('Restore Selected'),
    'forceDeleteLabel' => __('Delete Permanently'),
    'deleteLabel' => __('Move to Trash'),
])

<x-modules.bulk-actions :selected="$selected">
    @if ($trashedFilter === 'only')
        <flux:modal.trigger name="{{ $restoreTrigger }}">
            <flux:button size="sm" variant="primary" class="bg-emerald-600 hover:bg-emerald-500 text-white">
                {{ $restoreLabel }}
            </flux:button>
        </flux:modal.trigger>
        <flux:modal.trigger name="{{ $forceDeleteTrigger }}">
            <flux:button size="sm" variant="danger">
                {{ $forceDeleteLabel }}
            </flux:button>
        </flux:modal.trigger>
    @else
        <flux:modal.trigger name="{{ $deleteTrigger }}">
            <flux:button size="sm" variant="danger">
                {{ $deleteLabel }}
            </flux:button>
        </flux:modal.trigger>
    @endif
</x-modules.bulk-actions>
