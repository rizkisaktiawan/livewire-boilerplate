@props([
    'prefix' => 'resource',
    'resourceSingular' => __('record'),
    'resourcePlural' => __('records'),
    'bulkRestoreAction' => "bulkRestore; \$set('showBulkRestoreModal', false)",
    'bulkForceDeleteAction' => "bulkForceDelete; \$set('showBulkForceDeleteModal', false)",
    'bulkDeleteAction' => "bulkDelete; \$set('showBulkDeleteModal', false)",
    'deleteAction' => 'deleteConfirmedAction',
    'restoreAction' => 'restoreConfirmed',
    'forceDeleteAction' => 'forceDeleteConfirmed',
    'singleDeleteDescription' => null,
    'singleForceDeleteDescription' => null,
])

<x-confirm-modal name="confirm-{{ $prefix }}-bulk-restore" wireModel="showBulkRestoreModal" 
    :title="__('Restore selected :resource?', ['resource' => $resourcePlural])"
    :description="__('The selected :resource will be restored.', ['resource' => $resourcePlural])" 
    wireClick="{!! $bulkRestoreAction !!}" 
    :buttonText="__('Restore')"
    variant="primary" />

<x-confirm-modal name="confirm-{{ $prefix }}-bulk-force-delete" wireModel="showBulkForceDeleteModal" 
    :title="__('Permanently delete selected :resource?', ['resource' => $resourcePlural])"
    :description="__('This action cannot be undone.')" 
    wireClick="{!! $bulkForceDeleteAction !!}" 
    :buttonText="__('Delete Permanently')"
    variant="danger" />

<x-confirm-modal name="confirm-{{ $prefix }}-bulk-delete" wireModel="showBulkDeleteModal" 
    :title="__('Move selected :resource to Trash?', ['resource' => $resourcePlural])"
    :description="__('These :resource will be moved to the Trash Bin and can be restored later.', ['resource' => $resourcePlural])" 
    wireClick="{!! $bulkDeleteAction !!}" 
    :buttonText="__('Move to Trash')"
    variant="danger" />

<x-confirm-modal name="confirm-{{ $prefix }}-delete" wireModel="showDeleteModal" 
    :title="__('Move :resource to the Trash Bin?', ['resource' => $resourceSingular])" 
    :description="$singleDeleteDescription ?? __('The :resource will be moved to the Trash Bin and can be restored later.', ['resource' => $resourceSingular])" 
    wireClick="{{ $deleteAction }}"
    :buttonText="__('Move to Trash')" />

<x-confirm-modal name="confirm-{{ $prefix }}-restore" wireModel="showRestoreModal" 
    :title="__('Restore :resource?', ['resource' => $resourceSingular])" 
    :description="__('The :resource will be restored and appear in the list again.', ['resource' => $resourceSingular])"
    wireClick="{{ $restoreAction }}" 
    :buttonText="__('Restore')" 
    variant="primary" />

<x-confirm-modal name="confirm-{{ $prefix }}-force-delete" wireModel="showForceDeleteModal" 
    :title="__('Permanently delete :resource?', ['resource' => $resourceSingular])"
    :description="$singleForceDeleteDescription ?? __('This action cannot be undone. The :resource will be permanently removed.', ['resource' => $resourceSingular])" 
    wireClick="{{ $forceDeleteAction }}" 
    :buttonText="__('Delete Permanently')" />
