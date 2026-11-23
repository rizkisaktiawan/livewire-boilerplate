<section class="w-full space-y-6">
    <x-modules.header :title="__('Roles & Permissions')" :description="__('Manage system roles and assign granular module permissions.')" :button-text="__('Add Role')" />

    <x-modules.flash />

    <x-modules.filters :placeholder="__('Search roles...')" :activeLabel="__('Active Roles')" />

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
</section>
