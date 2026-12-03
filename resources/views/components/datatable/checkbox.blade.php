@props(['value'])

<td class="px-4 py-4">
    <input type="checkbox" wire:model.live="selected" value="{{ $value }}"
        class="rounded border-zinc-300 dark:border-zinc-700 text-zinc-900 focus:ring-zinc-500 size-4">
</td>
