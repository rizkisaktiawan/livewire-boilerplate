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

    <x-modules.bulk-action-bar :selected="$selected" :trashed-filter="$trashedFilter" restore-trigger="confirm-user-bulk-restore"
        force-delete-trigger="confirm-user-bulk-force-delete" delete-trigger="confirm-user-bulk-delete" />

    @include('user.table')


    @include('user.modal')
    <x-modules.confirm-modals 
        prefix="user" 
        :resource-singular="__('user')" 
        :resource-plural="__('users')"
        delete-action="deleteConfirmed"
        single-delete-description="__('This user will be moved to the Trash Bin and can be restored later. They will no longer be able to sign in.')"
        single-force-delete-description="__('This action cannot be undone. The user will be permanently removed and cannot sign in again.')"
    />
