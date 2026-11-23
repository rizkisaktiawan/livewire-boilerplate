<!-- Department Modal -->
<flux:modal wire:model="showModal" class="md:w-lg">
    <div class="space-y-6">
        <div>
            <flux:heading size="lg">
                {{ $editingId ? __('Edit Department') : __('Add New Department') }}
            </flux:heading>
            <flux:text class="mt-2">{{ __('Define department name and description.') }}</flux:text>
        </div>

        <form wire:submit.prevent="save" class="space-y-4">
            <flux:field>
                <flux:label>{{ __('Department Name') }} <x-required /></flux:label>
                <flux:input wire:model="name" placeholder="{{ __('e.g. Engineering') }}" />
                <flux:error name="name" />
            </flux:field>

            <flux:field>
                <flux:label>{{ __('Parent Department') }}</flux:label>
                <flux:select wire:model="parent_id" placeholder="{{ __('Select Parent Department') }}">
                    <flux:select.option value="">{{ __('None (Root Department)') }}</flux:select.option>
                    @foreach ($parentDepartments as $pDept)
                        <flux:select.option value="{{ $pDept->id }}">{{ $pDept->name }}</flux:select.option>
                    @endforeach
                </flux:select>
                <flux:error name="parent_id" />
            </flux:field>

            <flux:field>
                <flux:label>{{ __('Description') }}</flux:label>
                <flux:textarea wire:model="description" rows="3" placeholder="{{ __('Optional description...') }}" />
                <flux:error name="description" />
            </flux:field>

            <div class="flex">
                <flux:spacer />
                <div class="flex gap-2">
                    <flux:modal.close>
                        <flux:button variant="ghost" size="sm">{{ __('Cancel') }}</flux:button>
                    </flux:modal.close>
                    <flux:button type="submit" variant="primary" size="sm">{{ __('Save') }}</flux:button>
                </div>
            </div>
        </form>
    </div>
</flux:modal>
