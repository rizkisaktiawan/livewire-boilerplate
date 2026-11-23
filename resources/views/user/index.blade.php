<section class="w-full space-y-6">
    <x-modules.header :title="__('Users')" :description="__('Manage system users, invitations, departments, and roles.')" :button-text="__('Invite User')">
        <flux:button variant="outline" icon="arrow-down-tray" wire:click="exportUsers" size="sm">
            {{ __('Export CSV') }}
        </flux:button>
        <flux:button variant="outline" icon="arrow-up-tray" wire:click="openImportModal" size="sm">
            {{ __('Import CSV') }}
        </flux:button>
    </x-modules.header>

    <x-modules.flash />

    <x-modules.filters :placeholder="__('Search users...')" :activeLabel="__('Active Users')" />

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
</section>
