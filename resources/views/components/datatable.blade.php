@props([
    'paginator' => null,
    'pageSizes' => [10, 25, 50, 100],
])

<div class="rounded-xl border border-zinc-200 bg-white dark:border-zinc-700 dark:bg-zinc-900 overflow-hidden shadow-xs">
    <div class="overflow-x-auto">
        <table class="w-full text-left text-xs">
            @isset($head)
                <thead class="bg-zinc-50 dark:bg-zinc-800/50 text-zinc-500 uppercase font-medium border-b border-zinc-200 dark:border-zinc-700">
                    {{ $head }}
                </thead>
            @endisset

            <tbody class="divide-y divide-zinc-200 dark:divide-zinc-700 text-zinc-700 dark:text-zinc-300">
                {{ $slot }}
            </tbody>
        </table>
    </div>

    @if ($paginator)
        <x-datatable.footer :paginator="$paginator" :page-sizes="$pageSizes" />
    @endif
</div>
