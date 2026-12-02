<?php

namespace App\Livewire;

use App\Models\ActivityLog;
use App\Models\Department;
use App\Models\Role;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\DB;
use Livewire\Component;
use Symfony\Component\HttpFoundation\StreamedResponse;

class Dashboard extends Component
{
    public string $dateRange = '30';

    public function render(): View
    {
        $days = $this->dateRange === 'all' ? 3650 : (int) $this->dateRange;
        $startDate = now()->subDays($days);

        $totalUsers = User::count();
        $newUsersCount = User::where('created_at', '>=', $startDate)->count();
        $totalRoles = Role::count();
        $totalDepartments = Department::count();
        $totalActivityLogs = ActivityLog::where('created_at', '>=', $startDate)->count();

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

        // Time series chart data (user registrations per day/period)
        $chartQuery = User::select(DB::raw('DATE(created_at) as date'), DB::raw('count(*) as count'))
            ->where('created_at', '>=', $startDate)
            ->groupBy('date')
            ->orderBy('date');

        $chartData = $chartQuery->get();

        $maxActionCount = $actionBreakdown->max('count') ?: 1;
        $totalDeptUsers = $departments->sum('users_count') ?: 1;

        return view('dashboard', [
            'totalUsers' => $totalUsers,
            'newUsersCount' => $newUsersCount,
            'totalRoles' => $totalRoles,
            'totalDepartments' => $totalDepartments,
            'totalActivityLogs' => $totalActivityLogs,
            'recentLogs' => $recentLogs,
            'departments' => $departments,
            'actionBreakdown' => $actionBreakdown,
            'chartData' => $chartData,
            'maxActionCount' => $maxActionCount,
            'totalDeptUsers' => $totalDeptUsers,
        ]);
    }

    public function exportReport(): StreamedResponse
    {
        $days = $this->dateRange === 'all' ? 3650 : (int) $this->dateRange;
        $startDate = now()->subDays($days);

        $filename = 'analytics-report-'.now()->format('Y-m-d').'.csv';

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"$filename\"",
        ];

        $callback = function () use ($startDate) {
            $file = fopen('php://output', 'w');
            fputcsv($file, ['Analytics Report Summary', now()->toDateTimeString()]);
            fputcsv($file, []);
            fputcsv($file, ['Metric', 'Value']);
            fputcsv($file, ['Total Users', User::count()]);
            fputcsv($file, ['New Users (Period)', User::where('created_at', '>=', $startDate)->count()]);
            fputcsv($file, ['Total Roles', Role::count()]);
            fputcsv($file, ['Total Departments', Department::count()]);
            fputcsv($file, ['Activity Logs (Period)', ActivityLog::where('created_at', '>=', $startDate)->count()]);
            fputcsv($file, []);
            fputcsv($file, ['Activity Action', 'Count']);

            $actions = ActivityLog::select('action', DB::raw('count(*) as count'))
                ->where('created_at', '>=', $startDate)
                ->groupBy('action')
                ->get();

            foreach ($actions as $action) {
                fputcsv($file, [$action->action, $action->count]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
