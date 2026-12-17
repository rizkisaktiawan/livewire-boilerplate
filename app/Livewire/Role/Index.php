<?php

namespace App\Livewire\Role;

use App\Livewire\Concerns\WithBulkActionsAndSoftDeletes;
use App\Models\ActivityLog;
use App\Models\Role;
use App\Models\User;
use Flux\Flux;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Gate;
use Livewire\Component;
use Livewire\WithPagination;
use Spatie\Permission\Models\Permission;

use Livewire\Attributes\Title;

#[Title('Roles')]
class Index extends Component
{
    /** @use WithBulkActionsAndSoftDeletes<Role> */
    use WithBulkActionsAndSoftDeletes, WithPagination {
        WithBulkActionsAndSoftDeletes::bulkDelete as protected traitBulkDelete;
    }

    public string $search = '';

    public int $perPage = 10;

    public bool $showModal = false;

    public ?string $editingId = null;

    public ?string $deletingId = null;

    public bool $showDeleteModal = false;

    public bool $showBulkDeleteModal = false;

    public bool $showBulkRestoreModal = false;

    public bool $showBulkForceDeleteModal = false;

    public ?string $restoringId = null;

    public bool $showRestoreModal = false;

    public ?string $forceDeletingId = null;

    public bool $showForceDeleteModal = false;

    public function confirmRestore(string $id): void
    {
        abort_unless(Gate::allows('delete-roles'), 403);
        $this->restoringId = $id;
        $this->showRestoreModal = true;
    }

    public function restoreConfirmed(): void
    {
        abort_unless(Gate::allows('delete-roles'), 403);
        if ($this->restoringId) {
            $role = Role::withTrashed()->findOrFail($this->restoringId);
            $role->restore();
            Flux::toast(variant: 'success', text: __('Role restored successfully.'));
        }
        $this->showRestoreModal = false;
        $this->restoringId = null;
        $this->selected = [];
    }

    public function confirmForceDelete(string $id): void
    {
        abort_unless(Gate::allows('delete-roles'), 403);

        $role = Role::withTrashed()->find($id);

        if (! $role) {
            Flux::toast(variant: 'danger', text: __('Role not found.'));

            return;
        }

        if ($role->name === 'Admin') {
            Flux::toast(variant: 'danger', text: __('The Admin role cannot be deleted.'));

            return;
        }

        $this->forceDeletingId = $id;
        $this->showForceDeleteModal = true;
    }

    public function forceDeleteConfirmed(): void
    {
        abort_unless(Gate::allows('delete-roles'), 403);
        if ($this->forceDeletingId) {
            $role = Role::withTrashed()->findOrFail($this->forceDeletingId);

            if ($role->name === 'Admin') {
                Flux::toast(variant: 'danger', text: __('The Admin role cannot be deleted.'));
            } else {
                $role->forceDelete();
                Flux::toast(variant: 'success', text: __('Role permanently deleted.'));
            }
        }
        $this->showForceDeleteModal = false;
        $this->forceDeletingId = null;
        $this->selected = [];
    }

    public string $name = '';

    public string $description = '';

    /** @var array<int, string> */
    public array $selectedPermissions = [];

    public function getModelClass(): string
    {
        return Role::class;
    }

    protected function getEscapedSearch(): string
    {
        return addcslashes($this->search, '%_\\');
    }

    /**
     * @return Builder<Role>
     */
    public function getQuery(): Builder
    {
        $escaped = $this->getEscapedSearch();

        return Role::when($this->search, fn ($q) => $q->where('name', 'like', "%{$escaped}%"));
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

    public function openModal(?string $id = null): void
    {
        $this->authorize($id ? 'update' : 'create', $id ? Role::withTrashed()->findOrFail($id) : Role::class);
        $this->resetValidation();
        $this->editingId = $id;

        if ($id) {
            $role = Role::with('permissions')->withTrashed()->find($id);
            if ($role && $role->isProtectedForUser(auth()->user())) {
                Flux::toast(variant: 'danger', text: __('The Admin role cannot be modified.'));
                $this->showModal = false;

                return;
            }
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
        $this->authorize(
            $this->editingId ? 'update' : 'create',
            $this->editingId ? Role::withTrashed()->findOrFail($this->editingId) : Role::class,
        );
        $validated = $this->validate([
            'name' => ['required', 'string', 'max:255', 'unique:roles,name,'.$this->editingId],
            'description' => ['nullable', 'string'],
            'selectedPermissions' => ['array'],
        ]);

        if ($this->editingId) {
            $role = Role::withTrashed()->findOrFail($this->editingId);

            // Prevent editing protected roles (Admin or user cannot manage)
            if ($role->isProtectedForUser(auth()->user())) {
                Flux::toast(variant: 'danger', text: __('The Admin role cannot be modified.'));
                $this->showModal = false;

                return;
            }

            // Require at least one permission for edited roles
            if (empty($this->selectedPermissions)) {
                $this->addError('selectedPermissions', __('A role must have at least one permission assigned.'));

                return;
            }

            $role->update([
                'name' => $validated['name'],
                'description' => $validated['description'],
            ]);
            $role->syncPermissions($this->selectedPermissions);
            ActivityLog::create([
                'causer_type' => User::class,
                'causer_id' => auth()->id(),
                'action' => 'UPDATE_ROLE',
                'description' => 'Updated role: '.$role->name,
                'ip_address' => request()->ip(),
            ]);
        } else {
            // Require at least one permission for new roles
            if (empty($this->selectedPermissions)) {
                $this->addError('selectedPermissions', __('A role must have at least one permission assigned.'));

                return;
            }

            $role = Role::create([
                'name' => $validated['name'],
                'guard_name' => 'web',
                'description' => $validated['description'],
            ]);
            $role->syncPermissions($this->selectedPermissions);
            ActivityLog::create([
                'causer_type' => User::class,
                'causer_id' => auth()->id(),
                'action' => 'CREATE_ROLE',
                'description' => 'Created role: '.$role->name,
                'ip_address' => request()->ip(),
            ]);
        }

        $this->showModal = false;
        Flux::toast(variant: 'success', text: __('Role and permissions saved successfully.'));
    }

    /**
     * @param  array<int, string>  $permissionNames
     */
    public function toggleModulePermissions(array $permissionNames): void
    {
        $current = collect($this->selectedPermissions);
        $intersect = $current->intersect($permissionNames);

        if ($intersect->count() === count($permissionNames)) {
            $this->selectedPermissions = $current->diff($permissionNames)->toArray();
        } else {
            $this->selectedPermissions = array_unique(array_merge($this->selectedPermissions, $permissionNames));
        }
    }

    public function selectAllPermissions(): void
    {
        $this->selectedPermissions = Permission::pluck('name')->toArray();
    }

    public function deselectAllPermissions(): void
    {
        $this->selectedPermissions = [];
    }

    public function confirmDelete(string $id): void
    {
        abort_unless(Gate::allows('delete-roles'), 403);

        $role = Role::findOrFail($id);

        // Check the guards before opening the dialog so the user sees why the
        // action is blocked instead of confirming a delete that cannot happen.
        if (! $role->isDeletableByUser(auth()->user())) {
            Flux::toast(variant: 'danger', text: __('The Admin role cannot be deleted.'));

            return;
        }

        if ($role->users()->exists()) {
            Flux::toast(variant: 'danger', text: __('Cannot delete role because it is assigned to users.'));

            return;
        }

        $this->deletingId = $id;
        $this->showDeleteModal = true;
    }

    public function deleteConfirmed(): void
    {
        abort_unless(Gate::allows('delete-roles'), 403);
        if ($this->deletingId) {
            $role = Role::findOrFail($this->deletingId);
            if (! $role->isDeletableByUser(auth()->user())) {
                Flux::toast(variant: 'danger', text: __('The Admin role cannot be deleted.'));
            } elseif ($role->users()->exists()) {
                Flux::toast(variant: 'danger', text: __('Cannot delete role because it is assigned to users.'));
            } else {
                $role->delete();
                ActivityLog::create([
                    'causer_type' => User::class,
                    'causer_id' => auth()->id(),
                    'action' => 'DELETE_ROLE',
                    'description' => 'Deleted role: '.$role->name,
                    'ip_address' => request()->ip(),
                ]);
                Flux::toast(variant: 'success', text: __('Role moved to the Trash Bin.'));
            }
        }
        $this->deletingId = null;
        $this->showDeleteModal = false;
        $this->selected = [];
    }

    public function bulkDelete(): void
    {
        abort_unless(Gate::allows('delete-roles'), 403);
        if (empty($this->selected)) {
            return;
        }

        // Skip the protected Admin role but still delete the rest of the selection.
        $adminRole = Role::where('name', 'Admin')->first();
        if ($adminRole && in_array((string) $adminRole->id, $this->selected, true)) {
            $this->selected = array_values(array_diff($this->selected, [(string) $adminRole->id]));
            Flux::toast(variant: 'danger', text: __('The Admin role was skipped; it cannot be deleted.'));
        }

        if (empty($this->selected)) {
            return;
        }

        // Prevent deleting roles assigned to users
        $assignedRoles = Role::whereIn('id', $this->selected)->has('users')->pluck('name')->toArray();
        if (! empty($assignedRoles)) {
            Flux::toast(variant: 'danger', text: __('Cannot delete role(s) assigned to users: :roles', ['roles' => implode(', ', $assignedRoles)]));

            return;
        }

        $this->traitBulkDelete();
    }

    public function render(): View
    {
        abort_unless(Gate::allows('view-roles'), 403);
        $escaped = $this->getEscapedSearch();
        $query = Role::with('permissions')
            ->when($this->search, fn ($q) => $q->where('name', 'like', "%{$escaped}%"));

        $query = $this->applySoftDeleteFilter($query);
        $roles = $query->latest()->paginate($this->perPage);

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
