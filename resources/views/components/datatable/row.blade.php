@props(['trashed' => false])

<tr {{ $attributes->class([
    'hover:bg-zinc-50/50 dark:hover:bg-zinc-800/35 transition',
    'opacity-60 bg-zinc-50/50 dark:bg-zinc-900/50' => $trashed,
]) }}>
    {{ $slot }}
</tr>
