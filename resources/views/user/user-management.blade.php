<section class="w-full space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <flux:heading level="1" size="xl">{{ __('User Management') }}</flux:heading>
            <flux:subheading>{{ __('Manage users, roles, and organizational departments.') }}</flux:subheading>
        </div>

        <div>
            @if ($activeTab === 'users')
                <flux:button variant="primary" icon="plus" wire:click="openUserModal">
                    {{ __('Add User') }}
                </flux:button>
            @elseif ($activeTab === 'roles')
                <flux:button variant="primary" icon="plus" wire:click="openRoleModal">
                    {{ __('Add Role') }}
                </flux:button>
            @elseif ($activeTab === 'departments')
                <flux:button variant="primary" icon="plus" wire:click="openDepartmentModal">
                    {{ __('Add Department') }}
                </flux:button>
            @endif
        </div>
    </div>

    <!-- Flash Messages -->
    @if (session()->has('success'))
        <div
            class="p-4 rounded-lg bg-emerald-50 dark:bg-emerald-950/50 border border-emerald-200 dark:border-emerald-800 text-emerald-700 dark:text-emerald-300 text-xs">
            {{ session('success') }}
        </div>
    @endif
    @if (session()->has('error'))
        <div
            class="p-4 rounded-lg bg-rose-50 dark:bg-rose-950/50 border border-rose-200 dark:border-rose-800 text-rose-700 dark:text-rose-300 text-xs">
            {{ session('error') }}
        </div>
    @endif

    <!-- Tabs Navigation -->
    <div class="flex border-b border-zinc-200 dark:border-zinc-700 gap-6 text-sm font-medium">
        <button wire:click="switchTab('users')"
            class="pb-3 border-b-2 transition {{ $activeTab === 'users' ? 'border-zinc-900 dark:border-zinc-100 text-zinc-900 dark:text-zinc-100' : 'border-transparent text-zinc-500 hover:text-zinc-700 dark:hover:text-zinc-300' }}">
            {{ __('Users') }}
        </button>
        <button wire:click="switchTab('roles')"
            class="pb-3 border-b-2 transition {{ $activeTab === 'roles' ? 'border-zinc-900 dark:border-zinc-100 text-zinc-900 dark:text-zinc-100' : 'border-transparent text-zinc-500 hover:text-zinc-700 dark:hover:text-zinc-300' }}">
            {{ __('Roles') }}
        </button>
        <button wire:click="switchTab('departments')"
            class="pb-3 border-b-2 transition {{ $activeTab === 'departments' ? 'border-zinc-900 dark:border-zinc-100 text-zinc-900 dark:text-zinc-100' : 'border-transparent text-zinc-500 hover:text-zinc-700 dark:hover:text-zinc-300' }}">
            {{ __('Departments') }}
        </button>
    </div>

    <!-- Search Bar -->
    <div class="flex items-center justify-between gap-4">
        <div class="w-full max-w-sm">
            <flux:input wire:model.live.debounce.300ms="search" icon="magnifying-glass"
                placeholder="{{ $activeTab === 'users' ? __('Search users...') : ($activeTab === 'roles' ? __('Search roles...') : __('Search departments...')) }}" />
        </div>
    </div>

    <!-- Datatable Component -->
    <x-datatable :paginator="$items">
        @if ($activeTab === 'users')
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

            @forelse ($items as $index => $user)
                <tr class="hover:bg-zinc-50/50 dark:hover:bg-zinc-800/35 transition">
                    <td class="px-4 py-4 text-zinc-500">
                        {{ $items->firstItem() + $index }}
                    </td>
                    <td class="px-6 py-4 font-medium text-zinc-900 dark:text-zinc-100 flex items-center gap-2">
                        <flux:avatar :name="$user->name" :initials="$user->initials()" size="xs" />
                        <div>
                            <div class="font-medium">{{ $user->name }}</div>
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
                            {{ $user->role->name ?? __('None') }}
                        </span>
                    </td>
                    <td class="px-6 py-4 text-zinc-500 whitespace-nowrap">
                        {{ $user->created_at?->format('Y-m-d') }}
                    </td>
                    <td class="px-6 py-4 text-end whitespace-nowrap">
                        <flux:dropdown align="end">
                            <flux:button variant="ghost" size="sm" icon="ellipsis-horizontal" inset="top bottom" />
                            <flux:menu>
                                <flux:menu.item icon="pencil-square" :disabled="!auth()->user()->can('edit-users')"
                                    wire:click="openUserModal('{{ $user->id }}')">
                                    {{ __('Edit') }}
                                </flux:menu.item>
                                @if ($user->id !== auth()->id())
                                    <flux:menu.item icon="trash" variant="danger"
                                        :disabled="!auth()->user()->can('delete-users')"
                                        wire:click="deleteUser('{{ $user->id }}')"
                                        wire:confirm="{{ __('Are you sure you want to delete this user?') }}">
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
        @elseif ($activeTab === 'roles')
            <x-slot:head>
                <tr>
                    <th class="px-4 py-3.5 w-12">{{ __('No') }}</th>
                    <th class="px-6 py-3.5">{{ __('Role Name') }}</th>
                    <th class="px-6 py-3.5">{{ __('Slug') }}</th>
                    <th class="px-6 py-3.5">{{ __('Description') }}</th>
                    <th class="px-6 py-3.5 text-end">{{ __('Actions') }}</th>
                </tr>
            </x-slot:head>

            @forelse ($items as $index => $role)
                <tr class="hover:bg-zinc-50/50 dark:hover:bg-zinc-800/35 transition">
                    <td class="px-4 py-4 text-zinc-500">
                        {{ $items->firstItem() + $index }}
                    </td>
                    <td class="px-6 py-4 font-medium text-zinc-900 dark:text-zinc-100">
                        {{ $role->name }}
                    </td>
                    <td class="px-6 py-4 font-mono text-zinc-500">
                        {{ $role->slug }}
                    </td>
                    <td class="px-6 py-4 text-zinc-600 dark:text-zinc-400 max-w-xs truncate">
                        {{ $role->description ?? '-' }}
                    </td>
                    <td class="px-6 py-4 text-end whitespace-nowrap">
                        <flux:dropdown align="end">
                            <flux:button variant="ghost" size="sm" icon="ellipsis-horizontal" inset="top bottom" />
                            <flux:menu>
                                <flux:menu.item icon="pencil-square" :disabled="!auth()->user()->can('edit-roles')"
                                    wire:click="openRoleModal('{{ $role->id }}')">
                                    {{ __('Edit') }}
                                </flux:menu.item>
                                <flux:menu.item icon="trash" variant="danger"
                                    :disabled="!auth()->user()->can('delete-roles')"
                                    wire:click="deleteRole('{{ $role->id }}')"
                                    wire:confirm="{{ __('Are you sure you want to delete this role?') }}">
                                    {{ __('Delete') }}
                                </flux:menu.item>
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
        @elseif ($activeTab === 'departments')
            <x-slot:head>
                <tr>
                    <th class="px-4 py-3.5 w-12">{{ __('No') }}</th>
                    <th class="px-6 py-3.5">{{ __('Department Name') }}</th>
                    <th class="px-6 py-3.5">{{ __('Description') }}</th>
                    <th class="px-6 py-3.5 text-end">{{ __('Actions') }}</th>
                </tr>
            </x-slot:head>

            @forelse ($items as $index => $dept)
                <tr class="hover:bg-zinc-50/50 dark:hover:bg-zinc-800/35 transition">
                    <td class="px-4 py-4 text-zinc-500">
                        {{ $items->firstItem() + $index }}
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
                                <flux:menu.item icon="pencil-square"
                                    :disabled="!auth()->user()->can('edit-departments')"
                                    wire:click="openDepartmentModal('{{ $dept->id }}')">
                                    {{ __('Edit') }}
                                </flux:menu.item>
                                <flux:menu.item icon="trash" variant="danger"
                                    :disabled="!auth()->user()->can('delete-departments')"
                                    wire:click="deleteDepartment('{{ $dept->id }}')"
                                    wire:confirm="{{ __('Are you sure you want to delete this department?') }}">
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
        @endif
    </x-datatable>

    <!-- User Modal -->
    <flux:modal wire:model="showUserModal" class="md:w-lg space-y-6">
        <div>
            <flux:heading size="lg">{{ $editingUserId ? __('Edit User') : __('Add New User') }}</flux:heading>
            <flux:subheading>{{ __('Fill in user details, department, and role.') }}</flux:subheading>
        </div>

        <form wire:submit.prevent="saveUser" class="space-y-4">
            <flux:input wire:model="name" label="{{ __('Name') }}" required />
            <flux:input wire:model="email" type="email" label="{{ __('Email Address') }}" required />
            <flux:input wire:model="password" type="password" label="{{ __('Password') }}"
                :placeholder="$editingUserId ? __('Leave blank to keep current password') : ''"
                :required="!$editingUserId" />

            <flux:select wire:model="department_id" label="{{ __('Department') }}"
                placeholder="{{ __('Select Department') }}">
                <option value="">{{ __('Select Department') }}</option>
                @foreach ($departments as $dept)
                    <option value="{{ $dept->id }}">{{ $dept->name }}</option>
                @endforeach
            </flux:select>

            <flux:select wire:model="role_id" label="{{ __('Role') }}" placeholder="{{ __('Select Role') }}">
                <option value="">{{ __('Select Role') }}</option>
                @foreach ($roles as $role)
                    <option value="{{ $role->id }}">{{ $role->name }}</option>
                @endforeach
            </flux:select>

            <div class="flex justify-end gap-2 pt-4">
                <flux:modal.close>
                    <flux:button variant="ghost">{{ __('Cancel') }}</flux:button>
                </flux:modal.close>
                <flux:button type="submit" variant="primary">{{ __('Save') }}</flux:button>
            </div>
        </form>
    </flux:modal>

    <!-- Role Modal -->
    <flux:modal wire:model="showRoleModal" class="md:w-lg space-y-6">
        <div>
            <flux:heading size="lg">{{ $editingRoleId ? __('Edit Role') : __('Add New Role') }}</flux:heading>
            <flux:subheading>{{ __('Define role name, slug, and description.') }}</flux:subheading>
        </div>

        <form wire:submit.prevent="saveRole" class="space-y-4">
            <flux:input wire:model="roleName" label="{{ __('Role Name') }}" required />
            <flux:input wire:model="roleSlug" label="{{ __('Slug (e.g. admin, editor)') }}" required />
            <div class="space-y-1">
                <label
                    class="block text-xs font-medium text-zinc-700 dark:text-zinc-300">{{ __('Description') }}</label>
                <textarea wire:model="roleDescription"
                    class="w-full rounded-md border border-zinc-300 dark:border-zinc-700 bg-white dark:bg-zinc-900 text-xs p-3 text-zinc-700 dark:text-zinc-300"
                    rows="3"></textarea>
            </div>

            <div class="flex justify-end gap-2 pt-4">
                <flux:modal.close>
                    <flux:button variant="ghost">{{ __('Cancel') }}</flux:button>
                </flux:modal.close>
                <flux:button type="submit" variant="primary">{{ __('Save') }}</flux:button>
            </div>
        </form>
    </flux:modal>

    <!-- Department Modal -->
    <flux:modal wire:model="showDepartmentModal" class="md:w-lg space-y-6">
        <div>
            <flux:heading size="lg">{{ $editingDepartmentId ? __('Edit Department') : __('Add New Department') }}
            </flux:heading>
            <flux:subheading>{{ __('Define department name and description.') }}</flux:subheading>
        </div>

        <form wire:submit.prevent="saveDepartment" class="space-y-4">
            <flux:input wire:model="deptName" label="{{ __('Department Name') }}" required />
            <div class="space-y-1">
                <label
                    class="block text-xs font-medium text-zinc-700 dark:text-zinc-300">{{ __('Description') }}</label>
                <textarea wire:model="deptDescription"
                    class="w-full rounded-md border border-zinc-300 dark:border-zinc-700 bg-white dark:bg-zinc-900 text-xs p-3 text-zinc-700 dark:text-zinc-300"
                    rows="3"></textarea>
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
