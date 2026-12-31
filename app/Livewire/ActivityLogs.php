<?php

namespace App\Livewire;

use App\Actions\ActivityLog\RecordActivity;
use App\Actions\Exports\ExportData;
use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Gate;
use InvalidArgumentException;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;
use RuntimeException;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\StreamedResponse;

#[Title('Activity Logs')]
class ActivityLogs extends Component
{
    use WithPagination;

    public string $search = '';

    public int $perPage = 10;

    public ?ActivityLog $selectedLog = null;

    public bool $showLogModal = false;

    public string $filterUser = '';

    public string $filterModel = '';

    public string $filterDateFrom = '';

    public string $filterDateTo = '';

    protected function getEscapedSearch(): string
    {
        return addcslashes($this->search, '%_\\');
    }

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function updatedFilterUser(): void
    {
        $this->resetPage();
    }

    public function updatedFilterModel(): void
    {
        $this->resetPage();
    }

    public function updatedFilterDateFrom(): void
    {
        $this->resetPage();
    }

    public function updatedFilterDateTo(): void
    {
        $this->resetPage();
    }

    public function clearFilters(): void
    {
        $this->reset('filterUser', 'filterModel', 'filterDateFrom', 'filterDateTo');
        $this->resetPage();
    }

    /**
     * Apply one of the quick date-range presets.
     */
    public function setDateRange(string $range): void
    {
        [$from, $to] = match ($range) {
            '24h' => [now()->subDay()->toDateString(), now()->toDateString()],
            '7d' => [now()->subDays(7)->toDateString(), now()->toDateString()],
            '30d' => [now()->subDays(30)->toDateString(), now()->toDateString()],
            'all' => ['', ''],
            default => throw new InvalidArgumentException('Unsupported date range.'),
        };

        $this->filterDateFrom = $from;
        $this->filterDateTo = $to;
        $this->resetPage();
    }

    protected function activeFilterCount(): int
    {
        return collect([$this->filterUser, $this->filterModel, $this->filterDateFrom, $this->filterDateTo])
            ->filter(fn (string $value): bool => $value !== '')
            ->count();
    }

    /**
     * Name of the preset matching the current dates, or '' for a custom range.
     */
    protected function dateRangePreset(): string
    {
        $today = now()->toDateString();

        return match (true) {
            $this->filterDateFrom === now()->subDay()->toDateString() && $this->filterDateTo === $today => '24h',
            $this->filterDateFrom === now()->subDays(7)->toDateString() && $this->filterDateTo === $today => '7d',
            $this->filterDateFrom === now()->subDays(30)->toDateString() && $this->filterDateTo === $today => '30d',
            $this->filterDateFrom === '' && $this->filterDateTo === '' => 'all',
            default => '',
        };
    }

    /**
     * @return Builder<ActivityLog>
     */
    protected function filteredQuery(): Builder
    {
        $escaped = $this->getEscapedSearch();

        return ActivityLog::with('user')
            ->when($this->search, function ($q) use ($escaped): void {
                $q->where(function ($sub) use ($escaped): void {
                    $sub->whereRaw('action LIKE ? ESCAPE ?', ['%'.$escaped.'%', '\\'])
                        ->orWhereRaw('description LIKE ? ESCAPE ?', ['%'.$escaped.'%', '\\'])
                        ->orWhereRaw('ip_address LIKE ? ESCAPE ?', ['%'.$escaped.'%', '\\']);
                    $sub->orWhere('event', 'like', '%'.$escaped.'%');
                });
            })
            ->when($this->filterUser !== '', fn ($q) => $q->where('causer_id', $this->filterUser))
            ->when($this->filterModel !== '', fn ($q) => $q->where('subject_type', $this->filterModel))
            ->when($this->filterDateFrom !== '', fn ($q) => $q->whereDate('created_at', '>=', $this->filterDateFrom))
            ->when($this->filterDateTo !== '', fn ($q) => $q->whereDate('created_at', '<=', $this->filterDateTo))
            ->latest();
    }

    public function clearSearch(): void
    {
        $this->search = '';
        $this->resetPage();
    }

    public function updatingPerPage(): void
    {
        $this->resetPage();
    }

    public function showDetails(string $id): void
    {
        abort_unless(Gate::allows('view-activity-logs'), 403);
        $this->selectedLog = ActivityLog::with('user')->find($id);
        $this->showLogModal = true;
    }

    public function exportLogs(ExportData $exportData, string $format = 'csv'): StreamedResponse|BinaryFileResponse
    {
        abort_unless(Gate::allows('view-activity-logs'), 403);

        app(RecordActivity::class)->handle(
            'EXPORT_ACTIVITY_LOGS',
            'Exported activity logs as '.$format,
            properties: [
                'format' => $format,
                'search' => $this->search,
                'filter_user' => $this->filterUser,
                'filter_model' => $this->filterModel,
            ],
        );

        $headings = ['ID', 'User', 'Action', 'Description', 'IP Address', 'Created At'];

        if ($format === 'csv') {
            return response()->streamDownload(function () use ($headings) {
                $handle = fopen('php://output', 'w');

                if ($handle === false) {
                    throw new RuntimeException('Unable to open the CSV output stream.');
                }

                fputcsv($handle, $headings);

                $this->filteredQuery()
                    ->chunk(100, function ($logs) use ($handle) {
                        foreach ($logs as $log) {
                            fputcsv($handle, $this->exportRow($log));
                        }
                    });

                fclose($handle);
            }, 'activity-logs-'.date('Y-m-d').'.csv');
        }

        $rows = [];
        $this->filteredQuery()
            ->chunk(100, function ($logs) use (&$rows) {
                foreach ($logs as $log) {
                    $rows[] = $this->exportRow($log);
                }
            });

        $filename = 'activity-logs-'.date('Y-m-d');

        return match ($format) {
            'xlsx' => $exportData->spreadsheet($filename.'.xlsx', __('Activity Logs'), $headings, $rows),
            'pdf' => $exportData->pdf($filename.'.pdf', __('Activity Logs'), $headings, $rows),
            default => throw new InvalidArgumentException('Unsupported export format.'),
        };
    }

    /**
     * @return array<int, mixed>
     */
    private function exportRow(ActivityLog $log): array
    {
        return [
            $log->id,
            $log->user->name ?? 'System',
            $log->action,
            $log->description,
            $log->ip_address,
            $log->created_at,
        ];
    }

    public function render(): View
    {
        abort_unless(Gate::allows('view-activity-logs'), 403);

        return view('activityLogs.index', [
            'logs' => $this->filteredQuery()->paginate($this->perPage),
            'users' => User::orderBy('name')->get(['id', 'name']),
            'subjectTypes' => ActivityLog::query()
                ->whereNotNull('subject_type')
                ->distinct()
                ->orderBy('subject_type')
                ->pluck('subject_type'),
            'activeFilterCount' => $this->activeFilterCount(),
            'dateRangePreset' => $this->dateRangePreset(),
        ]);
    }
}
