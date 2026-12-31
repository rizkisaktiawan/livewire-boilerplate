@props([
    'text',
    'term',
])

@php
    $text = (string) $text;
    $term = trim((string) $term);

    $segments = ($term === '' || $term === '*')
        ? [[$text, false]]
        : collect(preg_split('/('.preg_quote($term, '/').')/iu', $text, -1, PREG_SPLIT_DELIM_CAPTURE) ?: [$text])
            ->map(fn (string $segment): array => [$segment, mb_strtolower($segment) === mb_strtolower($term)])
            ->all();
@endphp

@foreach ($segments as [$segment, $matched])@if ($matched)<mark class="rounded-xs bg-indigo-100 px-0.5 text-zinc-900 dark:bg-indigo-500/25 dark:text-zinc-100">{{ $segment }}</mark>@else{{ $segment }}@endif@endforeach
