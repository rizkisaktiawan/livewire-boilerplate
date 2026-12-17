<x-datatable :paginator="$businessUnits ?? \App\Models\BusinessUnit::paginate(10)">
    <x-slot:head>
        <tr>
            <x-datatable.select-all />
            <th class="px-4 py-3.5 w-12">{{ __('#') }}</th>
            <th class="px-6 py-3.5">{{ __('Business Unit Name') }}</th>
            <th class="px-6 py-3.5">{{ __('Code') }}</th>
            <th class="px-6 py-3.5">{{ __('Description') }}</th>
            <th class="px-6 py-3.5 text-end">{{ __('Actions') }}</th>
        </tr>
    </x-slot:head>

    @php
        $units = $this->getFilteredQuery()->paginate($this->perPage);
    @endphp

    @forelse ($units as $index => $unit)
        <x-datatable.row :trashed="$unit->trashed()">
            <x-datatable.checkbox :value="$unit->id" />
            <x-datatable.row-number :paginator="$units" :index="$index" />

            <td class="px-6 py-4 font-medium text-zinc-900 dark:text-zinc-100">
                <div class="flex flex-col">
                    <div class="flex items-center gap-2">
                        {{ $unit->name }}
                        @if ($unit->trashed())
                            <x-datatable.chip size="xs"
                                class="bg-rose-100 dark:bg-rose-950 text-rose-600 dark:text-rose-400">{{ __('Trashed') }}</x-datatable.chip>
                        @endif
                    </div>
                    @if ($unit->parent)
                        <span class="text-[10px] text-zinc-500 dark:text-zinc-400">
                            {{ __('Parent') }}: {{ $unit->parent->name }}
                        </span>
                    @endif
                </div>
            </td>

            <td class="px-6 py-4 text-zinc-600 dark:text-zinc-400">
                <flux:badge size="sm" variant="subtle">{{ $unit->code ?? '-' }}</flux:badge>
            </td>

            <td class="px-6 py-4 text-zinc-600 dark:text-zinc-400 max-w-xs truncate">
                {{ $unit->description ?? '-' }}
            </td>

            <x-datatable.actions>
                @if ($unit->trashed())
                    <flux:menu.item icon="arrow-uturn-left"
                        :disabled="!auth()->user()->can('delete-business-units')"
                        wire:click="confirmRestore('{{ $unit->id }}')">
                        {{ __('Restore') }}
                    </flux:menu.item>
                    <flux:menu.item icon="trash" variant="danger"
                        :disabled="!auth()->user()->can('delete-business-units')"
                        wire:click="confirmForceDelete('{{ $unit->id }}')">
                        {{ __('Delete Permanently') }}
                    </flux:menu.item>
                @else
                    <flux:menu.item icon="pencil-square" :disabled="!auth()->user()->can('edit-business-units')"
                        wire:click="openModal('{{ $unit->id }}')">
                        {{ __('Edit') }}
                    </flux:menu.item>
                    <flux:menu.item icon="trash" variant="danger"
                        :disabled="!auth()->user()->can('delete-business-units')"
                        wire:click="deleteConfirmed('{{ $unit->id }}')">
                        {{ __('Move to Trash') }}
                    </flux:menu.item>
                @endif
            </x-datatable.actions>
        </x-datatable.row>
    @empty
        <x-datatable.empty :colspan="6" :search="$search" :label="__('No business units found.')" />
    @endforelse
</x-datatable>
