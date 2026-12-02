<div class="space-y-4">
    <div class="bg-white dark:bg-zinc-900 rounded-xl border border-zinc-200 dark:border-zinc-800 p-4 sm:p-6 shadow-xs space-y-4 sm:space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 pb-4 border-b border-zinc-100 dark:border-zinc-800">
            <div class="min-w-0">
                <flux:heading size="lg">{{ __('Organizational Tree Structure') }}</flux:heading>
                <flux:text class="text-xs mt-0.5">{{ __('Visual hierarchical breakdown of parent and child departments.') }}</flux:text>
            </div>

            <div class="flex flex-wrap items-center gap-2 shrink-0">
                <flux:badge variant="pill" size="sm">
                    {{ trans_choice(':count department|:count departments', $treeTotal) }}
                </flux:badge>

                @if ($rootDepartments->count() !== $treeTotal)
                    <flux:badge variant="subtle" size="sm">
                        {{ trans_choice(':count root|:count roots', $rootDepartments->count()) }}
                    </flux:badge>
                @endif

                @if ($rootDepartments->count() !== $treeTotal && ! filled($search))
                    @if ($collapsed === [])
                        <flux:button size="xs" variant="ghost" icon="arrows-pointing-in" wire:click="collapseAll">
                            {{ __('Collapse all') }}
                        </flux:button>
                    @else
                        <flux:button size="xs" variant="ghost" icon="arrows-pointing-out" wire:click="expandAll">
                            {{ __('Expand all') }}
                        </flux:button>
                    @endif
                @endif
            </div>
        </div>

        @if ($rootDepartments->isEmpty())
            <div class="py-12 text-center">
                <x-modules.no-results :search="$search" :label="__('No departments found.')" />
            </div>
        @else
            <ul role="tree" class="space-y-3" aria-label="{{ __('Department hierarchy') }}">
                @foreach ($rootDepartments as $root)
                    @include('department.tree-node', ['dept' => $root, 'level' => 0])
                @endforeach
            </ul>
        @endif
    </div>
</div>
