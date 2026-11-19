<section class="w-full space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <flux:heading level="1" size="xl">{{ __('Departments') }}</flux:heading>
            <flux:subheading>{{ __('Manage organizational units and departments.') }}</flux:subheading>
        </div>

        <div>
            <flux:button variant="primary" icon="plus" wire:click="openModal">
                {{ __('Add Department') }}
            </flux:button>
        </div>
    </div>

    <!-- Flash Messages -->
    @if (session()->has('success'))
        <div class="p-4 rounded-lg bg-emerald-50 dark:bg-emerald-950/50 border border-emerald-200 dark:border-emerald-800 text-emerald-700 dark:text-emerald-300 text-xs">
            {{ session('success') }}
        </div>
    @endif
    @if (session()->has('error'))
        <div class="p-4 rounded-lg bg-rose-50 dark:bg-rose-950/50 border border-rose-200 dark:border-rose-800 text-rose-700 dark:text-rose-300 text-xs">
            {{ session('error') }}
        </div>
    @endif

    <!-- Search Bar -->
    <div class="flex items-center justify-between gap-4">
        <div class="w-full max-w-sm">
            <flux:input wire:model.live.debounce.300ms="search" icon="magnifying-glass" placeholder="{{ __('Search departments...') }}" />
        </div>
    </div>

    <!-- Datatable Component -->
    <x-datatable :paginator="$departments">
        <x-slot:head>
            <tr>
                <th class="px-4 py-3.5 w-12">{{ __('No') }}</th>
                <th class="px-6 py-3.5">{{ __('Department Name') }}</th>
                <th class="px-6 py-3.5">{{ __('Description') }}</th>
                <th class="px-6 py-3.5 text-end">{{ __('Actions') }}</th>
            </tr>
        </x-slot:head>

        @forelse ($departments as $index => $dept)
            <tr class="hover:bg-zinc-50/50 dark:hover:bg-zinc-800/35 transition">
                <td class="px-4 py-4 text-zinc-500">
                    {{ $departments->firstItem() + $index }}
                </td>
                <td class="px-6 py-4 font-medium text-zinc-900 dark:text-zinc-100">
                    {{ $dept->name }}
                </td>
                <td class="px-6 py-4 text-zinc-600 dark:text-zinc-400 max-w-xs truncate">
                    {{ $dept->description ?? '-' }}
                </td>
                <td class="px-6 py-4 text-end whitespace-nowrap">
                    <flux:dropdown align="end">
                        <flux:button variant="ghost" size="sm" icon="ellipsis-horizontal" inset="top bottom" />
                        <flux:menu>
                            <flux:menu.item icon="pencil-square" wire:click="openModal({{ $dept->id }})">
                                {{ __('Edit') }}
                            </flux:menu.item>
                            <flux:menu.item icon="trash" variant="danger" wire:click="delete({{ $dept->id }})" wire:confirm="{{ __('Are you sure you want to delete this department?') }}">
                                {{ __('Delete') }}
                            </flux:menu.item>
                        </flux:menu>
                    </flux:dropdown>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="4" class="px-6 py-12 text-center text-zinc-500">
                    {{ __('No departments found.') }}
                </td>
            </tr>
        @endforelse
    </x-datatable>

    <!-- Department Modal -->
    <flux:modal wire:model="showModal" variant="flyout" class="md:w-lg space-y-6">
        <div>
            <flux:heading size="lg">{{ $editingId ? __('Edit Department') : __('Add New Department') }}</flux:heading>
            <flux:subheading>{{ __('Define department name and description.') }}</flux:subheading>
        </div>

        <form wire:submit.prevent="save" class="space-y-4">
            <flux:input wire:model="name" label="{{ __('Department Name') }}" required />
            <div class="space-y-1">
                <label class="block text-xs font-medium text-zinc-700 dark:text-zinc-300">{{ __('Description') }}</label>
                <textarea wire:model="description" class="w-full rounded-md border border-zinc-300 dark:border-zinc-700 bg-white dark:bg-zinc-900 text-xs p-3 text-zinc-700 dark:text-zinc-300" rows="3"></textarea>
            </div>

            <div class="flex justify-end gap-2 pt-4">
                <flux:modal.close>
                    <flux:button variant="ghost">{{ __('Cancel') }}</flux:button>
                </flux:modal.close>
                <flux:button type="submit" variant="primary">{{ __('Save') }}</flux:button>
            </div>
        </form>
    </flux:modal>
</section>
