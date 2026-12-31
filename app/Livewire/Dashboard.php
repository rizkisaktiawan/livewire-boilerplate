<?php

namespace App\Livewire;

use App\Actions\ActivityLog\RecordActivity;
use App\Actions\Exports\ExportData;
use App\Actions\Reports\BuildDashboardReport;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Gate;
use InvalidArgumentException;
use Livewire\Attributes\Title;
use Livewire\Component;
use RuntimeException;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\StreamedResponse;

#[Title('Dashboard')]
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

        app(RecordActivity::class)->handle(
            'EXPORT_DASHBOARD_REPORT',
            'Exported dashboard report as '.$format,
            properties: ['format' => $format, 'date_range' => $this->dateRange],
        );

        $days = $this->dateRange === 'all' ? 3650 : (int) $this->dateRange;
        $filename = 'analytics-report-'.now()->format('Y-m-d');
        $headings = ['Metric', 'Value'];
        $rows = $report->exportRows($days);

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
