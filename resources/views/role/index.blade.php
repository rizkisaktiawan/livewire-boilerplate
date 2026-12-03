<section class="w-full space-y-6">
    <x-modules.header :title="__('Roles & Permissions')" :description="__('Manage system roles and assign granular module permissions.')">
        <flux:button variant="primary" icon="plus" wire:click="openModal" size="sm"
            :disabled="!auth()->user()->can('create-roles')">
            {{ __('Add Role') }}
        </flux:button>
    </x-modules.header>

    <x-modules.flash />

    <x-modules.toolbar :placeholder="__('Search roles...')">
        <x-modules.status-switch :current="$trashedFilter" />
    </x-modules.toolbar>

    <x-modules.bulk-actions :selected="$selected">
        @if ($trashedFilter === 'only')
            <flux:button size="sm" variant="primary" wire:click="bulkRestore"
                class="bg-emerald-600 hover:bg-emerald-500 text-white">
                {{ __('Restore Selected') }}
            </flux:button>
            <flux:button size="sm" variant="danger" wire:click="bulkForceDelete"
                wire:confirm="{{ __('Permanently delete the selected roles? This cannot be undone.') }}">
                {{ __('Delete Permanently') }}
            </flux:button>
        @else
            <flux:button size="sm" variant="danger" wire:click="bulkDelete"
                wire:confirm="{{ __('Move the selected roles to the Trash Bin? You can restore them later.') }}">
                {{ __('Move to Trash') }}
            </flux:button>
        @endif
    </x-modules.bulk-actions>

    @include('role.table')

    @include('role.modal')
    <x-confirm-modal name="confirm-role-delete" :title="__('Move role to the Trash Bin?')"
        :description="__('The role will be moved to the Trash Bin and can be restored later. Roles assigned to users cannot be moved to the Trash Bin.')"
        wireClick="deleteConfirmed" :buttonText="__('Move to Trash')" />
    <x-confirm-modal name="confirm-role-restore" wireModel="showRestoreModal" :title="__('Restore role?')"
        :description="__('The role will be restored and appear in the roles list again.')" wireClick="restoreConfirmed"
        :buttonText="__('Restore')" variant="primary" />
    <x-confirm-modal name="confirm-role-force-delete" wireModel="showForceDeleteModal" :title="__('Permanently delete role?')"
        :description="__('This action cannot be undone. The role will be permanently removed and its permission assignments deleted.')"
        wireClick="forceDeleteConfirmed" :buttonText="__('Delete Permanently')" />
</section>
