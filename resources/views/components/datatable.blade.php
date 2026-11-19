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
        <div class="flex flex-col sm:flex-row items-center justify-between gap-4 p-4 border-t border-zinc-200 dark:border-zinc-700 bg-zinc-50 dark:bg-zinc-800/30 text-xs text-zinc-500">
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

                <div class="flex items-center gap-1.5">
                    <span>{{ __('Per page:') }}</span>
                    <select wire:model.live="perPage" class="rounded-md border border-zinc-300 dark:border-zinc-700 bg-white dark:bg-zinc-900 text-xs py-1 px-2 text-zinc-700 dark:text-zinc-300 focus:outline-none focus:ring-1 focus:ring-zinc-400">
                        <option value="10">10</option>
                        <option value="25">25</option>
                        <option value="50">50</option>
                        <option value="100">100</option>
                    </select>
                </div>
            </div>

            @if (method_exists($paginator, 'hasPages') && $paginator->hasPages())
                <div>
                    {{ $paginator->links() }}
                </div>
            @endif
        </div>
    @endif
</div>
