<div x-data="{}" x-on:keydown.window.cmd.k.prevent="$dispatch('open-global-search')"
    x-on:keydown.window.ctrl.k.prevent="$dispatch('open-global-search')"
    x-on:open-global-search.window="$wire.openModal()"
    class="w-full px-0 my-1">
    <button type="button" @click="$dispatch('open-global-search')"
        class="w-full group flex items-center gap-3 rounded-xl border border-zinc-200 dark:border-zinc-800 bg-zinc-50 dark:bg-zinc-900/60 px-3.5 py-2.5 text-xs font-medium text-zinc-500 dark:text-zinc-400 hover:border-zinc-300 dark:hover:border-zinc-700 hover:bg-zinc-100 dark:hover:bg-zinc-900 focus:outline-none focus-visible:ring-2 focus-visible:ring-zinc-400 transition-all duration-150 shadow-xs"
        data-test="global-search-trigger">
        <flux:icon icon="magnifying-glass" variant="micro"
            class="shrink-0 size-4 text-zinc-400 group-hover:text-zinc-600 dark:group-hover:text-zinc-300 transition-colors" />
        <span class="flex-1 text-start truncate">{{ __('Quick search...') }}</span>
        <kbd
            class="hidden sm:inline-flex items-center gap-0.5 rounded border border-zinc-200 dark:border-zinc-700 bg-white dark:bg-zinc-800 px-1.5 py-0.5 text-[10px] font-semibold text-zinc-400 dark:text-zinc-400 shadow-2xs">
            <span>⌘</span>K
        </kbd>
    </button>

    <flux:modal name="global-search-modal" wire:model="open" variant="bare" focusable class="max-w-xl mx-4 sm:mx-auto">
        <div
            class="rounded-xl bg-white dark:bg-zinc-950 shadow-2xl border border-zinc-200 dark:border-zinc-800 overflow-hidden">
            <!-- Search Header -->
            <div
                class="flex items-center gap-3 border-b border-zinc-200 dark:border-zinc-800 px-4 py-3">
                <flux:icon icon="magnifying-glass" variant="mini" class="text-zinc-400 shrink-0 size-4" />
                <input type="text" wire:model.live.debounce.250ms="query" x-data
                    x-init="$watch('$wire.open', value => value && $nextTick(() => $el.focus()))"
                    class="flex-1 bg-transparent text-sm text-zinc-900 dark:text-zinc-100 placeholder:text-zinc-400 focus:outline-none"
                    placeholder="{{ __('Search users, roles, departments, logs...') }}">
                
                <!-- Loading indicator -->
                <div wire:loading wire:target="query" class="text-zinc-400 text-xs animate-pulse">
                    {{ __('Searching...') }}
                </div>

                @if (filled($query))
                    <button type="button" wire:click="$set('query', '')"
                        class="text-zinc-400 hover:text-zinc-600 dark:hover:text-zinc-200 p-1 rounded transition-colors">
                        <flux:icon icon="x-mark" variant="mini" class="size-3.5" />
                    </button>
                @endif

                <flux:modal.close>
                    <button type="button" wire:click="close"
                        class="text-xs font-medium text-zinc-400 hover:text-zinc-600 dark:hover:text-zinc-200 px-1.5 py-1 rounded transition-colors">ESC</button>
                </flux:modal.close>
            </div>

            <!-- Results container -->
            <div class="max-h-[55vh] overflow-y-auto p-2">
                @php
                    $trimmedTerm = trim($query);
                    $totalItems = collect($this->results)->pluck('items')->map(fn($i) => count($i))->sum();
                @endphp

                @if (strlen($trimmedTerm) < 2)
                    <div class="px-4 py-8 text-center text-xs text-zinc-400 dark:text-zinc-500">
                        {{ __('Type at least 2 characters to search.') }}
                    </div>
                @elseif ($totalItems === 0)
                    <div class="px-4 py-8 text-center text-xs text-zinc-400 dark:text-zinc-500">
                        {{ __('No results found for ":query".', ['query' => $query]) }}
                    </div>
                @else
                    <div class="space-y-3 py-1">
                        @foreach ($this->results as $group)
                            @if (count($group['items']) > 0)
                                <div>
                                    <div class="px-3 py-1 text-[11px] font-medium uppercase tracking-wider text-zinc-400 dark:text-zinc-500">
                                        {{ $group['label'] }}
                                    </div>
                                    <div class="mt-1 space-y-0.5">
                                        @foreach ($group['items'] as $item)
                                            <a href="{{ $item['url'] }}" wire:navigate wire:click="close"
                                                class="flex items-center gap-3 rounded-lg px-3 py-2 text-xs hover:bg-zinc-100 dark:hover:bg-zinc-900 focus:outline-none transition-colors">
                                                <flux:icon icon="{{ $group['icon'] }}" variant="micro" class="shrink-0 text-zinc-400 size-3.5" />
                                                <div class="min-w-0 flex-1 flex items-center justify-between gap-2">
                                                    <span class="font-medium text-zinc-800 dark:text-zinc-200 truncate">{{ $item['title'] }}</span>
                                                    <span class="text-zinc-400 text-[11px] truncate max-w-[40%]">{{ $item['subtitle'] }}</span>
                                                </div>
                                            </a>
                                        @endforeach
                                    </div>
                                </div>
                            @endif
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </flux:modal>
</div>
