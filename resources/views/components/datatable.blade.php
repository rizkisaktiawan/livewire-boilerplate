@props(['paginator' => null])

<div
    class="rounded-xl border border-zinc-200 bg-white dark:border-zinc-700 dark:bg-zinc-900 overflow-hidden shadow-xs">
    <div class="overflow-x-auto">
        <table class="w-full text-left text-xs">
            @isset($head)
                <thead
                    class="bg-zinc-50 dark:bg-zinc-800/50 text-zinc-500 uppercase font-medium border-b border-zinc-200 dark:border-zinc-700">
                    {{ $head }}
                </thead>
            @endisset

            <tbody class="divide-y divide-zinc-200 dark:divide-zinc-700 text-zinc-700 dark:text-zinc-300">
                {{ $slot }}
            </tbody>
        </table>
    </div>

    @if ($paginator)
        <div class="flex flex-col sm:flex-row items-center justify-between gap-4 p-4 border-t border-zinc-200 dark:border-zinc-700 bg-zinc-50/50 dark:bg-zinc-800/20 text-xs text-zinc-500 dark:text-zinc-400">
            <div class="flex items-center gap-4 flex-wrap">
                @if ($paginator->total() > 0)
                    <span>
                        {{ __('Showing') }} 
                        <span class="font-medium text-zinc-700 dark:text-zinc-300">{{ $paginator->firstItem() ?? 0 }}</span> 
                        {{ __('to') }} 
                        <span class="font-medium text-zinc-700 dark:text-zinc-300">{{ $paginator->lastItem() ?? 0 }}</span> 
                        {{ __('of') }} 
                        <span class="font-medium text-zinc-700 dark:text-zinc-300">{{ $paginator->total() }}</span> 
                        {{ __('results') }}
                    </span>
                @else
                    <span>{{ __('No results found') }}</span>
                @endif

                <div class="flex items-center gap-2">
                    <span class="text-zinc-400 dark:text-zinc-500">{{ __('Rows:') }}</span>
                    <div class="relative">
                        <select wire:model.live="perPage" class="appearance-none rounded-lg border border-zinc-200 dark:border-zinc-700 bg-white dark:bg-zinc-900 text-xs py-1.5 pl-3 pr-8 text-zinc-700 dark:text-zinc-300 focus:outline-none focus:ring-2 focus:ring-zinc-500/20 focus:border-zinc-500 transition cursor-pointer">
                            <option value="10">10</option>
                            <option value="25">25</option>
                            <option value="50">50</option>
                            <option value="100">100</option>
                        </select>
                        <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-2 text-zinc-400 dark:text-zinc-500">
                            <svg class="size-3.5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                <path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 011.06.02L10 11.168l3.71-3.938a.75.75 0 111.08 1.04l-4.25 4.5a.75.75 0 01-1.08 0l-4.25-4.5a.75.75 0 01.02-1.06z" clip-rule="evenodd" />
                            </svg>
                        </div>
                    </div>
                </div>
            </div>

            @if (method_exists($paginator, 'hasPages') && $paginator->hasPages())
                <div class="flex items-center gap-1">
                    {{-- Previous Page Link --}}
                    @if ($paginator->onFirstPage())
                        <span class="px-2.5 py-1.5 rounded-lg border border-zinc-200 dark:border-zinc-700 text-zinc-400 dark:text-zinc-600 bg-zinc-50 dark:bg-zinc-800/50 cursor-not-allowed">
                            <svg class="size-3.5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M12.79 5.23a.75.75 0 01-.02 1.06L8.832 10l3.938 3.71a.75.75 0 11-1.04 1.08l-4.5-4.25a.75.75 0 010-1.08l4.5-4.25a.75.75 0 011.06.02z" clip-rule="evenodd" />
                            </svg>
                        </span>
                    @else
                        <button wire:click="previousPage" wire:loading.attr="disabled" class="px-2.5 py-1.5 rounded-lg border border-zinc-200 dark:border-zinc-700 text-zinc-600 dark:text-zinc-300 bg-white dark:bg-zinc-900 hover:bg-zinc-50 dark:hover:bg-zinc-800 transition focus:outline-none focus:ring-2 focus:ring-zinc-500/20">
                            <svg class="size-3.5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M12.79 5.23a.75.75 0 01-.02 1.06L8.832 10l3.938 3.71a.75.75 0 11-1.04 1.08l-4.5-4.25a.75.75 0 010-1.08l4.5-4.25a.75.75 0 011.06.02z" clip-rule="evenodd" />
                            </svg>
                        </button>
                    @endif

                    {{-- Smart Pagination Elements with Ellipsis --}}
                    @php
                        $currentPage = $paginator->currentPage();
                        $lastPage = $paginator->lastPage();
                        
                        // Generate smart range
                        $elements = [];
                        
                        if ($lastPage <= 7) {
                            $elements = range(1, $lastPage);
                        } else {
                            if ($currentPage <= 4) {
                                $elements = [1, 2, 3, 4, 5, '...', $lastPage];
                            } elseif ($currentPage >= $lastPage - 3) {
                                $elements = [1, '...', $lastPage - 4, $lastPage - 3, $lastPage - 2, $lastPage - 1, $lastPage];
                            } else {
                                $elements = [1, '...', $currentPage - 1, $currentPage, $currentPage + 1, '...', $lastPage];
                            }
                        }
                    @endphp

                    @foreach ($elements as $element)
                        @if ($element === '...')
                            <span class="px-2.5 py-1.5 text-zinc-400 dark:text-zinc-600 font-medium">...</span>
                        @else
                            @if ($element == $currentPage)
                                <span class="px-3 py-1.5 rounded-lg bg-zinc-900 dark:bg-zinc-100 text-white dark:text-zinc-900 font-medium shadow-sm">
                                    {{ $element }}
                                </span>
                            @else
                                <button wire:click="gotoPage({{ $element }})" class="px-3 py-1.5 rounded-lg border border-zinc-200 dark:border-zinc-700 text-zinc-600 dark:text-zinc-300 bg-white dark:bg-zinc-900 hover:bg-zinc-50 dark:hover:bg-zinc-800 transition focus:outline-none focus:ring-2 focus:ring-zinc-500/20">
                                    {{ $element }}
                                </button>
                            @endif
                        @endif
                    @endforeach

                    {{-- Next Page Link --}}
                    @if ($paginator->hasMorePages())
                        <button wire:click="nextPage" wire:loading.attr="disabled" class="px-2.5 py-1.5 rounded-lg border border-zinc-200 dark:border-zinc-700 text-zinc-600 dark:text-zinc-300 bg-white dark:bg-zinc-900 hover:bg-zinc-50 dark:hover:bg-zinc-800 transition focus:outline-none focus:ring-2 focus:ring-zinc-500/20">
                            <svg class="size-3.5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M7.21 14.77a.75.75 0 01.02-1.06L11.168 10 7.23 6.29a.75.75 0 111.04-1.08l4.5 4.25a.75.75 0 010 1.08l-4.5 4.25a.75.75 0 01-1.06-.02z" clip-rule="evenodd" />
                            </svg>
                        </button>
                    @else
                        <span class="px-2.5 py-1.5 rounded-lg border border-zinc-200 dark:border-zinc-700 text-zinc-400 dark:text-zinc-600 bg-zinc-50 dark:bg-zinc-800/50 cursor-not-allowed">
                            <svg class="size-3.5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M7.21 14.77a.75.75 0 01.02-1.06L11.168 10 7.23 6.29a.75.75 0 111.04-1.08l4.5 4.25a.75.75 0 010 1.08l-4.5 4.25a.75.75 0 01-1.06-.02z" clip-rule="evenodd" />
                            </svg>
                        </span>
                    @endif
                </div>
            @endif
        </div>
    @endif
</div>
