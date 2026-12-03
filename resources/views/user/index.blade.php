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

    <x-modules.flash />

    <x-modules.toolbar :placeholder="__('Search users...')">
        <x-modules.status-switch :current="$trashedFilter" />
    </x-modules.toolbar>

    <x-modules.bulk-actions :selected="$selected">
        @if ($trashedFilter === 'only')
            <flux:button size="sm" variant="primary" wire:click="bulkRestore"
                class="bg-emerald-600 hover:bg-emerald-500 text-white">
                {{ __('Restore Selected') }}
            </flux:button>
            <flux:button size="sm" variant="danger" wire:click="bulkForceDelete"
                wire:confirm="{{ __('Permanently delete the selected users? This cannot be undone.') }}">
                {{ __('Delete Permanently') }}
            </flux:button>
        @else
            <flux:button size="sm" variant="danger" wire:click="bulkDelete"
                wire:confirm="{{ __('Move the selected users to the Trash Bin? You can restore them later.') }}">
                {{ __('Move to Trash') }}
            </flux:button>
        @endif
    </x-modules.bulk-actions>

    @include('user.table')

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
