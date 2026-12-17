<section class="w-full space-y-6">
    <x-modules.header :title="__('Business Units')" :description="__('Manage business units, divisions, and hierarchical entities.')">
        <flux:button variant="primary" icon="plus" wire:click="openModal" size="sm"
            :disabled="!auth()->user()->can('create-business-units')">
            {{ __('Add Business Unit') }}
        </flux:button>
    </x-modules.header>

    <x-modules.toolbar :placeholder="__('Search business units...')">
        <x-modules.view-switch :is-tree="$isTree" />
        <x-modules.status-switch :current="$trashedFilter" />
    </x-modules.toolbar>

    <x-modules.bulk-action-bar :selected="$selected" :trashed-filter="$trashedFilter" restore-trigger="confirm-business-unit-bulk-restore"
        force-delete-trigger="confirm-business-unit-bulk-force-delete"
        delete-trigger="confirm-business-unit-bulk-delete" />

    <?php if (!$isTree): ?>
    @include('business-unit.table')
    <?php else: ?>
    @include('business-unit.tree')
    <?php endif; ?>

    @include('business-unit.modal')
    <x-modules.confirm-modals prefix="business-unit" :resource-singular="__('business unit')" :resource-plural="__('business units')"
        bulk-restore-action="restoreSelected; \$set('showBulkRestoreModal', false)"
        bulk-force-delete-action="forceDeleteSelected; \$set('showBulkForceDeleteModal', false)" />
</section>
