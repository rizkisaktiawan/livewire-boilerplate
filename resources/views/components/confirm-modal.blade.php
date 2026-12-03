@props([
    'name' => 'confirm-delete',
    'wireModel' => 'showDeleteModal',
    'title' => __('Are you sure?'),
    'description' => __('This action cannot be undone.'),
    'wireClick' => 'deleteConfirmed',
    'buttonText' => __('Confirm'),
    'variant' => 'danger',
])

<flux:modal name="{{ $name }}" wire:model="{{ $wireModel }}" class="min-w-[22rem]">
    <div class="space-y-6">
        <div>
            <flux:heading size="lg">{{ $title }}</flux:heading>

            <flux:text class="mt-2">
                {{ $description }}
            </flux:text>
        </div>

        <div class="flex gap-2">
            <flux:spacer />

            <flux:modal.close>
                <flux:button variant="ghost">{{ __('Cancel') }}</flux:button>
            </flux:modal.close>

            <flux:button wire:click="{{ $wireClick }}" type="button" variant="{{ $variant }}">{{ $buttonText }}</flux:button>
        </div>
    </div>
</flux:modal>
