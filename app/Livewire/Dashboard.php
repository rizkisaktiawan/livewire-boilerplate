<?php

namespace App\Livewire;

use App\Actions\Reports\BuildDashboardReport;
use App\Models\ActivityLog;
use App\Models\Department;
use App\Models\Role;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Gate;
use Livewire\Component;
use RuntimeException;
use Symfony\Component\HttpFoundation\StreamedResponse;

class Dashboard extends Component
{
    public string $dateRange = '30';

    public function render(BuildDashboardReport $report): View
    {
        $days = $this->dateRange === 'all' ? 3650 : (int) $this->dateRange;

        return view('dashboard', $report->handle($days));
    }

    public function exportReport(BuildDashboardReport $report): StreamedResponse
    {
        abort_unless(Gate::allows('export-reports'), 403);

        $days = $this->dateRange === 'all' ? 3650 : (int) $this->dateRange;
        $startDate = now()->subDays($days);

        $filename = 'analytics-report-'.now()->format('Y-m-d').'.csv';

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"$filename\"",
        ];

        $callback = function () use ($report, $days, $startDate) {
            $file = fopen('php://output', 'w');

            if ($file === false) {
                throw new RuntimeException('Unable to open the CSV output stream.');
            }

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

            foreach ($report->actionCounts($days) as $action) {
                fputcsv($file, [$action->action, $action->getAttribute('count')]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
