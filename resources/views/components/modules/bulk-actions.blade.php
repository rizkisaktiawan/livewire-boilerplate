@props(['selected' => []])
@if (!empty($selected))
    <div class="flex items-center justify-between p-3 rounded-xl bg-zinc-900 text-white text-xs shadow-sm">
        <div class="flex items-center gap-2">
            <span class="font-medium px-2 py-0.5 rounded bg-zinc-800">{{ count($selected) }}</span>
            <span>{{ __('selected items') }}</span>
        </div>
        <div class="flex items-center gap-2">
            {{ $slot }}
        </div>
    </div>
@endif
