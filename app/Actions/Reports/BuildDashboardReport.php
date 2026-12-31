<?php

namespace App\Actions\Reports;

use App\Models\ActivityLog;
use App\Models\Department;
use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection as SupportCollection;
use Illuminate\Support\Facades\DB;

class BuildDashboardReport
{
    /**
     * Collect the dashboard metrics for a date range in days (3650 = all time).
     *
     * @return array{
     *     totalUsers: int,
     *     newUsersCount: int,
     *     activeUsersCount: int,
     *     totalRoles: int,
     *     totalPermissions: int,
     *     totalDepartments: int,
     *     totalActivityLogs: int,
     *     recentLogs: Collection<int, ActivityLog>,
     *     departments: Collection<int, Department>,
     *     actionBreakdown: Collection<int, ActivityLog>,
     *     chartData: SupportCollection<int, array{date: string, count: int}>,
     *     activityChart: SupportCollection<int, array{date: string, count: int}>,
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

        $actionBreakdown = $this->actionCounts($days);

        $chartData = $this->buildTimeSeries(User::class, $days);

        $activityChart = $this->buildTimeSeries(ActivityLog::class, $days);

        return [
            'totalUsers' => User::count(),
            'newUsersCount' => User::where('created_at', '>=', $startDate)->count(),
            'activeUsersCount' => User::where('is_active', true)->count(),
            'totalRoles' => Role::count(),
            'totalPermissions' => Permission::count(),
            'totalDepartments' => Department::count(),
            'totalActivityLogs' => ActivityLog::where('created_at', '>=', $startDate)->count(),
            'recentLogs' => $recentLogs,
            'departments' => $departments,
            'actionBreakdown' => $actionBreakdown,
            'chartData' => $chartData,
            'activityChart' => $activityChart,
            'maxActionCount' => $actionBreakdown->max('count') ?: 1,
            'totalDeptUsers' => $departments->sum('users_count') ?: 1,
        ];
    }

    /**
     * Build a zero-filled time series: daily buckets for short ranges and
     * monthly buckets for long ranges such as "all time".
     *
     * @param  class-string<Model>  $model
     * @return SupportCollection<int, array{date: string, count: int}>
     */
    private function buildTimeSeries(string $model, int $days): SupportCollection
    {
        $rangeStart = now()->subDays(max($days - 1, 0))->startOfDay();
        $rangeEnd = now()->endOfDay();

        /** @var SupportCollection<string, int> $dailyCounts */
        $dailyCounts = $model::query()
            ->whereBetween('created_at', [$rangeStart, $rangeEnd])
            ->select(DB::raw('DATE(created_at) as date'), DB::raw('count(*) as count'))
            ->groupBy('date')
            ->pluck('count', 'date')
            ->map(fn (mixed $count): int => (int) $count);

        if ($dailyCounts->isEmpty()) {
            return new SupportCollection;
        }

        /** @var SupportCollection<int, array{date: string, count: int}> $series */
        $series = new SupportCollection;

        if ($days > 90) {
            $monthlyCounts = [];

            foreach ($dailyCounts as $date => $count) {
                $month = Carbon::parse((string) $date)->format('Y-m');
                $monthlyCounts[$month] = ($monthlyCounts[$month] ?? 0) + $count;
            }

            $cursor = Carbon::parse((string) $dailyCounts->keys()->min())->startOfMonth();
            $lastMonth = Carbon::parse((string) $dailyCounts->keys()->max())->startOfMonth();

            while ($cursor->lte($lastMonth)) {
                $key = $cursor->format('Y-m');

                $series->push([
                    'date' => $cursor->format('Y-m-01'),
                    'count' => $monthlyCounts[$key] ?? 0,
                ]);

                $cursor = $cursor->addMonth();
            }

            return $series;
        }

        $cursor = $rangeStart->copy();
        $lastDay = $rangeEnd->copy()->startOfDay();

        while ($cursor->lte($lastDay)) {
            $key = $cursor->format('Y-m-d');

            $series->push([
                'date' => $key,
                'count' => $dailyCounts[$key] ?? 0,
            ]);

            $cursor = $cursor->addDay();
        }

        return $series;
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
        $rows = ActivityLog::query()
            ->select(['action', 'event', 'subject_type'])
            ->selectRaw('count(*) as aggregate')
            ->where('created_at', '>=', now()->subDays($days))
            ->groupBy('action', 'event', 'subject_type')
            ->get();

        /** @var array<string, int> $counts */
        $counts = [];

        foreach ($rows as $row) {
            $attributes = $row->getAttributes();

            $label = ActivityLog::resolveAction(
                is_string($attributes['action'] ?? null) ? $attributes['action'] : null,
                is_string($attributes['event'] ?? null) ? $attributes['event'] : null,
                is_string($attributes['subject_type'] ?? null) ? $attributes['subject_type'] : null,
            );

            $aggregate = $row->getAttribute('aggregate');
            $count = is_numeric($aggregate) ? (int) $aggregate : 0;
            $counts[$label] = ($counts[$label] ?? 0) + $count;
        }

        arsort($counts);

        $collection = new Collection;

        foreach ($counts as $label => $count) {
            $activity = new ActivityLog;
            $activity->setRawAttributes(['action' => $label, 'count' => $count]);

            $collection->push($activity);
        }

        return $collection;
    }
}
