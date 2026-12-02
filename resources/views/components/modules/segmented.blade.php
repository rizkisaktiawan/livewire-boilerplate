@props(['options' => [], 'ariaLabel' => null])

<div role="group" @if ($ariaLabel) aria-label="{{ $ariaLabel }}" @endif
    class="inline-flex p-1 rounded-xl bg-zinc-100 dark:bg-zinc-800/60 border border-zinc-200 dark:border-zinc-700/70 text-xs font-medium w-full sm:w-auto">
    @foreach ($options as $option)
        <button type="button" wire:click="{{ $option['action'] }}"
            aria-pressed="{{ ! empty($option['active']) ? 'true' : 'false' }}"
            class="flex-1 sm:flex-none px-3 py-1.5 rounded-lg transition {{ ! empty($option['active']) ? 'bg-white dark:bg-zinc-700 text-zinc-900 dark:text-white shadow-xs font-semibold' : 'text-zinc-600 dark:text-zinc-300 hover:text-zinc-900 dark:hover:text-white hover:bg-white/60 dark:hover:bg-white/5' }}">
            {{ $option['label'] }}
        </button>
    @endforeach
</div>
