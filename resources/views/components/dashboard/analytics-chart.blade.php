@props([
    'chartData',
    'departments',
    'totalDeptUsers',
])

<div class="p-6 rounded-xl border border-zinc-200 dark:border-zinc-800 bg-white dark:bg-zinc-900 shadow-sm space-y-6"
    x-data="{ chartTab: 'users' }">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h3 class="text-base font-semibold text-zinc-900 dark:text-zinc-100">{{ __('Analytics Growth Chart') }}</h3>
            <p class="text-xs text-zinc-500 dark:text-zinc-400">
                {{ __('Visualizing user registration trends over the selected period.') }}</p>
        </div>
        <div class="flex items-center gap-1 bg-zinc-100 dark:bg-zinc-800 p-1 rounded-lg text-xs font-medium">
            <button type="button" @click="chartTab = 'users'"
                :class="chartTab === 'users' ? 'bg-white dark:bg-zinc-700 text-zinc-900 dark:text-zinc-100 shadow-xs' :
                    'text-zinc-500 hover:text-zinc-900 dark:hover:text-zinc-200'"
                class="px-3 py-1.5 rounded-md transition-all">
                {{ __('User Registrations') }}
            </button>
            <button type="button" @click="chartTab = 'departments'"
                :class="chartTab === 'departments' ?
                    'bg-white dark:bg-zinc-700 text-zinc-900 dark:text-zinc-100 shadow-xs' :
                    'text-zinc-500 hover:text-zinc-900 dark:hover:text-zinc-200'"
                class="px-3 py-1.5 rounded-md transition-all">
                {{ __('Department Shares') }}
            </button>
        </div>
    </div>

    <div x-show="chartTab === 'users'" class="space-y-4">
        @if ($chartData->isEmpty())
            <div class="h-64 flex flex-col items-center justify-center text-zinc-400 text-xs">
                <flux:icon name="chart-bar" class="size-8 mb-2 opacity-50" />
                <span>{{ __('No registration data available for this period.') }}</span>
            </div>
        @else
            @php
                $maxCount = max($chartData->max('count'), 1);
            @endphp
            <div class="h-64 flex items-end gap-2 pt-8 pb-2 px-4 border-b border-zinc-200 dark:border-zinc-800 relative">
                <div class="absolute inset-0 flex flex-col justify-between pointer-events-none opacity-20">
                    <div class="border-b border-dashed border-zinc-400 w-full"></div>
                    <div class="border-b border-dashed border-zinc-400 w-full"></div>
                    <div class="border-b border-dashed border-zinc-400 w-full"></div>
                    <div class="border-b border-dashed border-zinc-400 w-full"></div>
                </div>

                @foreach ($chartData as $point)
                    @php
                        $heightPercent = max(round(($point->count / $maxCount) * 100), 8);
                    @endphp
                    <div class="flex-1 flex flex-col items-center gap-2 h-full justify-end group/bar relative">
                        <div
                            class="absolute -top-10 opacity-0 group-hover/bar:opacity-100 transition-opacity bg-zinc-900 dark:bg-zinc-100 text-white dark:text-zinc-950 text-[10px] font-semibold px-2 py-1 rounded shadow-md pointer-events-none whitespace-nowrap z-10">
                            {{ $point->date }}: {{ $point->count }} users
                        </div>
                        <div class="w-full max-w-9 bg-indigo-600 dark:bg-indigo-500 hover:bg-indigo-500 dark:hover:bg-indigo-400 rounded-t-md transition-all duration-300"
                            style="height: {{ $heightPercent }}%;"></div>
                        <span
                            class="text-[10px] text-zinc-400 dark:text-zinc-500 truncate max-w-full rotate-[-30deg] sm:rotate-0">{{ \Carbon\Carbon::parse($point->date)->format('M d') }}</span>
                    </div>
                @endforeach
            </div>
            <div class="flex items-center justify-between text-xs text-zinc-500 px-2">
                <span>{{ __('Total data points: :count', ['count' => $chartData->count()]) }}</span>
                <span class="font-medium text-indigo-600 dark:text-indigo-400">{{ __('Peak: :max registrations', ['max' => $chartData->max('count')]) }}</span>
            </div>
        @endif
    </div>

    <div x-show="chartTab === 'departments'" class="space-y-4" style="display: none;">
        @if ($departments->isEmpty())
            <div class="h-64 flex flex-col items-center justify-center text-zinc-400 text-xs">
                <flux:icon name="building-office" class="size-8 mb-2 opacity-50" />
                <span>{{ __('No department data available.') }}</span>
            </div>
        @else
            <div class="h-64 flex flex-col justify-center space-y-4 px-4">
                @foreach ($departments as $department)
                    @php
                        $departmentShare = round(($department->users_count / $totalDeptUsers) * 100);
                    @endphp
                    <div class="space-y-1">
                        <div class="flex items-center justify-between text-xs font-medium">
                            <span class="text-zinc-800 dark:text-zinc-200">{{ $department->name }}</span>
                            <span class="text-zinc-500">{{ $department->users_count }} users
                                ({{ $departmentShare }}%)
                            </span>
                        </div>
                        <div class="w-full bg-zinc-100 dark:bg-zinc-800 rounded-full h-3 overflow-hidden">
                            <div class="bg-linear-to-r from-indigo-500 to-violet-600 h-3 rounded-full transition-all duration-500"
                                style="width: {{ max($departmentShare, 6) }}%;"></div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</div>
