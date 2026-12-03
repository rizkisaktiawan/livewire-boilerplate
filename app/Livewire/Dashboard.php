<?php

namespace App\Livewire;

use App\Actions\Exports\ExportData;
use App\Actions\Reports\BuildDashboardReport;
use App\Models\ActivityLog;
use App\Models\Department;
use App\Models\Role;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Gate;
use InvalidArgumentException;
use Livewire\Component;
use RuntimeException;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\StreamedResponse;

class Dashboard extends Component
{
    public string $dateRange = '30';

    public function render(BuildDashboardReport $report): View
    {
        $days = $this->dateRange === 'all' ? 3650 : (int) $this->dateRange;

        return view('dashboard', $report->handle($days));
    }

    public function exportReport(BuildDashboardReport $report, ExportData $exportData, string $format = 'csv'): StreamedResponse|BinaryFileResponse
    {
        abort_unless(Gate::allows('export-reports'), 403);

        $days = $this->dateRange === 'all' ? 3650 : (int) $this->dateRange;
        $startDate = now()->subDays($days);
        $filename = 'analytics-report-'.now()->format('Y-m-d');
        $headings = ['Metric', 'Value'];
        $rows = [
            ['Total Users', User::count()],
            ['New Users (Period)', User::where('created_at', '>=', $startDate)->count()],
            ['Total Roles', Role::count()],
            ['Total Departments', Department::count()],
            ['Activity Logs (Period)', ActivityLog::where('created_at', '>=', $startDate)->count()],
            [],
            ['Activity Action', 'Count'],
        ];

        foreach ($report->actionCounts($days) as $action) {
            $rows[] = [$action->action, $action->getAttribute('count')];
        }

        if ($format === 'csv') {
            return response()->streamDownload(function () use ($headings, $rows) {
                $file = fopen('php://output', 'w');

                if ($file === false) {
                    throw new RuntimeException('Unable to open the CSV output stream.');
                }

                fputcsv($file, ['Analytics Report Summary', now()->toDateTimeString()]);
                fputcsv($file, []);
                fputcsv($file, $headings);

                foreach ($rows as $row) {
                    fputcsv($file, $row);
                }

                fclose($file);
            }, $filename.'.csv');
        }

        return match ($format) {
            'xlsx' => $exportData->spreadsheet($filename.'.xlsx', __('Analytics Report'), $headings, $rows),
            'pdf' => $exportData->pdf($filename.'.pdf', __('Analytics Report'), $headings, $rows),
            default => throw new InvalidArgumentException('Unsupported export format.'),
        };
    }
}
