@props(['title', 'description' => null, 'buttonText' => null, 'wireClickAdd' => 'openModal', 'icon' => 'plus'])
<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
    <div>
        <flux:heading level="1" size="xl">{{ $title }}</flux:heading>
        @if ($description)
            <flux:subheading>{{ $description }}</flux:subheading>
        @endif
    </div>

    <div class="flex items-center gap-2">
        {{ $slot ?? '' }}

        @if ($buttonText)
            <flux:button variant="primary" :icon="$icon" wire:click="{{ $wireClickAdd }}" size="sm">
                {{ $buttonText }}
            </flux:button>
        @endif
    </div>
</div>
