@props([
    'size' => 'sm',
])

<span {{ $attributes->class([
    'inline-flex items-center px-2 py-0.5 rounded font-medium bg-zinc-100 dark:bg-zinc-800 text-zinc-800 dark:text-zinc-200',
    'text-[11px]' => $size === 'sm',
    'text-[10px]' => $size === 'xs',
]) }}>{{ $slot }}</span>
