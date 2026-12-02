<section class="w-full space-y-6">
    <!-- Welcome Header & Date Range Filter -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <flux:heading level="1" size="xl">{{ __('Analytics & Dashboard Overview') }}</flux:heading>
            <flux:subheading>
                {{ __('Welcome back, :name. Here is your advanced reporting and system metrics.', ['name' => auth()->user()->name]) }}
            </flux:subheading>
        </div>
        <div class="flex items-center gap-3">
            <div class="w-40">
                <flux:select wire:model.live="dateRange" size="sm">
                    <option value="7">{{ __('Last 7 Days') }}</option>
                    <option value="30">{{ __('Last 30 Days') }}</option>
                    <option value="90">{{ __('Last 90 Days') }}</option>
                    <option value="all">{{ __('All Time') }}</option>
                </flux:select>
            </div>
            <flux:button wire:click="exportReport" variant="outline" icon="arrow-down-tray" size="sm">
                {{ __('Export Report') }}
            </flux:button>
            <flux:button href="{{ route('users.index') }}" variant="primary" icon="users" size="sm">
                {{ __('Manage Users') }}
            </flux:button>
        </div>
    </div>

    <!-- System Health / Quick Info Banner -->
    <div
        class="rounded-xl border border-zinc-200 dark:border-zinc-800 bg-linear-to-r from-zinc-50 via-white to-zinc-50 dark:from-zinc-900/80 dark:via-zinc-900 dark:to-zinc-900/80 p-4 shadow-xs flex flex-wrap items-center justify-between gap-4">
        <div class="flex items-center gap-3">
            <div class="p-2 rounded-lg bg-emerald-500/10 text-emerald-600 dark:text-emerald-400">
                <flux:icon name="check-circle" class="size-5" />
            </div>
            <div>
                <h4 class="text-xs font-semibold text-zinc-900 dark:text-zinc-100">
                    {{ __('System Status: Operational') }}</h4>
                <p class="text-[11px] text-zinc-500">
                    {{ __('Laravel 13 • PHP 8.5 • Database Connected • All Services Active') }}</p>
            </div>
        </div>
        <div class="flex items-center gap-4 text-xs text-zinc-500">
            <span class="flex items-center gap-1.5"><span
                    class="size-2 rounded-full bg-emerald-500 animate-pulse"></span> Live Monitoring</span>
            <span>{{ now()->format('D, M j, Y') }}</span>
        </div>
    </div>

    <!-- KPI Cards Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <!-- Total Users -->
        <div
            class="p-5 rounded-xl border border-zinc-200 dark:border-zinc-800 bg-white dark:bg-zinc-900 shadow-sm flex flex-col justify-between">
            <div class="flex items-center justify-between">
                <span
                    class="text-xs font-medium text-zinc-500 dark:text-zinc-400 uppercase tracking-wider">{{ __('Total Users') }}</span>
                <div class="p-2 rounded-lg bg-zinc-100 dark:bg-zinc-800 text-zinc-700 dark:text-zinc-300">
                    <flux:icon name="users" class="size-5" />
                </div>
            </div>
            <div class="mt-4 flex items-baseline justify-between">
                <div>
                    <span class="text-2xl font-semibold text-zinc-900 dark:text-zinc-100">{{ $totalUsers }}</span>
                    <span class="ml-2 text-xs text-emerald-600 dark:text-emerald-400 font-medium">+{{ $newUsersCount }}
                        {{ __('new') }}</span>
                </div>
                <a href="{{ route('users.index') }}"
                    class="text-xs font-medium text-zinc-600 dark:text-zinc-400 hover:underline flex items-center gap-1">
                    {{ __('View all') }} &rarr;
                </a>
            </div>
        </div>

        <!-- Total Roles -->
        <div
            class="p-5 rounded-xl border border-zinc-200 dark:border-zinc-800 bg-white dark:bg-zinc-900 shadow-sm flex flex-col justify-between">
            <div class="flex items-center justify-between">
                <span
                    class="text-xs font-medium text-zinc-500 dark:text-zinc-400 uppercase tracking-wider">{{ __('Roles & Permissions') }}</span>
                <div class="p-2 rounded-lg bg-zinc-100 dark:bg-zinc-800 text-zinc-700 dark:text-zinc-300">
                    <flux:icon name="shield-check" class="size-5" />
                </div>
            </div>
            <div class="mt-4 flex items-baseline justify-between">
                <span class="text-2xl font-semibold text-zinc-900 dark:text-zinc-100">{{ $totalRoles }}</span>
                <a href="{{ route('roles.index') }}"
                    class="text-xs font-medium text-zinc-600 dark:text-zinc-400 hover:underline flex items-center gap-1">
                    {{ __('Manage') }} &rarr;
                </a>
            </div>
        </div>

        <!-- Total Departments -->
        <div
            class="p-5 rounded-xl border border-zinc-200 dark:border-zinc-800 bg-white dark:bg-zinc-900 shadow-sm flex flex-col justify-between">
            <div class="flex items-center justify-between">
                <span
                    class="text-xs font-medium text-zinc-500 dark:text-zinc-400 uppercase tracking-wider">{{ __('Departments') }}</span>
                <div class="p-2 rounded-lg bg-zinc-100 dark:bg-zinc-800 text-zinc-700 dark:text-zinc-300">
                    <flux:icon name="building-office" class="size-5" />
                </div>
            </div>
            <div class="mt-4 flex items-baseline justify-between">
                <span class="text-2xl font-semibold text-zinc-900 dark:text-zinc-100">{{ $totalDepartments }}</span>
                <a href="{{ route('departments.index') }}"
                    class="text-xs font-medium text-zinc-600 dark:text-zinc-400 hover:underline flex items-center gap-1">
                    {{ __('Manage') }} &rarr;
                </a>
            </div>
        </div>

        <!-- Total Activity Logs -->
        <div
            class="p-5 rounded-xl border border-zinc-200 dark:border-zinc-800 bg-white dark:bg-zinc-900 shadow-sm flex flex-col justify-between">
            <div class="flex items-center justify-between">
                <span
                    class="text-xs font-medium text-zinc-500 dark:text-zinc-400 uppercase tracking-wider">{{ __('Activity Logs') }}</span>
                <div class="p-2 rounded-lg bg-zinc-100 dark:bg-zinc-800 text-zinc-700 dark:text-zinc-300">
                    <flux:icon name="clock" class="size-5" />
                </div>
            </div>
            <div class="mt-4 flex items-baseline justify-between">
                <span class="text-2xl font-semibold text-zinc-900 dark:text-zinc-100">{{ $totalActivityLogs }}</span>
                <a href="{{ route('activity-logs') }}"
                    class="text-xs font-medium text-zinc-600 dark:text-zinc-400 hover:underline flex items-center gap-1">
                    {{ __('View logs') }} &rarr;
                </a>
            </div>
        </div>
    </div>

    <!-- Interactive Analytics Chart Section -->
    <div class="p-6 rounded-xl border border-zinc-200 dark:border-zinc-800 bg-white dark:bg-zinc-900 shadow-sm space-y-6"
        x-data="{ chartTab: 'users' }">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h3 class="text-base font-semibold text-zinc-900 dark:text-zinc-100">{{ __('Analytics Growth Chart') }}
                </h3>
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

        <!-- Chart Tab 1: User Registrations Bar Chart -->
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
                <div
                    class="h-64 flex items-end gap-2 pt-8 pb-2 px-4 border-b border-zinc-200 dark:border-zinc-800 relative">
                    <!-- Background grid lines -->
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
                            <!-- Tooltip -->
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
                    <span
                        class="font-medium text-indigo-600 dark:text-indigo-400">{{ __('Peak: :max registrations', ['max' => $chartData->max('count')]) }}</span>
                </div>
            @endif
        </div>

        <!-- Chart Tab 2: Department Shares Visual Bar Chart -->
        <div x-show="chartTab === 'departments'" class="space-y-4" style="display: none;">
            @if ($departments->isEmpty())
                <div class="h-64 flex flex-col items-center justify-center text-zinc-400 text-xs">
                    <flux:icon name="building-office" class="size-8 mb-2 opacity-50" />
                    <span>{{ __('No department data available.') }}</span>
                </div>
            @else
                <div class="h-64 flex flex-col justify-center space-y-4 px-4">
                    @foreach ($departments as $dept)
                        @php
                            $deptShare = round(($dept->users_count / $totalDeptUsers) * 100);
                        @endphp
                        <div class="space-y-1">
                            <div class="flex items-center justify-between text-xs font-medium">
                                <span class="text-zinc-800 dark:text-zinc-200">{{ $dept->name }}</span>
                                <span class="text-zinc-500">{{ $dept->users_count }} users
                                    ({{ $deptShare }}%)
                                </span>
                            </div>
                            <div class="w-full bg-zinc-100 dark:bg-zinc-800 rounded-full h-3 overflow-hidden">
                                <div class="bg-linear-to-r from-indigo-500 to-violet-600 h-3 rounded-full transition-all duration-500"
                                    style="width: {{ max($deptShare, 6) }}%;"></div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>

    <!-- Analytics Breakdown & Recent Activity -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Recent Activity Logs (2 cols) -->
        <div
            class="lg:col-span-2 p-6 rounded-xl border border-zinc-200 dark:border-zinc-800 bg-white dark:bg-zinc-900 shadow-sm space-y-4">
            <div class="flex items-center justify-between">
                <div>
                    <h3 class="text-base font-semibold text-zinc-900 dark:text-zinc-100">
                        {{ __('Recent System Activity') }}</h3>
                    <p class="text-xs text-zinc-500 dark:text-zinc-400">
                        {{ __('Latest audited actions within the selected period.') }}</p>
                </div>
                <flux:button href="{{ route('activity-logs') }}" variant="ghost" size="sm">
                    {{ __('View All') }}
                </flux:button>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead class="border-b border-zinc-200 dark:border-zinc-800 text-zinc-500 font-medium">
                        <tr>
                            <th class="pb-3">{{ __('User') }}</th>
                            <th class="pb-3">{{ __('Action') }}</th>
                            <th class="pb-3">{{ __('Description') }}</th>
                            <th class="pb-3 text-end">{{ __('Time') }}</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-zinc-100 dark:divide-zinc-800/60">
                        @forelse ($recentLogs as $log)
                            <tr>
                                <td class="py-3 font-medium text-zinc-900 dark:text-zinc-100">
                                    {{ $log->user?->name ?? __('System') }}
                                </td>
                                <td class="py-3">
                                    <span
                                        class="px-2 py-0.5 rounded font-mono text-[10px] bg-zinc-100 dark:bg-zinc-800 text-zinc-800 dark:text-zinc-200">
                                        {{ $log->action }}
                                    </span>
                                </td>
                                <td class="py-3 text-zinc-600 dark:text-zinc-400 truncate max-w-xs">
                                    {{ $log->description ?? '-' }}
                                </td>
                                <td class="py-3 text-end text-zinc-400 dark:text-zinc-500">
                                    {{ $log->created_at?->diffForHumans() }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="py-6 text-center text-zinc-500">
                                    {{ __('No activity logs found for this period.') }}
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Action Breakdown & Departments (1 col) -->
        <div class="space-y-6">
            <!-- Action Breakdown (Infographic Bars) -->
            <div
                class="p-6 rounded-xl border border-zinc-200 dark:border-zinc-800 bg-white dark:bg-zinc-900 shadow-sm space-y-4">
                <div>
                    <h3 class="text-base font-semibold text-zinc-900 dark:text-zinc-100">{{ __('Action Breakdown') }}
                    </h3>
                    <p class="text-xs text-zinc-500 dark:text-zinc-400">
                        {{ __('Audited activity distribution & frequency.') }}</p>
                </div>

                <div class="space-y-3">
                    @forelse ($actionBreakdown as $action)
                        @php
                            $percentage = round(($action->count / $maxActionCount) * 100);
                        @endphp
                        <div class="space-y-1">
                            <div class="flex items-center justify-between text-xs">
                                <span class="font-mono text-zinc-700 dark:text-zinc-300">{{ $action->action }}</span>
                                <span
                                    class="font-semibold text-zinc-900 dark:text-zinc-100">{{ $action->count }}</span>
                            </div>
                            <div class="w-full bg-zinc-100 dark:bg-zinc-800 rounded-full h-2 overflow-hidden">
                                <div class="bg-zinc-800 dark:bg-zinc-200 h-2 rounded-full transition-all duration-500"
                                    style="width: {{ max($percentage, 5) }}%;"></div>
                            </div>
                        </div>
                    @empty
                        <div class="py-4 text-center text-zinc-500 text-xs">
                            {{ __('No actions recorded.') }}
                        </div>
                    @endforelse
                </div>
            </div>

            <!-- Departments Summary (Infographic Distribution Bars) -->
            <div
                class="p-6 rounded-xl border border-zinc-200 dark:border-zinc-800 bg-white dark:bg-zinc-900 shadow-sm space-y-4">
                <div class="flex items-center justify-between">
                    <div>
                        <h3 class="text-base font-semibold text-zinc-900 dark:text-zinc-100">{{ __('Departments') }}
                        </h3>
                        <p class="text-xs text-zinc-500 dark:text-zinc-400">
                            {{ __('User distribution across units.') }}</p>
                    </div>
                    <flux:button href="{{ route('departments.index') }}" variant="ghost" size="sm">
                        {{ __('Manage') }}
                    </flux:button>
                </div>

                <div class="space-y-3">
                    @forelse ($departments as $dept)
                        @php
                            $deptPercentage = round(($dept->users_count / $totalDeptUsers) * 100);
                        @endphp
                        <div
                            class="space-y-1.5 p-3 rounded-lg bg-zinc-50 dark:bg-zinc-800/40 border border-zinc-100 dark:border-zinc-800/80">
                            <div class="flex items-center justify-between">
                                <div>
                                    <h4 class="text-xs font-medium text-zinc-900 dark:text-zinc-100">
                                        {{ $dept->name }}</h4>
                                </div>
                                <span class="text-xs font-semibold text-zinc-800 dark:text-zinc-200">
                                    {{ $dept->users_count }} {{ __('users') }} ({{ $deptPercentage }}%)
                                </span>
                            </div>
                            <div class="w-full bg-zinc-200 dark:bg-zinc-700 rounded-full h-1.5 overflow-hidden">
                                <div class="bg-indigo-600 dark:bg-indigo-400 h-1.5 rounded-full transition-all duration-500"
                                    style="width: {{ max($deptPercentage, 4) }}%;"></div>
                            </div>
                        </div>
                    @empty
                        <div class="py-6 text-center text-zinc-500 text-xs">
                            {{ __('No departments available.') }}
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</section>
