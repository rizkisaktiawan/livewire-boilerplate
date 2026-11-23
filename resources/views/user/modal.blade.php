<!-- User Modal -->
<flux:modal wire:model="showModal" class="md:w-lg space-y-6">
    <div>
        <flux:heading size="lg">{{ $editingId ? __('Edit User') : __('Invite New User') }}</flux:heading>
        <flux:subheading>
            {{ $editingId ? __('Update user details, department, and role.') : __('Invite a new user via email. They will receive a secure link to set their own password.') }}
        </flux:subheading>
    </div>

    <form wire:submit.prevent="save" class="space-y-4">
        <flux:input wire:model="name" label="{{ __('Name') }}" required placeholder="{{ __('e.g. John Doe') }}" />
        <flux:input wire:model="email" type="email" label="{{ __('Email Address') }}" required placeholder="{{ __('e.g. john@example.com') }}" />

        @if ($editingId)
            <flux:input wire:model="password" type="password" label="{{ __('Password') }}"
                placeholder="{{ __('Leave blank to keep current password') }}" />
        @else
            <div class="p-3 rounded-lg bg-zinc-50 dark:bg-zinc-800/50 text-xs text-zinc-600 dark:text-zinc-400 flex items-start gap-2">
                <flux:icon icon="information-circle" class="size-4 shrink-0 text-zinc-500 mt-0.5" />
                <p>{{ __('An invitation email containing a secure password setup link will be automatically dispatched to this email address upon saving.') }}</p>
            </div>
        @endif

        <flux:select wire:model="department_id" label="{{ __('Department') }}" placeholder="{{ __('Select Department') }}">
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
            <flux:button type="submit" variant="primary">
                {{ $editingId ? __('Save Changes') : __('Send Invitation') }}
            </flux:button>
        </div>
    </form>
</flux:modal>

<!-- Import Modal -->
<flux:modal wire:model="showImportModal" class="md:w-lg space-y-6">
    <div>
        <flux:heading size="lg">{{ __('Import Users from CSV') }}</flux:heading>
        <flux:subheading>{{ __('Upload a CSV file with columns: Name, Email, Department, Password.') }}
        </flux:subheading>
    </div>

    <form wire:submit.prevent="importUsers" class="space-y-4">
        <div class="space-y-1">
            <label class="block text-xs font-medium text-zinc-700 dark:text-zinc-300">{{ __('CSV File') }}</label>
            <input type="file" wire:model="csvFile" accept=".csv,.txt"
                class="block w-full text-xs text-zinc-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-xs file:font-semibold file:bg-zinc-100 file:text-zinc-700 dark:file:bg-zinc-800 dark:file:text-zinc-300 hover:file:bg-zinc-200" />
            @error('csvFile')
                <span class="text-xs text-rose-500">{{ $message }}</span>
            @enderror
        </div>

        <div class="p-3 rounded-lg bg-zinc-50 dark:bg-zinc-800/50 text-[11px] text-zinc-500 space-y-1">
            <p class="font-medium text-zinc-700 dark:text-zinc-300">{{ __('CSV Format Guide:') }}</p>
            <p>{{ __('Header row is required: name, email, department, password') }}</p>
            <p>{{ __('Example: John Doe,john@example.com,Engineering,secret123') }}</p>
        </div>

        <div class="flex justify-end gap-2 pt-4">
            <flux:modal.close>
                <flux:button variant="ghost">{{ __('Cancel') }}</flux:button>
            </flux:modal.close>
            <flux:button type="submit" variant="primary">{{ __('Import') }}</flux:button>
        </div>
    </form>
</flux:modal>
