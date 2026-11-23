<div class="space-y-4">
    <div class="bg-white dark:bg-zinc-900 rounded-xl border border-zinc-200 dark:border-zinc-800 p-6 shadow-xs space-y-6">
        <div class="flex items-center justify-between pb-4 border-b border-zinc-100 dark:border-zinc-800">
            <div>
                <flux:heading size="lg">{{ __('Organizational Tree Structure') }}</flux:heading>
                <flux:text class="text-xs mt-0.5">{{ __('Visual hierarchical breakdown of parent and child departments.') }}</flux:text>
            </div>
            <flux:badge variant="pill" size="sm">{{ $rootDepartments->count() }} {{ __('Root Units') }}</flux:badge>
        </div>

        <div class="space-y-4">
            @forelse ($rootDepartments as $root)
                @include('department.tree-node', ['dept' => $root, 'level' => 0])
            @empty
                <div class="text-center py-12 text-zinc-500 text-sm">
                    {{ __('No departments found.') }}
                </div>
            @endforelse
        </div>
    </div>
</div>
