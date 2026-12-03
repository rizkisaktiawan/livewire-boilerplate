<x-datatable :paginator="$users">
    <x-slot:head>
        <tr>
            <th class="px-4 py-3.5 w-12">
                <input type="checkbox" wire:model.live="selectAll"
                    class="rounded border-zinc-300 dark:border-zinc-700 text-zinc-900 focus:ring-zinc-500 size-4">
            </th>
            <th class="px-4 py-3.5 w-12">{{ __('No') }}</th>
            <th class="px-6 py-3.5">{{ __('Name & Email') }}</th>
            <th class="px-6 py-3.5">{{ __('Department') }}</th>
            <th class="px-6 py-3.5">{{ __('Role') }}</th>
            <th class="px-6 py-3.5">{{ __('Joined') }}</th>
            <th class="px-6 py-3.5 text-end">{{ __('Actions') }}</th>
        </tr>
    </x-slot:head>

    @forelse ($users as $index => $user)
        <tr
            class="hover:bg-zinc-50/50 dark:hover:bg-zinc-800/35 transition {{ $user->trashed() ? 'opacity-60 bg-zinc-50/50 dark:bg-zinc-900/50' : '' }}">
            <td class="px-4 py-4">
                <input type="checkbox" wire:model.live="selected" value="{{ $user->id }}"
                    class="rounded border-zinc-300 dark:border-zinc-700 text-zinc-900 focus:ring-zinc-500 size-4">
            </td>
            <td class="px-4 py-4 text-zinc-500">
                {{ $users->firstItem() + $index }}
            </td>
            <td class="px-6 py-4 font-medium text-zinc-900 dark:text-zinc-100 flex items-center gap-2">
                <flux:avatar :name="$user->name" :initials="$user->initials()" size="xs" />
                <div>
                    <div class="font-medium flex items-center gap-2">
                        {{ $user->name }}
                        @if ($user->trashed())
                            <span
                                class="px-1.5 py-0.5 rounded text-[10px] font-medium bg-rose-100 dark:bg-rose-950 text-rose-600 dark:text-rose-400">
                                {{ __('Trashed') }}
                            </span>
                        @elseif (! $user->is_active)
                            <span
                                class="px-1.5 py-0.5 rounded text-[10px] font-medium bg-amber-100 dark:bg-amber-950 text-amber-600 dark:text-amber-400">
                                {{ __('Inactive') }}
                            </span>
                        @endif
                    </div>
                    <div class="text-zinc-500 font-normal text-[11px]">{{ $user->email }}</div>
                </div>
            </td>
            <td class="px-6 py-4">
                <span
                    class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-medium bg-zinc-100 dark:bg-zinc-800 text-zinc-800 dark:text-zinc-200">
                    {{ $user->department->name ?? __('None') }}
                </span>
            </td>
            <td class="px-6 py-4">
                <span
                    class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-medium bg-zinc-100 dark:bg-zinc-800 text-zinc-800 dark:text-zinc-200">
                    {{ $user->roles->pluck('name')->join(', ') ?: __('None') }}
                </span>
            </td>
            <td class="px-6 py-4 text-zinc-500 whitespace-nowrap">
                {{ $user->created_at?->format('Y-m-d') }}
            </td>
            <td class="px-6 py-4 text-end whitespace-nowrap">
                <flux:dropdown align="end">
                    <flux:button variant="ghost" size="sm" icon="ellipsis-horizontal" inset="top bottom" />
                    <flux:menu>
                        @if ($user->trashed())
                            <flux:menu.item icon="arrow-uturn-left" :disabled="!auth()->user()->can('delete-users')"
                                wire:click="confirmRestore('{{ $user->id }}')">
                                {{ __('Restore') }}
                            </flux:menu.item>
                            @if ($user->id !== auth()->id())
                                <flux:menu.item icon="trash" variant="danger"
                                    :disabled="!auth()->user()->can('delete-users')"
                                    wire:click="confirmForceDelete('{{ $user->id }}')">
                                    {{ __('Force Delete') }}
                                </flux:menu.item>
                            @endif
                        @else
                            <flux:menu.item icon="pencil-square" :disabled="!auth()->user()->can('edit-users')"
                                wire:click="openModal('{{ $user->id }}')">
                                {{ __('Edit') }}
                            </flux:menu.item>
                            @if ($user->id !== auth()->id())
                                <flux:menu.item icon="trash" variant="danger"
                                    :disabled="!auth()->user()->can('delete-users')"
                                    wire:click="confirmDelete('{{ $user->id }}')">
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
            <td colspan="7" class="px-6 py-12 text-center text-zinc-500">
                <x-modules.no-results :search="$search" :label="__('No users found.')" />
            </td>
        </tr>
    @endforelse
</x-datatable>
