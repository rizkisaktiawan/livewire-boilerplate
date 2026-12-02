<x-datatable :paginator="$departments">
    <x-slot:head>
        <tr>
            <th class="px-4 py-3.5 w-12">
                <input type="checkbox" wire:model.live="selectAll"
                    class="rounded border-zinc-300 dark:border-zinc-700 text-zinc-900 focus:ring-zinc-500 size-4">
            </th>
            <th class="px-4 py-3.5 w-12">{{ __('No') }}</th>
            <th class="px-6 py-3.5">{{ __('Department Name') }}</th>
            <th class="px-6 py-3.5">{{ __('Description') }}</th>
            <th class="px-6 py-3.5 text-end">{{ __('Actions') }}</th>
        </tr>
    </x-slot:head>

    @forelse ($departments as $index => $dept)
        <tr
            class="hover:bg-zinc-50/50 dark:hover:bg-zinc-800/35 transition {{ $dept->trashed() ? 'opacity-60 bg-zinc-50/50 dark:bg-zinc-900/50' : '' }}">
            <td class="px-4 py-4">
                <input type="checkbox" wire:model.live="selected" value="{{ $dept->id }}"
                    class="rounded border-zinc-300 dark:border-zinc-700 text-zinc-900 focus:ring-zinc-500 size-4">
            </td>
            <td class="px-4 py-4 text-zinc-500">
                {{ $departments->firstItem() + $index }}
            </td>
            <td class="px-6 py-4 font-medium text-zinc-900 dark:text-zinc-100">
                <div class="flex flex-col">
                    <div class="flex items-center gap-2">
                        {{ $dept->name }}
                        @if ($dept->trashed())
                            <span
                                class="px-1.5 py-0.5 rounded text-[10px] font-medium bg-rose-100 dark:bg-rose-950 text-rose-600 dark:text-rose-400">
                                {{ __('Trashed') }}
                            </span>
                        @endif
                    </div>
                    @if ($dept->parent)
                        <span class="text-[10px] text-zinc-500 dark:text-zinc-400">
                            {{ __('Parent') }}: {{ $dept->parent->name }}
                        </span>
                    @endif
                </div>
            </td>
            <td class="px-6 py-4 text-zinc-600 dark:text-zinc-400 max-w-xs truncate">
                {{ $dept->description ?? '-' }}
            </td>
            <td class="px-6 py-4 text-end whitespace-nowrap">
                <flux:dropdown align="end">
                    <flux:button variant="ghost" size="sm" icon="ellipsis-horizontal" inset="top bottom" />
                    <flux:menu>
                        @if ($dept->trashed())
                            <flux:menu.item icon="arrow-uturn-left"
                                :disabled="!auth()->user()->can('delete-departments')"
                                wire:click="confirmRestore('{{ $dept->id }}')">
                                {{ __('Restore') }}
                            </flux:menu.item>
                            <flux:menu.item icon="trash" variant="danger"
                                :disabled="!auth()->user()->can('delete-departments')"
                                wire:click="confirmForceDelete('{{ $dept->id }}')">
                                {{ __('Force Delete') }}
                            </flux:menu.item>
                        @else
                            <flux:menu.item icon="pencil-square" :disabled="!auth()->user()->can('edit-departments')"
                                wire:click="openModal('{{ $dept->id }}')">
                                {{ __('Edit') }}
                            </flux:menu.item>
                            <flux:menu.item icon="trash" variant="danger"
                                :disabled="!auth()->user()->can('delete-departments')"
                                wire:click="confirmDelete('{{ $dept->id }}')">
                                {{ __('Delete') }}
                            </flux:menu.item>
                        @endif
                    </flux:menu>
                </flux:dropdown>
            </td>
        </tr>
    @empty
        <tr>
            <td colspan="5" class="px-6 py-12 text-center text-zinc-500">
                <x-modules.no-results :search="$search" :label="__('No departments found.')" />
            </td>
        </tr>
    @endforelse
</x-datatable>
