<!-- Role Modal -->
<flux:modal wire:model="showModal" class="w-full max-w-5xl">
    <form wire:submit.prevent="save" class="space-y-6">
        <div>
            <flux:heading size="lg">
                {{ $editingId ? __('Edit Role & Permissions') : __('Add New Role & Permissions') }}
            </flux:heading>
            <flux:text class="mt-2">{{ __('Define role details and select granular module permissions below.') }}</flux:text>
        </div>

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

        <div class="flex">
            <flux:spacer />
            <div class="flex gap-2">
                <flux:modal.close>
                    <flux:button variant="ghost" size="sm">{{ __('Cancel') }}</flux:button>
                </flux:modal.close>
                <flux:button type="submit" variant="primary" size="sm">{{ __('Save Role') }}</flux:button>
            </div>
        </div>
    </form>
</flux:modal>
