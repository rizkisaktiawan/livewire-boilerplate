<section class="w-full space-y-6">
    <x-modules.header :title="__('Departments')" :description="__('Manage organizational units and departments.')">
        <flux:button variant="primary" icon="plus" wire:click="openModal" size="sm"
            :disabled="!auth()->user()->can('create-departments')">
            {{ __('Add Department') }}
        </flux:button>
    </x-modules.header>

    <x-modules.toolbar :placeholder="__('Search departments...')">
        <x-modules.view-switch :is-tree="$isTree" />
        <x-modules.status-switch :current="$trashedFilter" />
    </x-modules.toolbar>

    <x-modules.bulk-action-bar :selected="$selected" :trashed-filter="$trashedFilter" restore-trigger="confirm-department-bulk-restore"
        force-delete-trigger="confirm-department-bulk-force-delete" delete-trigger="confirm-department-bulk-delete" />

    <?php if (!$isTree): ?>
    @include('department.table')
    <?php else: ?>
    @include('department.tree')
    <?php endif; ?>

    @include('department.modal')
    <x-modules.confirm-modals prefix="department" :resource-singular="__('department')" :resource-plural="__('departments')" delete-action="deleteConfirmed"
        :single-delete-description="__('The department will be moved to the Trash Bin and can be restored later. Departments that still have users or sub-departments cannot be moved to the Trash Bin.')"
        :single-force-delete-description="__('This action cannot be undone. The department will be permanently removed; its users will be left without a department and its sub-departments will become top-level.')" />
</section>
