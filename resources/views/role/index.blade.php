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

    @include('role.table')

    @include('role.modal')
    <x-confirm-modal name="confirm-role-delete" :title="__('Delete role?')" :description="__('You are about to delete this role. This action cannot be reversed.')" wireClick="deleteConfirmed"
        buttonText="Delete role" />
    <x-confirm-modal name="confirm-role-restore" wireModel="showRestoreModal" :title="__('Restore role?')" :description="__('This role will be restored and made active again.')"
        wireClick="restoreConfirmed" buttonText="Restore" variant="primary" />
    <x-confirm-modal name="confirm-role-force-delete" wireModel="showForceDeleteModal" :title="__('Permanently delete role?')"
        :description="__('This action cannot be undone and will permanently remove this role.')" wireClick="forceDeleteConfirmed" buttonText="Permanently Delete" />
</section>
