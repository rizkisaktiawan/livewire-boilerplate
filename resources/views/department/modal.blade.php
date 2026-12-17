<flux:modal wire:model="showModal" class="w-full max-w-xl">
    <div class="space-y-6">
        <div>
            <flux:heading size="lg">
                {{ $editingId ? __('Edit Department') : __('Add New Department') }}
            </flux:heading>
            <flux:text>
                {{ $editingId ? __('Update the department details below.') : __('Define an organizational unit and, optionally, nest it under a parent.') }}
            </flux:text>
        </div>

        <form wire:submit.prevent="save" class="space-y-4">
            <flux:field>
                <flux:label>{{ __('Department Name') }} <x-required /></flux:label>
                <flux:input wire:model="name" placeholder="{{ __('e.g. Engineering') }}" />
                <flux:error name="name" />
            </flux:field>

            <flux:field>
                <flux:label>{{ __('Parent Department') }}</flux:label>
                <flux:description>{{ __('Leave empty for a top-level department.') }}</flux:description>
                <livewire:selects.department-select wire:model="parent_id" name="parent_id"
                    placeholder="{{ __('Search parent department…') }}" />
                <flux:error name="parent_id" />
            </flux:field>

            <flux:field>
                <flux:label>{{ __('Description') }}</flux:label>
                <flux:textarea wire:model="description" rows="3"
                    placeholder="{{ __('Optional description…') }}" />
                <flux:error name="description" />
            </flux:field>

            <footer class="flex pt-2">
                <flux:spacer />
                <div class="flex gap-2">
                    <flux:modal.close>
                        <flux:button variant="ghost" size="sm">{{ __('Cancel') }}</flux:button>
                    </flux:modal.close>
                    <flux:button type="submit" variant="primary" size="sm">
                        {{ $editingId ? __('Save Changes') : __('Add Department') }}
                    </flux:button>
                </div>
            </footer>
        </form>
    </div>
</flux:modal>
