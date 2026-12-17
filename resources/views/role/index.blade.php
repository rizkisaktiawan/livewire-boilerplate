<section class="w-full space-y-6">
    <x-modules.header :title="__('Roles & Permissions')" :description="__('Manage system roles and assign granular module permissions.')">
        <flux:button variant="primary" icon="plus" wire:click="openModal" size="sm"
            :disabled="!auth()->user()->can('create-roles')">
            {{ __('Add Role') }}
        </flux:button>
    </x-modules.header>

    <x-modules.toolbar :placeholder="__('Search roles...')">
        <x-modules.status-switch :current="$trashedFilter" />
    </x-modules.toolbar>

    <x-modules.bulk-action-bar :selected="$selected" :trashed-filter="$trashedFilter" restore-trigger="confirm-role-bulk-restore"
        force-delete-trigger="confirm-role-bulk-force-delete" delete-trigger="confirm-role-bulk-delete" />

    @include('role.table')

    @include('role.modal')
    <x-modules.confirm-modals 
        prefix="role" 
        :resource-singular="__('role')" 
        :resource-plural="__('roles')"
        delete-action="deleteConfirmed"
        single-delete-description="__('The role will be moved to the Trash Bin and can be restored later. Roles assigned to users cannot be moved to the Trash Bin.')"
        single-force-delete-description="__('This action cannot be undone. The role will be permanently removed and its permission assignments deleted.')"
    />
</section>
