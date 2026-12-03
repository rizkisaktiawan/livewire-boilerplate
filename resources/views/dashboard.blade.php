<section class="w-full space-y-6">
    <x-dashboard.header />

    @foreach (config('dashboard.widgets', []) as $widget)
        @include($widget)
    @endforeach

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <x-dashboard.kpi-card :label="__('Total Users')" :value="$totalUsers" icon="users"
            :badge="__('+:count new', ['count' => $newUsersCount])" :href="route('users.index')"
            :link-label="__('View all')" />

        <x-dashboard.kpi-card :label="__('Roles & Permissions')" :value="$totalRoles" icon="shield-check"
            :href="route('roles.index')" :link-label="__('Manage')" />

        <x-dashboard.kpi-card :label="__('Departments')" :value="$totalDepartments" icon="building-office"
            :href="route('departments.index')" :link-label="__('Manage')" />

        <x-dashboard.kpi-card :label="__('Activity Logs')" :value="$totalActivityLogs" icon="clock"
            :href="route('activity-logs')" :link-label="__('View logs')" />
    </div>

    <x-dashboard.analytics-chart :chart-data="$chartData" :departments="$departments"
        :total-dept-users="$totalDeptUsers" />

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <x-dashboard.recent-activity :logs="$recentLogs" class="lg:col-span-2" />

        <div class="space-y-6">
            <x-dashboard.action-breakdown :actions="$actionBreakdown" :max-count="$maxActionCount" />
            <x-dashboard.department-summary :departments="$departments" :total-dept-users="$totalDeptUsers" />
        </div>
    </div>
</section>
