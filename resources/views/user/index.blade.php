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
                wire:confirm="{{ __('Are you sure you want to permanently delete selected items?') }}">
                {{ __('Force Delete') }}
            </flux:button>
        @else
            <flux:button size="sm" variant="danger" wire:click="bulkDelete"
                wire:confirm="{{ __('Are you sure you want to move selected items to trash?') }}">
                {{ __('Delete Selected') }}
            </flux:button>
        @endif
    </x-modules.bulk-actions>

    @include('user.table')

    @include('user.modal')
    <x-confirm-modal name="confirm-user-delete" :title="__('Delete user?')" :description="__('You are about to delete this user. This action cannot be reversed.')" wireClick="deleteConfirmed"
        buttonText="Delete user" />
    <x-confirm-modal name="confirm-user-restore" wireModel="showRestoreModal" :title="__('Restore user?')" :description="__('This user will be restored and made active again.')"
        wireClick="restoreConfirmed" buttonText="Restore" variant="primary" />
    <x-confirm-modal name="confirm-user-force-delete" wireModel="showForceDeleteModal" :title="__('Permanently delete user?')"
        :description="__('This action cannot be undone and will permanently remove this user.')" wireClick="forceDeleteConfirmed" buttonText="Permanently Delete" />
