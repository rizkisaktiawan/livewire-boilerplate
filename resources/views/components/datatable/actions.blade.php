@props(['align' => 'end'])

<td class="px-6 py-4 text-end whitespace-nowrap">
    <flux:dropdown align="{{ $align }}">
        <flux:button variant="ghost" size="sm" icon="ellipsis-horizontal" inset="top bottom" />

        <flux:menu>
            {{ $slot }}
        </flux:menu>
    </flux:dropdown>
</td>
