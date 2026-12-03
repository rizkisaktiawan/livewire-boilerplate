<x-datatable :paginator="$departments">
    <x-slot:head>
        <tr>
            <x-datatable.select-all />
            <th class="px-4 py-3.5 w-12">{{ __('No') }}</th>
            <th class="px-6 py-3.5">{{ __('Department Name') }}</th>
            <th class="px-6 py-3.5">{{ __('Description') }}</th>
            <th class="px-6 py-3.5 text-end">{{ __('Actions') }}</th>
        </tr>
    </x-slot:head>

    @forelse ($departments as $index => $department)
        <x-datatable.row :trashed="$department->trashed()">
            <x-datatable.checkbox :value="$department->id" />
            <x-datatable.row-number :paginator="$departments" :index="$index" />

            <td class="px-6 py-4 font-medium text-zinc-900 dark:text-zinc-100">
                <div class="flex flex-col">
                    <div class="flex items-center gap-2">
                        {{ $department->name }}
                        @if ($department->trashed())
                            <x-datatable.chip size="xs"
                                class="bg-rose-100 dark:bg-rose-950 text-rose-600 dark:text-rose-400">{{ __('Trashed') }}</x-datatable.chip>
                        @endif
                    </div>
                    @if ($department->parent)
                        <span class="text-[10px] text-zinc-500 dark:text-zinc-400">
                            {{ __('Parent') }}: {{ $department->parent->name }}
                        </span>
                    @endif
                </div>
            </td>

            <td class="px-6 py-4 text-zinc-600 dark:text-zinc-400 max-w-xs truncate">
                {{ $department->description ?? '-' }}
            </td>

            <x-datatable.actions>
                @if ($department->trashed())
                    <flux:menu.item icon="arrow-uturn-left"
                        :disabled="!auth()->user()->can('delete-departments')"
                        wire:click="confirmRestore('{{ $department->id }}')">
                        {{ __('Restore') }}
                    </flux:menu.item>
                    <flux:menu.item icon="trash" variant="danger"
                        :disabled="!auth()->user()->can('delete-departments')"
                        wire:click="confirmForceDelete('{{ $department->id }}')">
                        {{ __('Delete Permanently') }}
                    </flux:menu.item>
                @else
                    <flux:menu.item icon="pencil-square" :disabled="!auth()->user()->can('edit-departments')"
                        wire:click="openModal('{{ $department->id }}')">
                        {{ __('Edit') }}
                    </flux:menu.item>
                    <flux:menu.item icon="trash" variant="danger"
                        :disabled="!auth()->user()->can('delete-departments')"
                        wire:click="confirmDelete('{{ $department->id }}')">
                        {{ __('Move to Trash') }}
                    </flux:menu.item>
                @endif
            </x-datatable.actions>
        </x-datatable.row>
    @empty
        <x-datatable.empty :colspan="5" :search="$search" :label="__('No departments found.')" />
    @endforelse
</x-datatable>
