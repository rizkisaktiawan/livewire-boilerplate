<?php

namespace App\Livewire\Department;

use App\Livewire\Concerns\WithBulkActionsAndSoftDeletes;
use App\Models\ActivityLog;
use App\Models\Department;
use App\Models\User;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithBulkActionsAndSoftDeletes, WithPagination;

    public string $search = '';

    public int $perPage = 10;

    public bool $showModal = false;

    public ?int $editingId = null;

    public string $name = '';

    public string $description = '';

    public function getModelClass(): string
    {
        return Department::class;
    }

    protected function getEscapedSearch(): string
    {
        return addcslashes($this->search, '%_\\');
    }

    public function getQuery()
    {
        $escaped = $this->getEscapedSearch();

        return Department::when($this->search, fn ($q) => $q->where('name', 'like', "%{$escaped}%"));
    }

    public function updatedSearch(): void
    {
        $this->resetPage();
        $this->selected = [];
        $this->selectAll = false;
    }

    public function updatedPerPage(): void
    {
        $this->resetPage();
        $this->selected = [];
        $this->selectAll = false;
    }

    public function openModal(?int $id = null): void
    {
        abort_unless(auth()->user()->can($id ? 'edit-departments' : 'create-departments'), 403);
        $this->resetValidation();
        $this->editingId = $id;

        if ($id) {
            $dept = Department::withTrashed()->find($id);
            if ($dept) {
                $this->name = $dept->name;
                $this->description = $dept->description ?? '';
            }
        } else {
            $this->name = '';
            $this->description = '';
        }

        $this->showModal = true;
    }

    public function save(): void
    {
        abort_unless(auth()->user()->can($this->editingId ? 'edit-departments' : 'create-departments'), 403);
        $validated = $this->validate([
            'name' => ['required', 'string', 'max:255', 'unique:departments,name,'.$this->editingId],
            'description' => ['nullable', 'string'],
        ]);

        if ($this->editingId) {
            $dept = Department::withTrashed()->findOrFail($this->editingId);
            $dept->update([
                'name' => $validated['name'],
                'description' => $validated['description'],
            ]);
            ActivityLog::create([
                'causer_type' => User::class,
                'causer_id' => auth()->id(),
                'action' => 'UPDATE_DEPARTMENT',
                'description' => 'Updated department: '.$dept->name,
                'ip_address' => request()->ip(),
            ]);
        } else {
            $dept = Department::create([
                'name' => $validated['name'],
                'description' => $validated['description'],
            ]);
            ActivityLog::create([
                'causer_type' => User::class,
                'causer_id' => auth()->id(),
                'action' => 'CREATE_DEPARTMENT',
                'description' => 'Created department: '.$dept->name,
                'ip_address' => request()->ip(),
            ]);
        }

        $this->showModal = false;
        session()->flash('success', __('Department saved successfully.'));
    }

    public function delete(int $id): void
    {
        abort_unless(auth()->user()->can('delete-departments'), 403);
        $dept = Department::findOrFail($id);
        $dept->delete();
        ActivityLog::create([
            'causer_type' => User::class,
            'causer_id' => auth()->id(),
            'action' => 'DELETE_DEPARTMENT',
            'description' => 'Deleted department: '.$dept->name,
            'ip_address' => request()->ip(),
        ]);
        $this->selected = [];
        session()->flash('success', __('Department moved to trash.'));
    }

    public function bulkDelete(): void
    {
        abort_unless(auth()->user()->can('delete-departments'), 403);
        if (empty($this->selected)) {
            return;
        }

        $this->getModelClass()::withTrashed()->whereIn('id', $this->selected)->delete();
        $this->selected = [];
        $this->selectAll = false;
        session()->flash('success', __('Selected records deleted successfully.'));
    }

    public function render()
    {
        abort_unless(auth()->user()->can('view-departments'), 403);
        $escaped = $this->getEscapedSearch();
        $query = Department::when($this->search, fn ($q) => $q->where('name', 'like', "%{$escaped}%"));
        $query = $this->applySoftDeleteFilter($query);

        $departments = $query->latest()->paginate($this->perPage);

        return view('department.index', [
            'departments' => $departments,
        ]);
    }
}
