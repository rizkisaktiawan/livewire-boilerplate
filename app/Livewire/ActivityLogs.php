<?php

namespace App\Livewire;

use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Gate;
use Livewire\Component;
use Livewire\WithPagination;
use RuntimeException;
use Symfony\Component\HttpFoundation\StreamedResponse;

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

    public function exportLogs(): StreamedResponse
    {
        abort_unless(Gate::allows('view-activity-logs'), 403);

        return response()->streamDownload(function () {
            $handle = fopen('php://output', 'w');

            if ($handle === false) {
                throw new RuntimeException('Unable to open the CSV output stream.');
            }

            fputcsv($handle, ['ID', 'User', 'Action', 'Description', 'IP Address', 'Created At']);

            $this->filteredQuery()
                ->chunk(100, function ($logs) use ($handle) {
                    foreach ($logs as $log) {
                        fputcsv($handle, [
                            $log->id,
                            $log->user->name ?? 'System',
                            $log->action,
                            $log->description,
                            $log->ip_address,
                            $log->created_at,
                        ]);
                    }
                });

            fclose($handle);
        }, 'activity-logs-'.date('Y-m-d').'.csv');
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
        ]);
    }
}
