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

    public ?int $parent_id = null;

    public string $viewMode = 'table';

    public bool $isTree = false;

    public function setTrashedFilter(string $filter): void
    {
        $this->trashedFilter = $filter;
        $this->resetPage();
        $this->selected = [];
        $this->selectAll = false;
    }

    public function updatedIsTree($value): void
    {
        $this->viewMode = $value ? 'tree' : 'table';
    }

    public ?int $deletingId = null;

    public bool $showDeleteModal = false;

    public ?int $restoringId = null;

    public bool $showRestoreModal = false;

    public ?int $forceDeletingId = null;

    public bool $showForceDeleteModal = false;

    public function confirmRestore(int $id): void
    {
        abort_unless(auth()->user()->can('delete-departments'), 403);
        $this->restoringId = $id;
        $this->showRestoreModal = true;
    }

    public function restoreConfirmed(): void
    {
        abort_unless(auth()->user()->can('delete-departments'), 403);
        if ($this->restoringId) {
            $dept = Department::withTrashed()->findOrFail($this->restoringId);
            $dept->restore();
            session()->flash('success', __('Department restored successfully.'));
        }
        $this->showRestoreModal = false;
        $this->restoringId = null;
        $this->selected = [];
    }

    public function confirmForceDelete(int $id): void
    {
        abort_unless(auth()->user()->can('delete-departments'), 403);
        $this->forceDeletingId = $id;
        $this->showForceDeleteModal = true;
    }

    public function forceDeleteConfirmed(): void
    {
        abort_unless(auth()->user()->can('delete-departments'), 403);
        if ($this->forceDeletingId) {
            $dept = Department::withTrashed()->findOrFail($this->forceDeletingId);
            $dept->forceDelete();
            session()->flash('success', __('Department permanently deleted.'));
        }
        $this->showForceDeleteModal = false;
        $this->forceDeletingId = null;
        $this->selected = [];
    }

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

        return Department::with('parent', 'children')
            ->when($this->search, fn ($q) => $q->where('name', 'like', "%{$escaped}%"));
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
                $this->parent_id = $dept->parent_id;
            }
        } else {
            $this->name = '';
            $this->description = '';
            $this->parent_id = null;
        }

        $this->showModal = true;
    }

    public function save(): void
    {
        abort_unless(auth()->user()->can($this->editingId ? 'edit-departments' : 'create-departments'), 403);
        $validated = $this->validate([
            'name' => ['required', 'string', 'max:255', 'unique:departments,name,'.$this->editingId],
            'description' => ['nullable', 'string'],
            'parent_id' => [
                'nullable',
                'exists:departments,id',
                function ($attribute, $value, $fail) {
                    if ($this->editingId && $value == $this->editingId) {
                        $fail(__('A department cannot be its own parent.'));
                    }
                },
            ],
        ]);

        if ($this->editingId) {
            $dept = Department::withTrashed()->findOrFail($this->editingId);
            $dept->update([
                'name' => $validated['name'],
                'description' => $validated['description'],
                'parent_id' => $validated['parent_id'],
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
                'parent_id' => $validated['parent_id'],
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

    public function confirmDelete(int $id): void
    {
        abort_unless(auth()->user()->can('delete-departments'), 403);
        $this->deletingId = $id;
        $this->showDeleteModal = true;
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

    public function deleteConfirmed(): void
    {
        abort_unless(auth()->user()->can('delete-departments'), 403);
        if ($this->deletingId) {
            $dept = Department::findOrFail($this->deletingId);
            $dept->delete();
            ActivityLog::create([
                'causer_type' => User::class,
                'causer_id' => auth()->id(),
                'action' => 'DELETE_DEPARTMENT',
                'description' => 'Deleted department: '.$dept->name,
                'ip_address' => request()->ip(),
            ]);
            session()->flash('success', __('Department moved to trash.'));
        }
        $this->showDeleteModal = false;
        $this->deletingId = null;
        $this->selected = [];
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
        $query = Department::with('parent', 'children')
            ->when($this->search, fn ($q) => $q->where('name', 'like', "%{$escaped}%"));
        $query = $this->applySoftDeleteFilter($query);

        $departments = $query->latest()->paginate($this->perPage);
        $parentDepartments = Department::when($this->editingId, fn ($q) => $q->where('id', '!=', $this->editingId))->get();
        $rootDepartments = Department::with('children.children.children.children')
            ->whereNull('parent_id')
            ->when($this->search, fn ($q) => $q->where('name', 'like', "%{$escaped}%"))
            ->get();

        return view('department.index', [
            'departments' => $departments,
            'parentDepartments' => $parentDepartments,
            'rootDepartments' => $rootDepartments,
        ]);
    }
}
