<section class="w-full space-y-6">
    <!-- Welcome Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <flux:heading level="1" size="xl">{{ __('Dashboard Overview') }}</flux:heading>
            <flux:subheading>{{ __('Welcome back, :name. Here is your system summary and recent activity.', ['name' => auth()->user()->name]) }}</flux:subheading>
        </div>
        <div class="flex items-center gap-2">
            <flux:button href="{{ route('users.index') }}" variant="primary" icon="users" size="sm">
                {{ __('Manage Users') }}
            </flux:button>
            <flux:button href="{{ route('activity-logs') }}" variant="outline" icon="clock" size="sm">
                {{ __('Activity Logs') }}
            </flux:button>
        </div>
    </div>

    <!-- KPI Cards Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <!-- Total Users -->
        <div class="p-5 rounded-xl border border-zinc-200 dark:border-zinc-800 bg-white dark:bg-zinc-900 shadow-sm flex flex-col justify-between">
            <div class="flex items-center justify-between">
                <span class="text-xs font-medium text-zinc-500 dark:text-zinc-400 uppercase tracking-wider">{{ __('Total Users') }}</span>
                <div class="p-2 rounded-lg bg-zinc-100 dark:bg-zinc-800 text-zinc-700 dark:text-zinc-300">
                    <flux:icon name="users" class="size-5" />
                </div>
            </div>
            <div class="mt-4 flex items-baseline justify-between">
                <span class="text-2xl font-semibold text-zinc-900 dark:text-zinc-100">{{ $totalUsers }}</span>
                <a href="{{ route('users.index') }}" class="text-xs font-medium text-zinc-600 dark:text-zinc-400 hover:underline flex items-center gap-1">
                    {{ __('View all') }} &rarr;
                </a>
            </div>
        </div>

        <!-- Total Roles -->
        <div class="p-5 rounded-xl border border-zinc-200 dark:border-zinc-800 bg-white dark:bg-zinc-900 shadow-sm flex flex-col justify-between">
            <div class="flex items-center justify-between">
                <span class="text-xs font-medium text-zinc-500 dark:text-zinc-400 uppercase tracking-wider">{{ __('Roles & Permissions') }}</span>
                <div class="p-2 rounded-lg bg-zinc-100 dark:bg-zinc-800 text-zinc-700 dark:text-zinc-300">
                    <flux:icon name="shield-check" class="size-5" />
                </div>
            </div>
            <div class="mt-4 flex items-baseline justify-between">
                <span class="text-2xl font-semibold text-zinc-900 dark:text-zinc-100">{{ $totalRoles }}</span>
                <a href="{{ route('roles.index') }}" class="text-xs font-medium text-zinc-600 dark:text-zinc-400 hover:underline flex items-center gap-1">
                    {{ __('Manage') }} &rarr;
                </a>
            </div>
        </div>

        <!-- Total Departments -->
        <div class="p-5 rounded-xl border border-zinc-200 dark:border-zinc-800 bg-white dark:bg-zinc-900 shadow-sm flex flex-col justify-between">
            <div class="flex items-center justify-between">
                <span class="text-xs font-medium text-zinc-500 dark:text-zinc-400 uppercase tracking-wider">{{ __('Departments') }}</span>
                <div class="p-2 rounded-lg bg-zinc-100 dark:bg-zinc-800 text-zinc-700 dark:text-zinc-300">
                    <flux:icon name="building-office" class="size-5" />
                </div>
            </div>
            <div class="mt-4 flex items-baseline justify-between">
                <span class="text-2xl font-semibold text-zinc-900 dark:text-zinc-100">{{ $totalDepartments }}</span>
                <a href="{{ route('departments.index') }}" class="text-xs font-medium text-zinc-600 dark:text-zinc-400 hover:underline flex items-center gap-1">
                    {{ __('Manage') }} &rarr;
                </a>
            </div>
        </div>

        <!-- Total Activity Logs -->
        <div class="p-5 rounded-xl border border-zinc-200 dark:border-zinc-800 bg-white dark:bg-zinc-900 shadow-sm flex flex-col justify-between">
            <div class="flex items-center justify-between">
                <span class="text-xs font-medium text-zinc-500 dark:text-zinc-400 uppercase tracking-wider">{{ __('Activity Logs') }}</span>
                <div class="p-2 rounded-lg bg-zinc-100 dark:bg-zinc-800 text-zinc-700 dark:text-zinc-300">
                    <flux:icon name="clock" class="size-5" />
                </div>
            </div>
            <div class="mt-4 flex items-baseline justify-between">
                <span class="text-2xl font-semibold text-zinc-900 dark:text-zinc-100">{{ $totalActivityLogs }}</span>
                <a href="{{ route('activity-logs') }}" class="text-xs font-medium text-zinc-600 dark:text-zinc-400 hover:underline flex items-center gap-1">
                    {{ __('View logs') }} &rarr;
                </a>
            </div>
        </div>
    </div>

    <!-- Two Columns Section: Recent Activity & Departments breakdown -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Recent Activity Logs (2 cols) -->
        <div class="lg:col-span-2 p-6 rounded-xl border border-zinc-200 dark:border-zinc-800 bg-white dark:bg-zinc-900 shadow-sm space-y-4">
            <div class="flex items-center justify-between">
                <div>
                    <h3 class="text-base font-semibold text-zinc-900 dark:text-zinc-100">{{ __('Recent System Activity') }}</h3>
                    <p class="text-xs text-zinc-500 dark:text-zinc-400">{{ __('Latest audited actions across the platform.') }}</p>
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
                                    <span class="px-2 py-0.5 rounded font-mono text-[10px] bg-zinc-100 dark:bg-zinc-800 text-zinc-800 dark:text-zinc-200">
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
                                    {{ __('No activity logs found.') }}
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Departments Summary (1 col) -->
        <div class="p-6 rounded-xl border border-zinc-200 dark:border-zinc-800 bg-white dark:bg-zinc-900 shadow-sm space-y-4">
            <div class="flex items-center justify-between">
                <div>
                    <h3 class="text-base font-semibold text-zinc-900 dark:text-zinc-100">{{ __('Departments') }}</h3>
                    <p class="text-xs text-zinc-500 dark:text-zinc-400">{{ __('Users per department.') }}</p>
                </div>
                <flux:button href="{{ route('departments.index') }}" variant="ghost" size="sm">
                    {{ __('Manage') }}
                </flux:button>
            </div>

            <div class="space-y-3">
                @forelse ($departments as $dept)
                    <div class="flex items-center justify-between p-3 rounded-lg bg-zinc-50 dark:bg-zinc-800/40 border border-zinc-100 dark:border-zinc-800/80">
                        <div>
                            <h4 class="text-xs font-medium text-zinc-900 dark:text-zinc-100">{{ $dept->name }}</h4>
                            <p class="text-[11px] text-zinc-500">{{ $dept->description ?: __('No description') }}</p>
                        </div>
                        <span class="px-2 py-1 rounded-md text-xs font-semibold bg-zinc-200 dark:bg-zinc-700 text-zinc-800 dark:text-zinc-200">
                            {{ $dept->users_count }} {{ __('users') }}
                        </span>
                    </div>
                @empty
                    <div class="py-6 text-center text-zinc-500 text-xs">
                        {{ __('No departments available.') }}
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</section>
