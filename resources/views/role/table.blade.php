<x-datatable :paginator="$roles">
    <x-slot:head>
        <tr>
            <th class="px-4 py-3.5 w-12">
                <input type="checkbox" wire:model.live="selectAll"
                    class="rounded border-zinc-300 dark:border-zinc-700 text-zinc-900 focus:ring-zinc-500 size-4">
            </th>
            <th class="px-4 py-3.5 w-12">{{ __('No') }}</th>
            <th class="px-6 py-3.5">{{ __('Role Name') }}</th>
            <th class="px-6 py-3.5">{{ __('Permissions') }}</th>
            <th class="px-6 py-3.5">{{ __('Description') }}</th>
            <th class="px-6 py-3.5 text-end">{{ __('Actions') }}</th>
        </tr>
    </x-slot:head>

    @forelse ($roles as $index => $role)
        <tr
            class="hover:bg-zinc-50/50 dark:hover:bg-zinc-800/35 transition {{ $role->trashed() ? 'opacity-60 bg-zinc-50/50 dark:bg-zinc-900/50' : '' }}">
            <td class="px-4 py-4">
                <input type="checkbox" wire:model.live="selected" value="{{ $role->id }}"
                    class="rounded border-zinc-300 dark:border-zinc-700 text-zinc-900 focus:ring-zinc-500 size-4">
            </td>
            <td class="px-4 py-4 text-zinc-500">
                {{ $roles->firstItem() + $index }}
            </td>
            <td class="px-6 py-4 font-medium text-zinc-900 dark:text-zinc-100 flex items-center gap-2">
                {{ $role->name }}
                @if ($role->trashed())
                    <span
                        class="px-1.5 py-0.5 rounded text-[10px] font-medium bg-rose-100 dark:bg-rose-950 text-rose-600 dark:text-rose-400">
                        {{ __('Trashed') }}
                    </span>
                @endif
            </td>
            <td class="px-6 py-4">
                <div class="flex flex-wrap gap-1 max-w-md">
                    @forelse ($role->permissions as $perm)
                        <span
                            class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-medium bg-zinc-100 dark:bg-zinc-800 text-zinc-700 dark:text-zinc-300">
                            {{ $perm->name }}
                        </span>
                    @empty
                        <span class="text-zinc-400 text-xs">{{ __('No permissions') }}</span>
                    @endforelse
                </div>
            </td>
            <td class="px-6 py-4 text-zinc-600 dark:text-zinc-400 max-w-xs truncate">
                {{ $role->description ?? '-' }}
            </td>
            <td class="px-6 py-4 text-end whitespace-nowrap">
                <flux:dropdown align="end">
                    <flux:button variant="ghost" size="sm" icon="ellipsis-horizontal" inset="top bottom" />
                    <flux:menu>
                        @if ($role->trashed())
                            <flux:menu.item icon="arrow-uturn-left" :disabled="!auth()->user()->can('delete-roles')"
                                wire:click="confirmRestore('{{ $role->id }}')">
                                {{ __('Restore') }}
                            </flux:menu.item>
                            @if ($role->name !== 'Admin')
                                <flux:menu.item icon="trash" variant="danger"
                                    :disabled="!auth()->user()->can('delete-roles')"
                                    wire:click="confirmForceDelete('{{ $role->id }}')">
                                    {{ __('Force Delete') }}
                                </flux:menu.item>
                            @endif
                        @else
                            <flux:menu.item icon="pencil-square" :disabled="!auth()->user()->can('edit-roles')"
                                wire:click="openModal('{{ $role->id }}')">
                                {{ __('Edit') }}
                            </flux:menu.item>
                            @if ($role->name !== 'Admin')
                                <flux:menu.item icon="trash" variant="danger"
                                    :disabled="!auth()->user()->can('delete-roles')"
                                    wire:click="confirmDelete('{{ $role->id }}')">
                                    {{ __('Delete') }}
                                </flux:menu.item>
                            @endif
                        @endif
                    </flux:menu>
                </flux:dropdown>
            </td>
        </tr>
    @empty
        <tr>
            <td colspan="6" class="px-6 py-12 text-center text-zinc-500">
                <x-modules.no-results :search="$search" :label="__('No roles found.')" />
            </td>
        </tr>
    @endforelse
</x-datatable>
