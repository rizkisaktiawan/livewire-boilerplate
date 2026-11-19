<?php

namespace App\Livewire;

use App\Models\ActivityLog;
use Livewire\Component;
use Livewire\WithPagination;

class ActivityLogs extends Component
{
    use WithPagination;

    public string $search = '';

    public ?ActivityLog $selectedLog = null;

    public bool $showLogModal = false;

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function showDetails(int $id): void
    {
        $this->selectedLog = ActivityLog::with('user')->find($id);
        $this->showLogModal = true;
    }

    public function render()
    {
        $logs = ActivityLog::with('user')
            ->when($this->search, function ($query) {
                $query->where('action', 'like', '%' . $this->search . '%')
                    ->orWhere('description', 'like', '%' . $this->search . '%')
                    ->orWhere('ip_address', 'like', '%' . $this->search . '%');
            })
            ->latest()
            ->paginate(10);

        return view('livewire.activity-logs', [
            'logs' => $logs,
        ]);
    }
}
