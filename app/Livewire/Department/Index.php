<?php

namespace App\Livewire\Department;

use App\Models\Department;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    public string $search = '';

    public int $perPage = 10;

    public bool $showModal = false;

    public ?int $editingId = null;

    public string $name = '';

    public string $description = '';

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function updatedPerPage(): void
    {
        $this->resetPage();
    }

    public function openModal(?int $id = null): void
    {
        $this->resetValidation();
        $this->editingId = $id;

        if ($id) {
            $dept = Department::find($id);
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
        $validated = $this->validate([
            'name' => ['required', 'string', 'max:255', 'unique:departments,name,' . $this->editingId],
            'description' => ['nullable', 'string'],
        ]);

        if ($this->editingId) {
            $dept = Department::findOrFail($this->editingId);
            $dept->update([
                'name' => $validated['name'],
                'description' => $validated['description'],
            ]);
        } else {
            Department::create([
                'name' => $validated['name'],
                'description' => $validated['description'],
            ]);
        }

        $this->showModal = false;
        session()->flash('success', __('Department saved successfully.'));
    }

    public function delete(int $id): void
    {
        $dept = Department::findOrFail($id);
        $dept->delete();
        session()->flash('success', __('Department deleted successfully.'));
    }

    public function render()
    {
        $departments = Department::when($this->search, fn ($q) => $q->where('name', 'like', "%{$this->search}%"))
            ->latest()
            ->paginate($this->perPage);

        return view('department.index', [
            'departments' => $departments,
        ]);
    }
}
