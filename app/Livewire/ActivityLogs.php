<?php

namespace App\Livewire;

use App\Models\ActivityLog;
use Illuminate\Contracts\View\View;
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

    protected function getEscapedSearch(): string
    {
        return addcslashes($this->search, '%_\\');
    }

    public function updatingSearch(): void
    {
        $this->resetPage();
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
        abort_unless(auth()->user()->can('view-activity-logs'), 403);
        $this->selectedLog = ActivityLog::with('user')->find($id);
        $this->showLogModal = true;
    }

    public function exportLogs(): StreamedResponse
    {
        abort_unless(auth()->user()->can('view-activity-logs'), 403);

        return response()->streamDownload(function () {
            $handle = fopen('php://output', 'w');

            if ($handle === false) {
                throw new RuntimeException('Unable to open the CSV output stream.');
            }

            fputcsv($handle, ['ID', 'User', 'Action', 'Description', 'IP Address', 'Created At']);

            $escaped = $this->getEscapedSearch();
            ActivityLog::with('user')
                ->when($this->search, function ($query) use ($escaped) {
                    $query->where(function ($q) use ($escaped) {
                        $q->whereRaw('action LIKE ? ESCAPE ?', ['%'.$escaped.'%', '\\'])
                            ->orWhereRaw('description LIKE ? ESCAPE ?', ['%'.$escaped.'%', '\\'])
                            ->orWhereRaw('ip_address LIKE ? ESCAPE ?', ['%'.$escaped.'%', '\\']);
                    });
                })
                ->latest()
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
        abort_unless(auth()->user()->can('view-activity-logs'), 403);
        $escaped = $this->getEscapedSearch();

        $query = ActivityLog::with('user')
            ->when($this->search, function ($q) use ($escaped) {
                $q->where(function ($sub) use ($escaped) {
                    $sub->whereRaw('action LIKE ? ESCAPE ?', ['%'.$escaped.'%', '\\'])
                        ->orWhereRaw('description LIKE ? ESCAPE ?', ['%'.$escaped.'%', '\\'])
                        ->orWhereRaw('ip_address LIKE ? ESCAPE ?', ['%'.$escaped.'%', '\\']);
                });
            })
            ->latest();

        return view('activityLogs.index', [
            'logs' => $query->paginate($this->perPage),
        ]);
    }
}
