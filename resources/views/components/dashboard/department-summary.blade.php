@props([
    'departments',
    'totalDeptUsers',
])

<div class="p-6 rounded-xl border border-zinc-200 dark:border-zinc-800 bg-white dark:bg-zinc-900 shadow-sm space-y-4">
    <div class="flex items-center justify-between">
        <div>
            <h3 class="text-base font-semibold text-zinc-900 dark:text-zinc-100">{{ __('Departments') }}</h3>
            <p class="text-xs text-zinc-500 dark:text-zinc-400">
                {{ __('User distribution across units.') }}</p>
        </div>
        <flux:button href="{{ route('departments.index') }}" variant="ghost" size="sm">
            {{ __('Manage') }}
        </flux:button>
    </div>

    <div class="space-y-3">
        @forelse ($departments as $department)
            @php
                $departmentPercentage = round(($department->users_count / $totalDeptUsers) * 100);
            @endphp
            <div class="space-y-1.5 p-3 rounded-lg bg-zinc-50 dark:bg-zinc-800/40 border border-zinc-100 dark:border-zinc-800/80">
                <div class="flex items-center justify-between">
                    <h4 class="text-xs font-medium text-zinc-900 dark:text-zinc-100">{{ $department->name }}</h4>
                    <span class="text-xs font-semibold text-zinc-800 dark:text-zinc-200">
                        {{ $department->users_count }} {{ __('users') }} ({{ $departmentPercentage }}%)
                    </span>
                </div>
                <div class="w-full bg-zinc-200 dark:bg-zinc-700 rounded-full h-1.5 overflow-hidden">
                    <div class="bg-indigo-600 dark:bg-indigo-400 h-1.5 rounded-full transition-all duration-500"
                        style="width: {{ max($departmentPercentage, 4) }}%;"></div>
                </div>
            </div>
        @empty
            <div class="py-6 text-center text-zinc-500 text-xs">
                {{ __('No departments available.') }}
            </div>
        @endforelse
    </div>
</div>
