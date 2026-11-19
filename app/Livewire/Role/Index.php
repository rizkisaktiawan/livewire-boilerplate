<?php

namespace App\Livewire\Role;

use App\Models\Role;
use Livewire\Component;
use Livewire\WithPagination;
use Spatie\Permission\Models\Permission;

class Index extends Component
{
    use WithPagination;

    public string $search = '';

    public int $perPage = 10;

    public bool $showModal = false;

    public ?int $editingId = null;

    public string $name = '';

    public string $description = '';

    public array $selectedPermissions = [];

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
            $role = Role::with('permissions')->find($id);
            if ($role) {
                $this->name = $role->name;
                $this->description = $role->description ?? '';
                $this->selectedPermissions = $role->permissions->pluck('name')->toArray();
            }
        } else {
            $this->name = $this->description = '';
            $this->selectedPermissions = [];
        }

        $this->showModal = true;
    }

    public function save(): void
    {
        $validated = $this->validate([
            'name' => ['required', 'string', 'max:255', 'unique:roles,name,' . $this->editingId],
            'description' => ['nullable', 'string'],
            'selectedPermissions' => ['array'],
        ]);

        if ($this->editingId) {
            $role = Role::findOrFail($this->editingId);
            $role->update([
                'name' => $validated['name'],
                'description' => $validated['description'],
            ]);
        } else {
            $role = Role::create([
                'name' => $validated['name'],
                'guard_name' => 'web',
                'description' => $validated['description'],
            ]);
        }

        $role->syncPermissions($this->selectedPermissions);

        $this->showModal = false;
        session()->flash('success', __('Role and permissions saved successfully.'));
    }

    public function delete(int $id): void
    {
        $role = Role::findOrFail($id);
        if ($role->name === 'Admin') {
            session()->flash('error', __('Cannot delete Admin role.'));
            return;
        }
        $role->delete();
        session()->flash('success', __('Role deleted successfully.'));
    }

    public function render()
    {
        $roles = Role::with('permissions')
            ->when($this->search, fn ($q) => $q->where('name', 'like', "%{$this->search}%"))
            ->latest()
            ->paginate($this->perPage);

        // Group permissions dynamically by module name (derived from permission name: action-module)
        $groupedPermissions = Permission::all()->groupBy(function ($permission) {
            $parts = explode('-', $permission->name);
            array_shift($parts); // remove action (view, create, edit, delete, manage)
            return implode('-', $parts) ?: 'general';
        });

        return view('role.index', [
            'roles' => $roles,
            'groupedPermissions' => $groupedPermissions,
        ]);
    }
}
