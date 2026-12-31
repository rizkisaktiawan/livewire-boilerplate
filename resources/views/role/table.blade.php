<x-datatable :paginator="$roles">
    <x-slot:head>
        <tr>
            <x-datatable.select-all />
            <th class="px-4 py-3.5 w-12">{{ __('#') }}</th>
            <th class="px-6 py-3.5">{{ __('Role Name') }}</th>
            <th class="px-6 py-3.5">{{ __('Permissions') }}</th>
            <th class="px-6 py-3.5">{{ __('Description') }}</th>
            <th class="px-6 py-3.5 text-end">{{ __('Actions') }}</th>
        </tr>
    </x-slot:head>

    @forelse ($roles as $index => $role)
        <x-datatable.row :trashed="$role->trashed()">
            <x-datatable.checkbox :value="$role->id" />
            <x-datatable.row-number :paginator="$roles" :index="$index" />

            <td class="px-6 py-4 font-medium text-zinc-900 dark:text-zinc-100">
                {{ $role->name }}
                @if ($role->trashed())
                    <x-datatable.chip size="xs"
                        class="bg-rose-100 dark:bg-rose-950 text-rose-600 dark:text-rose-400">{{ __('Trashed') }}</x-datatable.chip>
                @endif
            </td>

            <td class="px-6 py-4">
                @php
                    $rolePermissions = $role->permissions;
                    $hasFullAccess = $totalPermissions > 0 && $rolePermissions->count() >= $totalPermissions;
                    $visiblePermissions = $rolePermissions->take(4);
                    $remainingPermissions = $rolePermissions->slice(4);
                @endphp

                @if ($hasFullAccess)
                    <x-datatable.chip
                        size="xs">{{ __('Full Access (:count permissions)', ['count' => $rolePermissions->count()]) }}</x-datatable.chip>
                @elseif ($rolePermissions->isEmpty())
                    <span class="text-zinc-400 text-xs">{{ __('No permissions') }}</span>
                @else
                    <div class="flex flex-wrap items-center gap-1 max-w-xs">
                        @foreach ($visiblePermissions as $permission)
                            <x-datatable.chip size="xs">{{ $permission->name }}</x-datatable.chip>
                        @endforeach
                        @if ($remainingPermissions->isNotEmpty())
                            <flux:tooltip class="inline-flex"
                                :content="$remainingPermissions->pluck('name')->implode(', ')">
                                <x-datatable.chip size="xs"
                                    class="cursor-help">{{ __('+:count more', ['count' => $remainingPermissions->count()]) }}</x-datatable.chip>
                            </flux:tooltip>
                        @endif
                    </div>
                @endif
            </td>

            <td class="px-6 py-4 text-zinc-600 dark:text-zinc-400 max-w-xs truncate">
                {{ $role->description ?? '-' }}
            </td>

            <x-datatable.actions>
                <flux:menu.item icon="eye" wire:click="openViewModal('{{ $role->id }}')">
                    {{ __('View') }}
                </flux:menu.item>
                @if ($role->trashed())
                    <flux:menu.item icon="arrow-uturn-left" :disabled="!auth()->user()->can('delete-roles')"
                        wire:click="confirmRestore('{{ $role->id }}')">
                        {{ __('Restore') }}
                    </flux:menu.item>
                    @if ($role->name !== 'Admin')
                        <flux:menu.item icon="trash" variant="danger" :disabled="!auth()->user()->can('delete-roles')"
                            wire:click="confirmForceDelete('{{ $role->id }}')">
                            {{ __('Delete Permanently') }}
                        </flux:menu.item>
                    @endif
                @else
                    <flux:menu.item icon="pencil-square" :disabled="!auth()->user()->can('edit-roles')"
                        wire:click="openModal('{{ $role->id }}')">
                        {{ __('Edit') }}
                    </flux:menu.item>
                    @if ($role->name !== 'Admin')
                        <flux:menu.item icon="trash" variant="danger" :disabled="!auth()->user()->can('delete-roles')"
                            wire:click="confirmDelete('{{ $role->id }}')">
                            {{ __('Move to Trash') }}
                        </flux:menu.item>
                    @endif
                @endif
            </x-datatable.actions>
        </x-datatable.row>
    @empty
        <x-datatable.empty :colspan="6" :search="$search" :label="__('No roles found.')" />
    @endforelse
</x-datatable>
