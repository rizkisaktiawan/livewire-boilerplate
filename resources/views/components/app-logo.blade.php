@props([
    'sidebar' => false,
])

@php
    $logoPath = config('app.logo_path');
    $name = config('app.name', 'Laravel');
@endphp

@if($sidebar)
    <flux:sidebar.brand :name="$name" {{ $attributes }}>
        <x-slot name="logo" class="flex aspect-square size-8 items-center justify-center rounded-md bg-accent-content text-accent-foreground">
            @if ($logoPath)
                <img src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($logoPath) }}" alt="" class="size-8 rounded-md object-cover" />
            @else
                <x-app-logo-icon class="size-5 fill-current text-white dark:text-black" />
            @endif
        </x-slot>
    </flux:sidebar.brand>
@else
    <flux:brand :name="$name" {{ $attributes }}>
        <x-slot name="logo" class="flex aspect-square size-8 items-center justify-center rounded-md bg-accent-content text-accent-foreground">
            @if ($logoPath)
                <img src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($logoPath) }}" alt="" class="size-8 rounded-md object-cover" />
            @else
                <x-app-logo-icon class="size-5 fill-current text-white dark:text-black" />
            @endif
        </x-slot>
    </flux:brand>
@endif
