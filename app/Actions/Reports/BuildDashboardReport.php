<?php

namespace App\Actions\Reports;

use App\Models\ActivityLog;
use App\Models\Department;
use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;

class BuildDashboardReport
{
    /**
     * Collect the dashboard metrics for a date range in days (3650 = all time).
     *
     * @return array{
     *     totalUsers: int,
     *     newUsersCount: int,
     *     totalRoles: int,
     *     totalDepartments: int,
     *     totalActivityLogs: int,
     *     recentLogs: Collection<int, ActivityLog>,
     *     departments: Collection<int, Department>,
     *     actionBreakdown: Collection<int, ActivityLog>,
     *     chartData: Collection<int, User>,
     *     maxActionCount: int,
     *     totalDeptUsers: int
     * }
     */
    public function handle(int $days): array
    {
        $startDate = now()->subDays($days);

        $recentLogs = ActivityLog::with('user')
            ->where('created_at', '>=', $startDate)
            ->latest()
            ->take(5)
            ->get();

        $departments = Department::withCount('users')->get();

        $actionBreakdown = ActivityLog::select('action', DB::raw('count(*) as count'))
            ->where('created_at', '>=', $startDate)
            ->groupBy('action')
            ->orderByDesc('count')
            ->get();

        $chartData = User::select(DB::raw('DATE(created_at) as date'), DB::raw('count(*) as count'))
            ->where('created_at', '>=', $startDate)
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        return [
            'totalUsers' => User::count(),
            'newUsersCount' => User::where('created_at', '>=', $startDate)->count(),
            'totalRoles' => Role::count(),
            'totalDepartments' => Department::count(),
            'totalActivityLogs' => ActivityLog::where('created_at', '>=', $startDate)->count(),
            'recentLogs' => $recentLogs,
            'departments' => $departments,
            'actionBreakdown' => $actionBreakdown,
            'chartData' => $chartData,
            'maxActionCount' => $actionBreakdown->max('count') ?: 1,
            'totalDeptUsers' => $departments->sum('users_count') ?: 1,
        ];
    }

    /**
     * Build the summary and action rows for the exported analytics report.
     *
     * @return array<int, array<int, mixed>>
     */
    public function exportRows(int $days): array
    {
        $startDate = now()->subDays($days);

        $rows = [
            ['Total Users', User::count()],
            ['New Users (Period)', User::where('created_at', '>=', $startDate)->count()],
            ['Total Roles', Role::count()],
            ['Total Departments', Department::count()],
            ['Activity Logs (Period)', ActivityLog::where('created_at', '>=', $startDate)->count()],
            [],
            ['Activity Action', 'Count'],
        ];

        foreach ($this->actionCounts($days) as $action) {
            $rows[] = [$action->action, $action->getAttribute('count')];
        }

        return $rows;
    }

    /**
     * Return the per-action counts for the export, scoped to a date range.
     *
     * @return Collection<int, ActivityLog>
     */
    public function actionCounts(int $days): Collection
    {
        return ActivityLog::select('action', DB::raw('count(*) as count'))
            ->where('created_at', '>=', now()->subDays($days))
            ->groupBy('action')
            ->orderByDesc('count')
            ->get();
    }
}
