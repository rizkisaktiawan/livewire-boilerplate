<flux:modal wire:model="showModal" class="w-full max-w-4xl">
    <div class="space-y-6">
        <div>
            <flux:heading size="lg">
                {{ $editingId ? __('Edit Role & Permissions') : __('Add New Role & Permissions') }}
            </flux:heading>
            <flux:text>
                {{ __('Define role details and select granular module permissions below.') }}
            </flux:text>
        </div>

        <form wire:submit.prevent="save" class="space-y-4">
            <flux:field>
                <flux:label>{{ __('Role Name') }} <x-required /></flux:label>
                <flux:input wire:model="name" placeholder="{{ __('e.g. Moderator, Editor') }}" />
                <flux:error name="name" />
            </flux:field>

            <flux:field>
                <flux:label>{{ __('Description') }}</flux:label>
                <flux:textarea wire:model="description" rows="3"
                    placeholder="{{ __('Describe the responsibilities of this role...') }}" />
                <flux:error name="description" />
            </flux:field>

            <div class="space-y-2.5">
                <div
                    class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-2 border-b border-zinc-200 dark:border-zinc-800 pb-2">
                    <div>
                        <label
                            class="block text-xs font-semibold text-zinc-800 dark:text-zinc-200 uppercase tracking-wider">{{ __('Permissions by Module') }}</label>
                    </div>
                    <div class="flex items-center gap-1.5 flex-wrap">
                        <flux:button size="xs" variant="ghost" type="button" wire:click="selectAllPermissions">
                            {{ __('Select All') }}
                        </flux:button>
                        <flux:button size="xs" variant="ghost" type="button" wire:click="deselectAllPermissions">
                            {{ __('Deselect All') }}
                        </flux:button>
                        <span
                            class="text-[11px] font-medium bg-zinc-100 dark:bg-zinc-800 px-2 py-0.5 rounded text-zinc-700 dark:text-zinc-300">
                            {{ count($selectedPermissions) }} {{ __('selected') }}
                        </span>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5 max-h-[50vh] overflow-y-auto pr-1">
                    @foreach ($groupedPermissions as $moduleName => $permissions)
                        @php
                            $permNames = $permissions->pluck('name')->toArray();
                            $allSelected = collect($permNames)->every(fn($p) => in_array($p, $selectedPermissions));
                        @endphp
                        <div
                            class="p-3 rounded-lg border border-zinc-200 dark:border-zinc-800 bg-white dark:bg-zinc-900 space-y-2 shadow-2xs hover:border-zinc-300 dark:hover:border-zinc-700 transition">
                            <div
                                class="flex items-center justify-between pb-1.5 border-b border-zinc-100 dark:border-zinc-800">
                                <h4
                                    class="text-xs font-bold uppercase tracking-wider text-zinc-800 dark:text-zinc-200 flex items-center gap-1.5">
                                    <flux:icon name="shield-check" class="size-3 text-emerald-500" />
                                    {{ ucfirst(str_replace('-', ' ', $moduleName)) }}
                                </h4>
                                <button type="button"
                                    wire:click="toggleModulePermissions({{ json_encode($permNames) }})"
                                    class="text-[10px] font-semibold text-indigo-600 dark:text-indigo-400 hover:underline cursor-pointer">
                                    {{ $allSelected ? __('Deselect All') : __('Select All') }}
                                </button>
                            </div>
                            <div class="flex flex-wrap gap-1.5">
                                @foreach ($permissions as $permission)
                                    @php
                                        $parts = explode('-', $permission->name);
                                        $action = ucfirst($parts[0]);
                                    @endphp
                                    <label
                                        class="inline-flex items-center gap-1.5 text-xs text-zinc-700 dark:text-zinc-300 cursor-pointer px-2 py-1 rounded bg-zinc-50 dark:bg-zinc-800/60 hover:bg-zinc-100 dark:hover:bg-zinc-800 border border-zinc-200/60 dark:border-zinc-700/60 transition">
                                        <input type="checkbox" wire:model="selectedPermissions"
                                            value="{{ $permission->name }}"
                                            class="rounded border-zinc-300 dark:border-zinc-700 text-zinc-900 focus:ring-zinc-500 size-3.5">
                                        <span class="font-medium text-[11px]">{{ $action }}</span>
                                    </label>
                                @endforeach
                            </div>
                        </div>
                    @endforeach
                </div>

                @error('selectedPermissions')
                    <div
                        class="flex items-start gap-2 p-3 mt-2 rounded-lg bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800">
                        <flux:icon name="information-circle" class="size-4 text-red-600 dark:text-red-400 mt-0.5" />
                        <p class="text-sm text-red-700 dark:text-red-300">{{ $message }}</p>
                    </div>
                @enderror
            </div>

            <div class="flex pt-2">
                <flux:spacer />
                <div class="flex gap-2">
                    <flux:modal.close>
                        <flux:button variant="ghost" size="sm">{{ __('Cancel') }}</flux:button>
                    </flux:modal.close>
                    <flux:button type="submit" variant="primary" size="sm">{{ __('Save Role') }}</flux:button>
                </div>
            </div>
        </form>
    </div>
</flux:modal>
