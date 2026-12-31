<div x-data="{ isMac: /Mac|iPhone|iPad|iPod/.test(navigator.platform || navigator.userAgent) }" x-on:keydown.window.cmd.k.prevent="$dispatch('open-global-search')"
    x-on:keydown.window.ctrl.k.prevent="$dispatch('open-global-search')"
    x-on:open-global-search.window="$wire.openModal()" class="my-1 w-full px-0">
    <button type="button" @click="$dispatch('open-global-search')"
        class="group flex w-full items-center gap-2.5 rounded-lg border border-zinc-200 bg-zinc-50 px-3 py-2 text-xs font-medium text-zinc-500 shadow-xs transition-colors hover:border-zinc-300 hover:bg-zinc-100 hover:text-zinc-700 focus:outline-none focus-visible:ring-2 focus-visible:ring-indigo-500/40 dark:border-zinc-800 dark:bg-zinc-900/60 dark:text-zinc-400 dark:hover:border-zinc-700 dark:hover:bg-zinc-900 dark:hover:text-zinc-200"
        aria-label="{{ __('Quick search...') }}" aria-keyshortcuts="Meta+K Control+K" data-test="global-search-trigger">
        <flux:icon icon="magnifying-glass" variant="micro"
            class="size-4 shrink-0 text-zinc-400 transition-colors group-hover:text-zinc-600 dark:group-hover:text-zinc-300" />
        <span class="flex-1 truncate text-start">{{ __('Quick search...') }}</span>
        <kbd
            class="hidden items-center gap-0.5 rounded border border-zinc-200 bg-white px-1.5 py-0.5 text-[10px] font-semibold text-zinc-400 shadow-2xs sm:inline-flex dark:border-zinc-700 dark:bg-zinc-800">
            <span x-text="isMac ? '⌘' : 'Ctrl'">Ctrl</span><span> + K</span>
        </kbd>
    </button>

    <flux:modal name="global-search-modal" wire:model="open" variant="bare" focusable
        class="w-full mx-4 max-w-2xl sm:mx-auto">
        <div class="overflow-hidden rounded-xl border border-zinc-200 bg-white shadow-2xl dark:border-zinc-800 dark:bg-zinc-950"
            x-data="{
                activeIndex: -1,
                get resultItems() {
                    return Array.from($refs.results?.querySelectorAll('[data-result]') ?? [])
                },
                resetActive() {
                    this.activeIndex = -1
                },
                move(delta) {
                    const items = this.resultItems
                    if (!items.length) return
                    this.activeIndex = this.activeIndex < 0 ?
                        (delta > 0 ? 0 : items.length - 1) :
                        (this.activeIndex + delta + items.length) % items.length
                    items[this.activeIndex].scrollIntoView({ block: 'nearest' })
                },
                openActive() {
                    this.resultItems[this.activeIndex]?.click()
                },
            }" x-init="$watch('$wire.open', value => {
                if (value) {
                    activeIndex = -1
                    $nextTick(() => document.getElementById('global-search-input')?.focus())
                }
            });
            $watch('$wire.query', () => resetActive())">
            <!-- Search header -->
            <div class="flex items-center gap-3 border-b border-zinc-200 px-4 py-3 dark:border-zinc-800">
                <flux:icon icon="magnifying-glass" variant="mini" class="size-4 shrink-0 text-zinc-400"
                    wire:loading.remove wire:target="query" />
                <flux:icon icon="arrow-path" variant="mini" class="size-4 shrink-0 animate-spin text-indigo-500"
                    wire:loading wire:target="query" />
                <input id="global-search-input" type="text" wire:model.live.debounce.250ms="query" role="combobox"
                    aria-autocomplete="list" aria-controls="global-search-results" aria-expanded="true"
                    aria-label="{{ __('Quick search...') }}" autocomplete="off" spellcheck="false"
                    x-on:keydown.arrow-down.prevent="move(1)" x-on:keydown.arrow-up.prevent="move(-1)"
                    x-on:keydown.enter.prevent="openActive()"
                    class="min-w-0 flex-1 bg-transparent text-sm text-zinc-900 placeholder:text-zinc-400 focus:outline-none dark:text-zinc-100"
                    placeholder="{{ __('Search users, roles, departments, logs...') }}">

                @if (filled($query))
                    <button type="button" wire:click="$set('query', '')" aria-label="{{ __('Clear search') }}"
                        class="rounded-md p-1.5 text-zinc-400 transition-colors hover:bg-zinc-100 hover:text-zinc-600 dark:hover:bg-zinc-800 dark:hover:text-zinc-200">
                        <flux:icon icon="x-mark" variant="micro" class="size-3.5" />
                    </button>
                @endif

                <flux:modal.close>
                    <button type="button" wire:click="close" aria-label="{{ __('Close') }}"
                        class="rounded-md px-1.5 py-1 text-[10px] font-semibold uppercase tracking-wide text-zinc-400 transition-colors hover:bg-zinc-100 hover:text-zinc-600 dark:hover:bg-zinc-800 dark:hover:text-zinc-200">
                        esc
                    </button>
                </flux:modal.close>
            </div>

            <!-- Results -->
            <div class="max-h-[55vh] overflow-y-auto p-2" wire:loading.class="opacity-60" wire:target="query">
                @php
                    $trimmedTerm = trim($query);
                    $results = collect($this->results)->filter(fn($group) => count($group['items']) > 0);
                    $totalItems = $results->sum(fn($group) => count($group['items']));
                @endphp

                @if (strlen($trimmedTerm) < 2)
                    <div class="flex flex-col items-center gap-2 px-4 py-10 text-center">
                        <div class="flex size-10 items-center justify-center rounded-full bg-zinc-100 dark:bg-zinc-900">
                            <flux:icon icon="magnifying-glass" variant="micro" class="size-4 text-zinc-400" />
                        </div>
                        <flux:text size="sm" class="text-zinc-500 dark:text-zinc-400">
                            {{ __('Type at least 2 characters to search.') }}
                        </flux:text>
                    </div>
                @elseif ($totalItems === 0)
                    <div class="flex flex-col items-center gap-2 px-4 py-10 text-center">
                        <div class="flex size-10 items-center justify-center rounded-full bg-zinc-100 dark:bg-zinc-900">
                            <flux:icon icon="magnifying-glass" variant="micro" class="size-4 text-zinc-400" />
                        </div>
                        <flux:text size="sm" class="text-zinc-500 dark:text-zinc-400">
                            {{ __('No results found for ":query".', ['query' => $trimmedTerm]) }}
                        </flux:text>
                        <flux:text size="xs" class="text-zinc-400 dark:text-zinc-500">
                            {{ __('Try a different keyword.') }}
                        </flux:text>
                    </div>
                @else
                    <div x-ref="results" id="global-search-results" role="listbox" class="space-y-3 py-1">
                        @php $itemIndex = 0; @endphp
                        @foreach ($results as $group)
                            <div>
                                <div
                                    class="flex items-center gap-1.5 px-3 pb-1 pt-0.5 text-[11px] font-semibold uppercase tracking-wider text-zinc-400 dark:text-zinc-500">
                                    <flux:icon icon="{{ $group['icon'] }}" variant="micro" class="size-3.5" />
                                    {{ $group['label'] }}
                                </div>
                                <div class="space-y-0.5">
                                    @foreach ($group['items'] as $item)
                                        @php $currentIndex = $itemIndex++; @endphp
                                        <a href="{{ $item['url'] }}" wire:navigate wire:click="close" role="option"
                                            data-result x-on:mouseenter="activeIndex = {{ $currentIndex }}"
                                            :aria-selected="activeIndex === {{ $currentIndex }}"
                                            :class="activeIndex === {{ $currentIndex }} ? 'bg-zinc-100 dark:bg-zinc-800/70' :
                                                ''"
                                            class="group flex items-center gap-3 rounded-lg px-2.5 py-1.5 transition-colors hover:bg-zinc-100 focus:bg-zinc-100 focus:outline-none dark:hover:bg-zinc-800/70 dark:focus:bg-zinc-800/70">
                                            <span
                                                class="flex size-7 shrink-0 items-center justify-center rounded-md border border-zinc-200/70 bg-zinc-50 text-zinc-400 transition-colors group-hover:text-zinc-600 dark:border-zinc-800 dark:bg-zinc-900 dark:group-hover:text-zinc-300">
                                                <flux:icon icon="{{ $group['icon'] }}" variant="micro"
                                                    class="size-3.5" />
                                            </span>
                                            <span
                                                class="min-w-0 flex-1 truncate text-xs font-medium text-zinc-800 dark:text-zinc-200">
                                                <x-highlight-text :text="$item['title']" :term="$trimmedTerm" />
                                            </span>
                                            <span
                                                class="max-w-[45%] shrink-0 truncate text-[11px] text-zinc-400 dark:text-zinc-500">
                                                <x-highlight-text :text="$item['subtitle']" :term="$trimmedTerm" />
                                            </span>
                                        </a>
                                    @endforeach
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            <!-- Footer hints -->
            @if ($totalItems > 0)
                <div
                    class="flex items-center justify-between gap-3 border-t border-zinc-200 px-4 py-2 dark:border-zinc-800">
                    <span class="text-[11px] text-zinc-400 dark:text-zinc-500">
                        {{ $totalItems }} {{ $totalItems === 1 ? __('result') : __('results') }}
                    </span>
                    <div class="hidden items-center gap-3 text-[11px] text-zinc-400 sm:flex dark:text-zinc-500">
                        <span class="flex items-center gap-1">
                            <kbd
                                class="rounded border border-zinc-200 bg-zinc-50 px-1 font-sans dark:border-zinc-700 dark:bg-zinc-800">↑</kbd>
                            <kbd
                                class="rounded border border-zinc-200 bg-zinc-50 px-1 font-sans dark:border-zinc-700 dark:bg-zinc-800">↓</kbd>
                            {{ __('Navigate') }}
                        </span>
                        <span class="flex items-center gap-1">
                            <kbd
                                class="rounded border border-zinc-200 bg-zinc-50 px-1 font-sans dark:border-zinc-700 dark:bg-zinc-800">↵</kbd>
                            {{ __('Open') }}
                        </span>
                        <span class="flex items-center gap-1">
                            <kbd
                                class="rounded border border-zinc-200 bg-zinc-50 px-1 font-sans dark:border-zinc-700 dark:bg-zinc-800">esc</kbd>
                            {{ __('Close') }}
                        </span>
                    </div>
                </div>
            @endif
        </div>
    </flux:modal>
</div>
