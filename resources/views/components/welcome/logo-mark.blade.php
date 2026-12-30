@props(['compact' => false])

@php
    $logoPath = config('app.logo_path');
@endphp

@if ($logoPath)
    <img src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($logoPath) }}" alt=""
        @class([
            'rounded-xl object-cover shadow-lg shadow-rose-500/20 transition group-hover:shadow-rose-500/30',
            'size-9' => ! $compact,
            'size-7 rounded-lg' => $compact,
        ]) />
@else
    <div @class([
        'rounded-xl bg-linear-to-tr from-rose-600 to-rose-500 text-white flex items-center justify-center font-bold shadow-lg shadow-rose-500/20 group-hover:shadow-rose-500/30 transition',
        'size-9 text-base' => ! $compact,
        'size-7 rounded-lg text-xs' => $compact,
    ])>
        {{ \Illuminate\Support\Str::of(config('app.name'))->explode(' ')->map(fn ($word) => \Illuminate\Support\Str::substr($word, 0, 1))->take(2)->implode('') }}
    </div>
@endif
