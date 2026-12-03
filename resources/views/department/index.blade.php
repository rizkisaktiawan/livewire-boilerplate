<section class="w-full space-y-6">
    <x-modules.header :title="__('Departments')" :description="__('Manage organizational units and departments.')">
        <flux:button variant="primary" icon="plus" wire:click="openModal" size="sm"
            :disabled="!auth()->user()->can('create-departments')">
            {{ __('Add Department') }}
        </flux:button>
    </x-modules.header>

    <x-modules.flash />

    <x-modules.toolbar :placeholder="__('Search departments...')">
        <x-modules.view-switch :is-tree="$isTree" />
        <x-modules.status-switch :current="$trashedFilter" />
    </x-modules.toolbar>

    <x-modules.bulk-actions :selected="$selected">
        @if ($trashedFilter === 'only')
            <flux:button size="sm" variant="primary" wire:click="bulkRestore"
                class="bg-emerald-600 hover:bg-emerald-500 text-white">
                {{ __('Restore Selected') }}
            </flux:button>
            <flux:button size="sm" variant="danger" wire:click="bulkForceDelete"
                wire:confirm="{{ __('Permanently delete the selected departments? This cannot be undone.') }}">
                {{ __('Delete Permanently') }}
            </flux:button>
        @else
            <flux:button size="sm" variant="danger" wire:click="bulkDelete"
                wire:confirm="{{ __('Move the selected departments to the Trash Bin? You can restore them later.') }}">
                {{ __('Move to Trash') }}
            </flux:button>
        @endif
    </x-modules.bulk-actions>

    <?php if (!$isTree): ?>
    @include('department.table')
    <?php else: ?>
    @include('department.tree')
    <?php endif; ?>

    @include('department.modal')
    <x-confirm-modal name="confirm-department-delete" :title="__('Move department to the Trash Bin?')"
        :description="__('The department will be moved to the Trash Bin and can be restored later. Departments that still have users or sub-departments cannot be moved to the Trash Bin.')"
        wireClick="deleteConfirmed" :buttonText="__('Move to Trash')" />
    <x-confirm-modal name="confirm-department-restore" wireModel="showRestoreModal" :title="__('Restore department?')"
        :description="__('The department will be restored and appear in the departments list again.')" wireClick="restoreConfirmed"
        :buttonText="__('Restore')" variant="primary" />
    <x-confirm-modal name="confirm-department-force-delete" wireModel="showForceDeleteModal" :title="__('Permanently delete department?')"
        :description="__('This action cannot be undone. The department will be permanently removed; its users will be left without a department and its sub-departments will become top-level.')"
        wireClick="forceDeleteConfirmed" :buttonText="__('Delete Permanently')" />
</section>
