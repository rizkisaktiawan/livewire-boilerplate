<x-datatable :paginator="$users">
    <x-slot:head>
        <tr>
            <x-datatable.select-all />
            <th class="px-4 py-3.5 w-12">{{ __('No') }}</th>
            <th class="px-6 py-3.5">{{ __('Name & Email') }}</th>
            <th class="px-6 py-3.5">{{ __('Department') }}</th>
            <th class="px-6 py-3.5">{{ __('Role') }}</th>
            <th class="px-6 py-3.5">{{ __('Status') }}</th>
            <th class="px-6 py-3.5">{{ __('Email Verified') }}</th>
            <th class="px-6 py-3.5">{{ __('Joined') }}</th>
            <th class="px-6 py-3.5 text-end">{{ __('Actions') }}</th>
        </tr>
    </x-slot:head>

    @forelse ($users as $index => $user)
        <x-datatable.row :trashed="$user->trashed()">
            <x-datatable.checkbox :value="$user->id" />
            <x-datatable.row-number :paginator="$users" :index="$index" />

            <td class="px-6 py-4 font-medium text-zinc-900 dark:text-zinc-100 flex items-center gap-2">
                <flux:avatar :name="$user->name" :initials="$user->initials()" size="xs" />
                <div>
                    <div class="font-medium">{{ $user->name }}</div>
                    <div class="text-zinc-500 font-normal text-[11px] flex items-center gap-1.5">
                        {{ $user->email }}
                        @if ($user->two_factor_confirmed_at)
                            <flux:badge size="sm" variant="subtle">{{ __('2FA') }}</flux:badge>
                        @endif
                    </div>
                </div>
            </td>

            <td class="px-6 py-4">
                <x-datatable.chip>{{ $user->department->name ?? __('None') }}</x-datatable.chip>
            </td>

            <td class="px-6 py-4">
                <x-datatable.chip>{{ $user->roles->pluck('name')->join(', ') ?: __('None') }}</x-datatable.chip>
            </td>

            <td class="px-6 py-4 whitespace-nowrap">
                @if ($user->trashed())
                    <flux:badge size="sm" color="rose" variant="subtle">{{ __('Trashed') }}</flux:badge>
                @elseif ($user->is_active)
                    <flux:badge size="sm" color="green" variant="subtle">{{ __('Active') }}</flux:badge>
                @else
                    <flux:badge size="sm" color="amber" variant="subtle">{{ __('Inactive') }}</flux:badge>
                @endif
            </td>

            <td class="px-6 py-4 whitespace-nowrap">
                @if ($user->email_verified_at)
                    <flux:badge size="sm" color="green" variant="subtle">{{ __('Verified') }}</flux:badge>
                @else
                    <flux:badge size="sm" variant="subtle">{{ __('Unverified') }}</flux:badge>
                @endif
            </td>

            <td class="px-6 py-4 text-zinc-500 whitespace-nowrap">
                {{ $user->created_at?->format('Y-m-d') }}
            </td>

            <x-datatable.actions>
                @if ($user->trashed())
                    <flux:menu.item icon="arrow-uturn-left" :disabled="!auth()->user()->can('delete-users')"
                        wire:click="confirmRestore('{{ $user->id }}')">
                        {{ __('Restore') }}
                    </flux:menu.item>
                    @if ($user->id !== auth()->id())
                        <flux:menu.item icon="trash" variant="danger"
                            :disabled="!auth()->user()->can('delete-users')"
                            wire:click="confirmForceDelete('{{ $user->id }}')">
                            {{ __('Delete Permanently') }}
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
                            {{ __('Move to Trash') }}
                        </flux:menu.item>
                    @endif
                @endif
            </x-datatable.actions>
        </x-datatable.row>
    @empty
        <x-datatable.empty :colspan="9" :search="$search" :label="__('No users found.')" />
    @endforelse
</x-datatable>
