<section class="w-full space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <flux:heading level="1" size="xl">{{ __('Users') }}</flux:heading>
            <flux:subheading>{{ __('Manage system users, credentials, departments, and roles.') }}</flux:subheading>
        </div>

        <div>
            <flux:button variant="primary" icon="plus" wire:click="openModal">
                {{ __('Add User') }}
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
            <flux:input wire:model.live.debounce.300ms="search" icon="magnifying-glass" placeholder="{{ __('Search users...') }}" />
        </div>
    </div>

    <!-- Datatable Component -->
    <x-datatable :paginator="$users">
        <x-slot:head>
            <tr>
                <th class="px-4 py-3.5 w-12">{{ __('No') }}</th>
                <th class="px-6 py-3.5">{{ __('Name & Email') }}</th>
                <th class="px-6 py-3.5">{{ __('Department') }}</th>
                <th class="px-6 py-3.5">{{ __('Role') }}</th>
                <th class="px-6 py-3.5">{{ __('Joined') }}</th>
                <th class="px-6 py-3.5 text-end">{{ __('Actions') }}</th>
            </tr>
        </x-slot:head>

        @forelse ($users as $index => $user)
            <tr class="hover:bg-zinc-50/50 dark:hover:bg-zinc-800/35 transition">
                <td class="px-4 py-4 text-zinc-500">
                    {{ $users->firstItem() + $index }}
                </td>
                <td class="px-6 py-4 font-medium text-zinc-900 dark:text-zinc-100 flex items-center gap-2">
                    <flux:avatar :name="$user->name" :initials="$user->initials()" size="xs" />
                    <div>
                        <div class="font-medium">{{ $user->name }}</div>
                        <div class="text-zinc-500 font-normal text-[11px]">{{ $user->email }}</div>
                    </div>
                </td>
                <td class="px-6 py-4">
                    <span class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-medium bg-zinc-100 dark:bg-zinc-800 text-zinc-800 dark:text-zinc-200">
                        {{ $user->department->name ?? __('None') }}
                    </span>
                </td>
                <td class="px-6 py-4">
                    <span class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-medium bg-zinc-100 dark:bg-zinc-800 text-zinc-800 dark:text-zinc-200">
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
                            <flux:menu.item icon="pencil-square" wire:click="openModal({{ $user->id }})">
                                {{ __('Edit') }}
                            </flux:menu.item>
                            @if ($user->id !== auth()->id())
                                <flux:menu.item icon="trash" variant="danger" wire:click="delete({{ $user->id }})" wire:confirm="{{ __('Are you sure you want to delete this user?') }}">
                                    {{ __('Delete') }}
                                </flux:menu.item>
                            @endif
                        </flux:menu>
                    </flux:dropdown>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="6" class="px-6 py-12 text-center text-zinc-500">
                    {{ __('No users found.') }}
                </td>
            </tr>
        @endforelse
    </x-datatable>

    <!-- User Modal -->
    <flux:modal wire:model="showModal" variant="flyout" class="md:w-lg space-y-6">
        <div>
            <flux:heading size="lg">{{ $editingId ? __('Edit User') : __('Add New User') }}</flux:heading>
            <flux:subheading>{{ __('Fill in user details, department, and role.') }}</flux:subheading>
        </div>

        <form wire:submit.prevent="save" class="space-y-4">
            <flux:input wire:model="name" label="{{ __('Name') }}" required />
            <flux:input wire:model="email" type="email" label="{{ __('Email Address') }}" required />
            <flux:input wire:model="password" type="password" label="{{ __('Password') }}" :placeholder="$editingId ? __('Leave blank to keep current password') : ''" :required="!$editingId" />

            <div class="space-y-1">
                <label class="block text-xs font-medium text-zinc-700 dark:text-zinc-300">{{ __('Department') }}</label>
                <select wire:model="department_id" class="w-full rounded-md border border-zinc-300 dark:border-zinc-700 bg-white dark:bg-zinc-900 text-xs py-2 px-3 text-zinc-700 dark:text-zinc-300">
                    <option value="">{{ __('Select Department') }}</option>
                    @foreach ($departments as $dept)
                        <option value="{{ $dept->id }}">{{ $dept->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="space-y-1">
                <label class="block text-xs font-medium text-zinc-700 dark:text-zinc-300">{{ __('Role') }}</label>
                <select wire:model="role_id" class="w-full rounded-md border border-zinc-300 dark:border-zinc-700 bg-white dark:bg-zinc-900 text-xs py-2 px-3 text-zinc-700 dark:text-zinc-300">
                    <option value="">{{ __('Select Role') }}</option>
                    @foreach ($roles as $role)
                        <option value="{{ $role->id }}">{{ $role->name }}</option>
                    @endforeach
                </select>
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
