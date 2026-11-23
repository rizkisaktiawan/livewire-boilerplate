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
            <flux:input wire:model="name" label="{{ __('Department Name') }}" required />
            <div class="space-y-1">
                <label class="block text-xs font-medium text-zinc-700 dark:text-zinc-300">{{ __('Description') }}</label>
                <textarea wire:model="description" class="w-full rounded-md border border-zinc-300 dark:border-zinc-700 bg-white dark:bg-zinc-900 text-xs p-3 text-zinc-700 dark:text-zinc-300" rows="3"></textarea>
            </div>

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
