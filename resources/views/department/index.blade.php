<section class="w-full space-y-6">
    <x-modules.header :title="__('Departments')" :description="__('Manage organizational units and departments.')">
        <flux:button variant="primary" icon="plus" wire:click="openModal" size="sm"
            :disabled="!auth()->user()->can('create-departments')">
            {{ __('Add Department') }}
        </flux:button>
    </x-modules.header>

    <x-modules.flash />

    <div
        class="flex flex-col sm:flex-row items-center justify-between gap-4 bg-white dark:bg-zinc-900 p-4 rounded-xl border border-zinc-200 dark:border-zinc-800 shadow-xs">
        <div class="w-full sm:max-w-sm">
            <flux:input wire:model.live.debounce.300ms="search" icon="magnifying-glass"
                :placeholder="__('Search departments...')" />
        </div>

        <div class="flex items-center gap-3 w-full sm:w-auto justify-between sm:justify-end">
            <div
                class="inline-flex p-1 rounded-xl bg-zinc-100 dark:bg-zinc-800/60 border border-zinc-200 dark:border-zinc-700/60 text-xs font-medium">
                <button type="button" wire:click="$set('isTree', false)"
                    class="px-3 py-1.5 rounded-lg transition {{ !$isTree ? 'bg-white dark:bg-zinc-900 text-zinc-900 dark:text-zinc-100 shadow-xs font-semibold' : 'text-zinc-600 dark:text-zinc-400 hover:text-zinc-900' }}">
                    {{ __('Table') }}
                </button>
                <button type="button" wire:click="$set('isTree', true)"
                    class="px-3 py-1.5 rounded-lg transition {{ $isTree ? 'bg-white dark:bg-zinc-900 text-zinc-900 dark:text-zinc-100 shadow-xs font-semibold' : 'text-zinc-600 dark:text-zinc-400 hover:text-zinc-900' }}">
                    {{ __('Tree') }}
                </button>
            </div>

            @if (!$isTree)
                <div
                    class="inline-flex p-1 rounded-xl bg-zinc-100 dark:bg-zinc-800/60 border border-zinc-200 dark:border-zinc-700/60 text-xs font-medium">
                    <button type="button" wire:click="setTrashedFilter('')"
                        class="px-3 py-1.5 rounded-lg transition {{ $trashedFilter === '' ? 'bg-white dark:bg-zinc-900 text-zinc-900 dark:text-zinc-100 shadow-xs font-semibold' : 'text-zinc-600 dark:text-zinc-400 hover:text-zinc-900' }}">
                        {{ __('Active') }}
                    </button>
                    <button type="button" wire:click="setTrashedFilter('only')"
                        class="px-3 py-1.5 rounded-lg transition {{ $trashedFilter === 'only' ? 'bg-white dark:bg-zinc-900 text-zinc-900 dark:text-zinc-100 shadow-xs font-semibold' : 'text-zinc-600 dark:text-zinc-400 hover:text-zinc-900' }}">
                        {{ __('Trash Bin') }}
                    </button>
                </div>
            @endif
        </div>
    </div>

    @if (!$isTree)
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

        @include('department.table')
    @else
        @include('department.tree')
    @endif

    @include('department.modal')
    <x-confirm-modal name="confirm-department-delete" :title="__('Delete department?')" :description="__('You are about to delete this department. This action cannot be reversed.')" wireClick="deleteConfirmed"
        buttonText="Delete department" />
    <x-confirm-modal name="confirm-department-restore" wireModel="showRestoreModal" :title="__('Restore department?')" :description="__('This department will be restored and made active again.')"
        wireClick="restoreConfirmed" buttonText="Restore" variant="primary" />
    <x-confirm-modal name="confirm-department-force-delete" wireModel="showForceDeleteModal" :title="__('Permanently delete department?')"
        :description="__('This action cannot be undone and will permanently remove this department.')" wireClick="forceDeleteConfirmed" buttonText="Permanently Delete" />
</section>
