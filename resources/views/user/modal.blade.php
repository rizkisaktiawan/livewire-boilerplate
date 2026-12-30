<flux:modal wire:model="showModal" class="w-full max-w-2xl">
    <div class="space-y-6">
        <div>
            <flux:heading size="lg">
                {{ $editingId ? __('Edit User') : __('Invite New User') }}
            </flux:heading>
            <flux:text>
                {{ $editingId ? __('Update user details, department, and role.') : __('Invite a new user via email. They will receive a secure link to set their own password.') }}
            </flux:text>
        </div>

        <form wire:submit.prevent="save" class="space-y-5">
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <flux:field>
                    <flux:label>{{ __('Name') }} <x-required /></flux:label>
                    <flux:input wire:model="name" placeholder="{{ __('e.g. John Doe') }}" />
                    <flux:error name="name" />
                </flux:field>

                <flux:field>
                    <flux:label>{{ __('Email Address') }} <x-required /></flux:label>
                    <flux:input wire:model="email" type="email" placeholder="{{ __('e.g. john@example.com') }}" />
                    <flux:error name="email" />
                </flux:field>
            </div>

            @unless ($editingId)
                <flux:callout variant="secondary" icon="information-circle">
                    {{ __('An invitation email containing a secure password setup link will be automatically dispatched to this email address upon saving.') }}
                </flux:callout>
            @endunless

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <flux:field>
                    <flux:label>{{ __('Business Unit') }}</flux:label>
                    <livewire:selects.business-unit-select wire:model="business_unit_id" name="business_unit_id"
                        placeholder="{{ __('Search business unit…') }}" />
                    <flux:error name="business_unit_id" />
                </flux:field>

                <flux:field>
                    <flux:label>{{ __('Department') }}</flux:label>
                    <livewire:selects.department-filter-select wire:model="department_id" name="department_id"
                        placeholder="{{ __('Search department…') }}" />
                    <flux:error name="department_id" />
                </flux:field>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <flux:field>
                    <flux:label>{{ __('Role') }}</flux:label>
                    <livewire:selects.role-filter-select wire:model="role_id" name="role_id"
                        placeholder="{{ __('Search role…') }}" />
                    <flux:error name="role_id" />
                </flux:field>

                <div class="sm:pt-7">
                    <flux:switch wire:model="is_active" :label="__('Active')"
                        :description="__('Inactive users cannot sign in.')" />
                </div>
            </div>

            <flux:separator variant="subtle" />

            <div class="flex">
                <flux:spacer />
                <div class="flex gap-2">
                    <flux:modal.close>
                        <flux:button variant="ghost" size="sm">{{ __('Cancel') }}</flux:button>
                    </flux:modal.close>
                    <flux:button type="submit" variant="primary" size="sm">
                        {{ $editingId ? __('Save Changes') : __('Send Invitation') }}
                    </flux:button>
                </div>
            </div>
        </form>
    </div>
</flux:modal>

<!-- Import Modal -->
<flux:modal wire:model="showImportModal" class="w-full max-w-xl">
    <div class="space-y-6">
        <div>
            <flux:heading size="lg">{{ __('Import Users from CSV') }}</flux:heading>
            <flux:text class="mt-2">
                {{ __('Upload a CSV file containing user names, emails, and optional departments.') }}</flux:text>
        </div>

        <form wire:submit.prevent="importUsers" class="space-y-4">
            @if (!empty($importErrors))
                <div
                    class="p-3.5 rounded-xl bg-rose-50 dark:bg-rose-950/50 border border-rose-200 dark:border-rose-800 text-xs text-rose-700 dark:text-rose-300 space-y-2">
                    <div class="flex items-center justify-between font-semibold">
                        <span>{{ __('Import Errors (:count):', ['count' => count($importErrors ?? [])]) }}</span>
                        <span
                            class="text-[11px] font-normal opacity-80">{{ __('Fix these in your CSV and try again') }}</span>
                    </div>
                    <div class="max-h-44 overflow-y-auto pr-1 space-y-1">
                        <ul class="list-disc list-inside space-y-1 font-mono text-[11px]">
                            @foreach ($importErrors ?? [] as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            @endif

            <div class="flex items-center justify-between">
                <span class="text-xs text-zinc-500 dark:text-zinc-400">{{ __('Need a starting point?') }}</span>
                <flux:button type="button" variant="ghost" size="xs" icon="arrow-down-tray"
                    wire:click="downloadImportTemplate">
                    {{ __('Download CSV Template') }}
                </flux:button>
            </div>
            <flux:field>
                <flux:label>{{ __('CSV File') }} <x-required /></flux:label>
                <input type="file" wire:model="csvFile" accept=".csv,.txt"
                    class="block w-full text-xs text-zinc-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-xs file:font-semibold file:bg-zinc-100 file:text-zinc-700 dark:file:bg-zinc-800 dark:file:text-zinc-300 hover:file:bg-zinc-200" />
                <flux:error name="csvFile" />
            </flux:field>

            <div
                class="p-3.5 rounded-xl bg-zinc-50 dark:bg-zinc-800/50 border border-zinc-200 dark:border-zinc-700/60 text-xs text-zinc-600 dark:text-zinc-400 space-y-1.5">
                <div class="flex items-center gap-2 font-medium text-zinc-800 dark:text-zinc-200">
                    <flux:icon icon="document-text" class="size-4 text-zinc-500" />
                    <span>{{ __('CSV Format Guide') }}</span>
                </div>
                <p>{{ __('Required header: name, email, department. (Passwords are generated automatically and sent via email invitation).') }}
                </p>
                <p
                    class="font-mono text-[11px] text-zinc-500 bg-white dark:bg-zinc-900 p-1.5 rounded border border-zinc-200 dark:border-zinc-800">
                    name,email,department<br>
                    John Doe,john@example.com,Engineering
                </p>
            </div>

            <div class="flex pt-2">
                <flux:spacer />
                <div class="flex gap-2">
                    <flux:modal.close>
                        <flux:button variant="ghost" size="sm">{{ __('Cancel') }}</flux:button>
                    </flux:modal.close>
                    <flux:button type="submit" variant="primary" size="sm">{{ __('Import') }}</flux:button>
                </div>
            </div>
        </form>
    </div>
</flux:modal>
