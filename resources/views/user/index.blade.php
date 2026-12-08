<section class="w-full space-y-6">
    <x-modules.header :title="__('Users')" :description="__('Manage system users, invitations, departments, and roles.')">
        <flux:button variant="primary" icon="plus" wire:click="openModal" size="sm"
            :disabled="!auth()->user()->can('create-users')">
            {{ __('Invite User') }}
        </flux:button>
        <flux:dropdown>
            <flux:button variant="outline" icon="arrow-down-tray" size="sm">
                {{ __('Export') }}
            </flux:button>
            <flux:menu>
                <flux:menu.item wire:click="exportUsers('csv')">{{ __('CSV') }}</flux:menu.item>
                <flux:menu.item wire:click="exportUsers('xlsx')">{{ __('Excel') }}</flux:menu.item>
                <flux:menu.item wire:click="exportUsers('pdf')">{{ __('PDF') }}</flux:menu.item>
            </flux:menu>
        </flux:dropdown>
        <flux:button variant="outline" icon="arrow-up-tray" wire:click="openImportModal" size="sm">
            {{ __('Import CSV') }}
        </flux:button>
    </x-modules.header>


    <x-modules.toolbar :placeholder="__('Search users...')">
        <x-modules.status-switch :current="$trashedFilter" />
    </x-modules.toolbar>

    <x-modules.bulk-actions :selected="$selected">
        @if ($trashedFilter === 'only')
            <flux:modal.trigger name="confirm-user-bulk-restore">
                <flux:button size="sm" variant="primary" class="bg-emerald-600 hover:bg-emerald-500 text-white">
                    {{ __('Restore Selected') }}
                </flux:button>
            </flux:modal.trigger>
            <flux:modal.trigger name="confirm-user-bulk-force-delete">
                <flux:button size="sm" variant="danger">
                    {{ __('Delete Permanently') }}
                </flux:button>
            </flux:modal.trigger>
        @else
            <flux:modal.trigger name="confirm-user-bulk-delete">
                <flux:button size="sm" variant="danger">
                    {{ __('Move to Trash') }}
                </flux:button>
            </flux:modal.trigger>
        @endif
    </x-modules.bulk-actions>

    @include('user.table')
    <x-confirm-modal name="confirm-user-bulk-restore" wireModel="showBulkRestoreModal" :title="__('Restore selected users?')" :description="__('The selected users will be restored.')" wireClick="bulkRestore; $set('showBulkRestoreModal', false)" :buttonText="__('Restore')" variant="primary" />
    <x-confirm-modal name="confirm-user-bulk-force-delete" wireModel="showBulkForceDeleteModal" :title="__('Permanently delete selected users?')" :description="__('This action cannot be undone.')" wireClick="bulkForceDelete; $set('showBulkForceDeleteModal', false)" :buttonText="__('Delete Permanently')" variant="danger" />
    <x-confirm-modal name="confirm-user-bulk-delete" wireModel="showBulkDeleteModal" :title="__('Move selected users to Trash?')" :description="__('These users will be moved to the Trash Bin and can be restored later.')" wireClick="bulkDelete; $set('showBulkDeleteModal', false)" :buttonText="__('Move to Trash')" variant="danger" />


    @include('user.modal')
    <x-confirm-modal name="confirm-user-delete" :title="__('Move user to the Trash Bin?')"
        :description="__('This user will be moved to the Trash Bin and can be restored later. They will no longer be able to sign in.')"
        wireClick="deleteConfirmed" :buttonText="__('Move to Trash')" />
    <x-confirm-modal name="confirm-user-restore" wireModel="showRestoreModal" :title="__('Restore user?')"
        :description="__('This user will be restored and appear in the users list again.')" wireClick="restoreConfirmed"
        :buttonText="__('Restore')" variant="primary" />
    <x-confirm-modal name="confirm-user-force-delete" wireModel="showForceDeleteModal" :title="__('Permanently delete user?')"
        :description="__('This action cannot be undone. The user will be permanently removed and cannot sign in again.')"
        wireClick="forceDeleteConfirmed" :buttonText="__('Delete Permanently')" />
