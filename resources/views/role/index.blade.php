<section class="w-full space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <flux:heading level="1" size="xl">{{ __('Roles & Permissions') }}</flux:heading>
            <flux:subheading>{{ __('Manage system roles and assign granular module permissions.') }}</flux:subheading>
        </div>

        <div>
            <flux:button variant="primary" icon="plus" wire:click="openModal">
                {{ __('Add Role') }}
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
            <flux:input wire:model.live.debounce.300ms="search" icon="magnifying-glass" placeholder="{{ __('Search roles...') }}" />
        </div>
    </div>

    <!-- Datatable Component -->
    <x-datatable :paginator="$roles">
        <x-slot:head>
            <tr>
                <th class="px-4 py-3.5 w-12">{{ __('No') }}</th>
                <th class="px-6 py-3.5">{{ __('Role Name') }}</th>
                <th class="px-6 py-3.5">{{ __('Permissions') }}</th>
                <th class="px-6 py-3.5">{{ __('Description') }}</th>
                <th class="px-6 py-3.5 text-end">{{ __('Actions') }}</th>
            </tr>
        </x-slot:head>

        @forelse ($roles as $index => $role)
            <tr class="hover:bg-zinc-50/50 dark:hover:bg-zinc-800/35 transition">
                <td class="px-4 py-4 text-zinc-500">
                    {{ $roles->firstItem() + $index }}
                </td>
                <td class="px-6 py-4 font-medium text-zinc-900 dark:text-zinc-100">
                    {{ $role->name }}
                </td>
                <td class="px-6 py-4">
                    <div class="flex flex-wrap gap-1 max-w-md">
                        @forelse ($role->permissions as $perm)
                            <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-medium bg-zinc-100 dark:bg-zinc-800 text-zinc-700 dark:text-zinc-300">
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
                            <flux:menu.item icon="pencil-square" wire:click="openModal({{ $role->id }})">
                                {{ __('Edit') }}
                            </flux:menu.item>
                            @if ($role->name !== 'Admin')
                                <flux:menu.item icon="trash" variant="danger" wire:click="delete({{ $role->id }})" wire:confirm="{{ __('Are you sure you want to delete this role?') }}">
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
                    {{ __('No roles found.') }}
                </td>
            </tr>
        @endforelse
    </x-datatable>

    <!-- Role Modal -->
    <flux:modal wire:model="showModal" variant="flyout" class="w-full max-w-5xl space-y-6">
        <div>
            <flux:heading size="lg">
                {{ $editingId ? __('Edit Role & Permissions') : __('Add New Role & Permissions') }}
            </flux:heading>
            <flux:subheading>{{ __('Define role details and select granular module permissions below.') }}</flux:subheading>
        </div>

        <form wire:submit.prevent="save" class="space-y-5">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <flux:input wire:model="name" label="{{ __('Role Name') }}" required placeholder="e.g. Moderator, Editor" />
                
                <div class="space-y-1 md:col-span-2">
                    <label class="block text-xs font-medium text-zinc-700 dark:text-zinc-300">{{ __('Description') }}</label>
                    <textarea wire:model="description" class="w-full rounded-md border border-zinc-300 dark:border-zinc-700 bg-white dark:bg-zinc-900 text-xs p-3 text-zinc-700 dark:text-zinc-300 focus:outline-none focus:ring-2 focus:ring-zinc-500" rows="2" placeholder="{{ __('Describe the responsibilities of this role...') }}"></textarea>
                </div>
            </div>

            <div class="space-y-3">
                <div class="flex items-center justify-between">
                    <label class="block text-xs font-semibold text-zinc-800 dark:text-zinc-200 uppercase tracking-wider">{{ __('Assign Permissions by Module') }}</label>
                    <span class="text-[11px] text-zinc-500 font-medium">{{ count($selectedPermissions) }} {{ __('permissions selected') }}</span>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-3 max-h-[70vh] overflow-y-auto p-3 rounded-xl border border-zinc-200 dark:border-zinc-800 bg-zinc-50/60 dark:bg-zinc-900/60">
                    @foreach ($groupedPermissions as $moduleName => $permissions)
                        <div class="p-3.5 rounded-lg border border-zinc-200 dark:border-zinc-800 bg-white dark:bg-zinc-900 space-y-2.5 shadow-xs hover:border-zinc-300 dark:hover:border-zinc-700 transition">
                            <div class="flex items-center justify-between border-b border-zinc-100 dark:border-zinc-800 pb-2">
                                <h4 class="text-xs font-bold uppercase tracking-wider text-zinc-800 dark:text-zinc-200 flex items-center gap-1.5">
                                    <flux:icon name="shield-check" class="size-3.5 text-emerald-500" />
                                    {{ ucfirst(str_replace('-', ' ', $moduleName)) }}
                                </h4>
                                <span class="text-[10px] px-1.5 py-0.5 rounded bg-zinc-100 dark:bg-zinc-800 text-zinc-600 dark:text-zinc-400 font-medium">
                                    {{ count($permissions) }} {{ __('actions') }}
                                </span>
                            </div>
                            <div class="grid grid-cols-1 gap-2">
                                @foreach ($permissions as $permission)
                                    <label class="flex items-center gap-2.5 text-xs text-zinc-700 dark:text-zinc-300 cursor-pointer p-1.5 rounded hover:bg-zinc-50 dark:hover:bg-zinc-800/50 transition">
                                        <input type="checkbox" wire:model="selectedPermissions" value="{{ $permission->name }}" class="rounded border-zinc-300 dark:border-zinc-700 text-zinc-900 focus:ring-zinc-500 size-4">
                                        <span class="font-mono text-[11px] font-medium">{{ $permission->name }}</span>
                                    </label>
                                @endforeach
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="flex justify-end gap-2 pt-4">
                <flux:modal.close>
                    <flux:button variant="ghost">{{ __('Cancel') }}</flux:button>
                </flux:modal.close>
                <flux:button type="submit" variant="primary">{{ __('Save Role') }}</flux:button>
            </div>
        </form>
    </flux:modal>
</section>
