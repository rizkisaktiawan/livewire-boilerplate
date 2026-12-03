<!-- User Modal -->
<flux:modal wire:model="showModal" class="md:w-lg">
    <div class="space-y-6">
        <div>
            <flux:heading size="lg">{{ $editingId ? __('Edit User') : __('Invite New User') }}</flux:heading>
            <flux:text class="mt-2">
                {{ $editingId ? __('Update user details, department, and role.') : __('Invite a new user via email. They will receive a secure link to set their own password.') }}
            </flux:text>
        </div>

        <form wire:submit.prevent="save" class="space-y-4">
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

            @if ($editingId)
                <flux:field>
                    <flux:label>{{ __('Password') }}</flux:label>
                    <flux:input wire:model="password" type="password" placeholder="{{ __('Leave blank to keep current password') }}" />
                    <flux:error name="password" />
                </flux:field>
            @else
                <div class="p-3 rounded-lg bg-zinc-50 dark:bg-zinc-800/50 text-xs text-zinc-600 dark:text-zinc-400 flex items-start gap-2">
                    <flux:icon icon="information-circle" class="size-4 shrink-0 text-zinc-500 mt-0.5" />
                    <p>{{ __('An invitation email containing a secure password setup link will be automatically dispatched to this email address upon saving.') }}</p>
                </div>
            @endif

            <flux:field>
                <flux:label>{{ __('Department') }}</flux:label>
                <flux:select wire:model="department_id" placeholder="{{ __('Select Department') }}">
                    <flux:select.option value="">{{ __('None') }}</flux:select.option>
                    @foreach ($departments as $dept)
                        <flux:select.option value="{{ $dept->id }}">{{ $dept->name }}</flux:select.option>
                    @endforeach
                </flux:select>
                <flux:error name="department_id" />
            </flux:field>

            <flux:switch wire:model="is_active" :label="__('Active')"
                :description="__('Inactive users cannot sign in.')" />

            <flux:field>
                <flux:label>{{ __('Role') }}</flux:label>
                <flux:select wire:model="role_id" placeholder="{{ __('Select Role') }}">
                    <flux:select.option value="">{{ __('None') }}</flux:select.option>
                    @foreach ($roles as $role)
                        <flux:select.option value="{{ $role->id }}">{{ $role->name }}</flux:select.option>
                    @endforeach
                </flux:select>
                <flux:error name="role_id" />
            </flux:field>

            <div class="flex pt-2">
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
<flux:modal wire:model="showImportModal" class="md:w-lg">
    <div class="space-y-6">
        <div>
            <flux:heading size="lg">{{ __('Import Users from CSV') }}</flux:heading>
            <flux:text class="mt-2">{{ __('Upload a CSV file with columns: Name, Email, Department, Password.') }}</flux:text>
        </div>

        <form wire:submit.prevent="importUsers" class="space-y-4">
            <flux:field>
                <flux:label>{{ __('CSV File') }} <x-required /></flux:label>
                <input type="file" wire:model="csvFile" accept=".csv,.txt"
                    class="block w-full text-xs text-zinc-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-xs file:font-semibold file:bg-zinc-100 file:text-zinc-700 dark:file:bg-zinc-800 dark:file:text-zinc-300 hover:file:bg-zinc-200" />
                <flux:error name="csvFile" />
            </flux:field>

            <div class="p-3 rounded-lg bg-zinc-50 dark:bg-zinc-800/50 text-[11px] text-zinc-500 space-y-1">
                <p class="font-medium text-zinc-700 dark:text-zinc-300">{{ __('CSV Format Guide:') }}</p>
                <p>{{ __('Header row is required: name, email, department, password') }}</p>
                <p>{{ __('Example: John Doe,john@example.com,Engineering,secret123') }}</p>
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
