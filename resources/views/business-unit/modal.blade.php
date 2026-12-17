<flux:modal wire:model="showModal" class="w-full max-w-xl">
    <div class="space-y-6">
        <div>
            <flux:heading size="lg">
                {{ $editingId ? __('Edit Business Unit') : __('Add New Business Unit') }}
            </flux:heading>
            <flux:text>
                {{ $editingId ? __('Update the business unit details below.') : __('Define a business unit or branch and optionally nest it under a parent unit.') }}
            </flux:text>
        </div>

        <form wire:submit.prevent="save" class="space-y-4">
            <flux:field>
                <flux:label>{{ __('Business Unit Name') }} <x-required /></flux:label>
                <flux:input wire:model="name" placeholder="{{ __('e.g. BMC') }}" />
                <flux:error name="name" />
            </flux:field>

            <flux:field>
                <flux:label>{{ __('Code') }}</flux:label>
                <flux:input wire:model="code" placeholder="{{ __('e.g. BMC-01') }}" />
                <flux:error name="code" />
            </flux:field>

            <flux:field>
                <flux:label>{{ __('Parent Business Unit') }}</flux:label>
                <flux:description>{{ __('Leave empty for a top-level business unit.') }}</flux:description>
                <livewire:selects.business-unit-select wire:model="parentId" name="parentId"
                    placeholder="{{ __('Search parent business unit…') }}" />
                <flux:error name="parentId" />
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
                        {{ $editingId ? __('Save Changes') : __('Add Business Unit') }}
                    </flux:button>
                </div>
            </footer>
        </form>
    </div>
</flux:modal>
