<div class="space-y-4">
    <div class="bg-white dark:bg-zinc-900 rounded-xl border border-zinc-200 dark:border-zinc-800 p-4 sm:p-6 shadow-xs space-y-4 sm:space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 pb-4 border-b border-zinc-100 dark:border-zinc-800">
            <div class="min-w-0">
                <flux:heading size="lg">{{ __('Business Unit Tree Structure') }}</flux:heading>
                <flux:text class="text-xs mt-0.5">{{ __('Visual hierarchical breakdown of parent and child business units.') }}</flux:text>
            </div>

            <div class="flex flex-wrap items-center gap-2 shrink-0">
                <flux:badge variant="pill" size="sm">
                    {{ trans_choice(':count business unit|:count business units', $treeTotal) }}
                </flux:badge>
            </div>
        </div>

        @if ($rootBusinessUnits->isEmpty())
            <div class="py-12 text-center">
                <x-modules.no-results :search="$search" :label="__('No business units found.')" />
            </div>
        @else
            <ul role="tree" class="space-y-3" aria-label="{{ __('Business unit hierarchy') }}">
                @foreach ($rootBusinessUnits as $root)
                    @include('business-unit.tree-node', ['unit' => $root, 'level' => 0])
                @endforeach
            </ul>
        @endif
    </div>
</div>
