<section class="w-full space-y-6">
    <x-dashboard.header />

    @foreach (config('dashboard.widgets', []) as $widget)
        @include($widget)
    @endforeach

    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <x-dashboard.kpi-card :label="__('Total Users')" :value="$totalUsers" icon="users" tone="indigo"
            :badge="__('+:count new', ['count' => $newUsersCount])" :context="__(':count active', ['count' => $activeUsersCount])"
            :href="route('users.index')" :link-label="__('View all')" />

        <x-dashboard.kpi-card :label="__('Roles & Permissions')" :value="$totalRoles" icon="shield-check" tone="violet"
            :context="__(':count permissions', ['count' => $totalPermissions])" :href="route('roles.index')"
            :link-label="__('Manage')" />

        <x-dashboard.kpi-card :label="__('Departments')" :value="$totalDepartments" icon="building-office" tone="sky"
            :context="__(':count users assigned', ['count' => $departments->sum('users_count')])"
            :href="route('departments.index')" :link-label="__('Manage')" />

        <x-dashboard.kpi-card :label="__('Activity Logs')" :value="$totalActivityLogs" icon="clock" tone="amber"
            :context="$dateRange === 'all' ? __('All Time') : __('Last :days days', ['days' => $dateRange])"
            :href="route('activity-logs')" :link-label="__('View logs')" />
    </div>

    <x-dashboard.analytics-chart :chart-data="$chartData" :activity-chart="$activityChart" :monthly="$dateRange === 'all'" />

    <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
        <x-dashboard.recent-activity :logs="$recentLogs" class="lg:col-span-2" />

        <div class="space-y-6">
            <x-dashboard.action-breakdown :actions="$actionBreakdown" :max-count="$maxActionCount" />
            <x-dashboard.department-summary :departments="$departments" :total-dept-users="$totalDeptUsers" />
        </div>
    </div>
</section>
