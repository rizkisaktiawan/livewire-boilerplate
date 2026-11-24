<?php

namespace App\Livewire\User;

use App\Models\Department;
use App\Models\Role;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Livewire\Component;
use Livewire\WithPagination;

class UserManagement extends Component
{
    use WithPagination;

    public string $activeTab = 'users'; // 'users', 'roles', 'departments'

    public string $search = '';

    public int $perPage = 10;

    // User Form State
    public bool $showUserModal = false;

    public ?string $editingUserId = null;

    public string $name = '';

    public string $email = '';

    public string $password = '';

    public ?string $department_id = null;

    public ?string $role_id = null;

    // Role Form State
    public bool $showRoleModal = false;

    public ?string $editingRoleId = null;

    public string $roleName = '';

    public string $roleSlug = '';

    public string $roleDescription = '';

    // Department Form State
    public bool $showDepartmentModal = false;

    public ?string $editingDepartmentId = null;

    public string $deptName = '';

    public string $deptDescription = '';

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function updatedPerPage(): void
    {
        $this->resetPage();
    }

    public function switchTab(string $tab): void
    {
        $this->activeTab = $tab;
        $this->search = '';
        $this->resetPage();
    }

    // --- User Actions ---
    public function openUserModal(?string $id = null): void
    {
        $this->resetValidation();
        $this->editingUserId = $id;

        if ($id) {
            $user = User::find($id);
            if ($user) {
                $this->name = $user->name;
                $this->email = $user->email;
                $this->password = '';
                $this->department_id = $user->department_id;
                $this->role_id = $user->role_id;
            }
        } else {
            $this->name = '';
            $this->email = '';
            $this->password = '';
            $this->department_id = null;
            $this->role_id = null;
        }

        $this->showUserModal = true;
    }

    public function saveUser(): void
    {
        $rules = [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email,'.$this->editingUserId],
            'department_id' => ['nullable', 'exists:departments,id'],
            'role_id' => ['nullable', 'exists:roles,id'],
        ];

        if (! $this->editingUserId) {
            $rules['password'] = ['required', 'string', 'min:8'];
        } else {
            if (! empty($this->password)) {
                $rules['password'] = ['string', 'min:8'];
            }
        }

        $validated = $this->validate($rules);

        if ($this->editingUserId) {
            $user = User::findOrFail($this->editingUserId);
            $data = [
                'name' => $validated['name'],
                'email' => $validated['email'],
                'department_id' => $validated['department_id'],
                'role_id' => $validated['role_id'],
            ];
            if (! empty($this->password)) {
                $data['password'] = Hash::make($this->password);
            }
            $user->update($data);
        } else {
            User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'password' => Hash::make($this->password),
                'department_id' => $validated['department_id'],
                'role_id' => $validated['role_id'],
                'email_verified_at' => now(),
            ]);
        }

        $this->showUserModal = false;
        session()->flash('success', __('User saved successfully.'));
    }

    public function deleteUser(string $id): void
    {
        $user = User::findOrFail($id);
        if ($user->id === auth()->id()) {
            session()->flash('error', __('You cannot delete your own account.'));

            return;
        }
        $user->delete();
        session()->flash('success', __('User deleted successfully.'));
    }

    // --- Role Actions ---
    public function openRoleModal(?string $id = null): void
    {
        $this->resetValidation();
        $this->editingRoleId = $id;

        if ($id) {
            $role = Role::find($id);
            if ($role) {
                $this->roleName = $role->name;
                $this->roleSlug = $role->slug;
                $this->roleDescription = $role->description ?? '';
            }
        } else {
            $this->roleName = '';
            $this->roleSlug = '';
            $this->roleDescription = '';
        }

        $this->showRoleModal = true;
    }

    public function saveRole(): void
    {
        $validated = $this->validate([
            'roleName' => ['required', 'string', 'max:255'],
            'roleSlug' => ['required', 'string', 'max:255', 'unique:roles,slug,'.$this->editingRoleId],
            'roleDescription' => ['nullable', 'string'],
        ]);

        if ($this->editingRoleId) {
            $role = Role::findOrFail($this->editingRoleId);
            $role->update([
                'name' => $validated['roleName'],
                'slug' => $validated['roleSlug'],
                'description' => $validated['roleDescription'],
            ]);
        } else {
            Role::create([
                'name' => $validated['roleName'],
                'slug' => $validated['roleSlug'],
                'description' => $validated['roleDescription'],
            ]);
        }

        $this->showRoleModal = false;
        session()->flash('success', __('Role saved successfully.'));
    }

    public function deleteRole(string $id): void
    {
        $role = Role::findOrFail($id);
        if ($role->users()->exists()) {
            session()->flash('error', __('Cannot delete role because it is assigned to users.'));

            return;
        }
        $role->delete();
        session()->flash('success', __('Role deleted successfully.'));
    }

    // --- Department Actions ---
    public function openDepartmentModal(?string $id = null): void
    {
        $this->resetValidation();
        $this->editingDepartmentId = $id;

        if ($id) {
            $dept = Department::find($id);
            if ($dept) {
                $this->deptName = $dept->name;
                $this->deptDescription = $dept->description ?? '';
            }
        } else {
            $this->deptName = '';
            $this->deptDescription = '';
        }

        $this->showDepartmentModal = true;
    }

    public function saveDepartment(): void
    {
        $validated = $this->validate([
            'deptName' => ['required', 'string', 'max:255', 'unique:departments,name,'.$this->editingDepartmentId],
            'deptDescription' => ['nullable', 'string'],
        ]);

        if ($this->editingDepartmentId) {
            $dept = Department::findOrFail($this->editingDepartmentId);
            $dept->update([
                'name' => $validated['deptName'],
                'description' => $validated['deptDescription'],
            ]);
        } else {
            Department::create([
                'name' => $validated['deptName'],
                'description' => $validated['deptDescription'],
            ]);
        }

        $this->showDepartmentModal = false;
        session()->flash('success', __('Department saved successfully.'));
    }

    public function deleteDepartment(string $id): void
    {
        $dept = Department::findOrFail($id);
        $dept->delete();
        session()->flash('success', __('Department deleted successfully.'));
    }

    public function render()
    {
        $items = match ($this->activeTab) {
            'roles' => Role::when($this->search, fn ($q) => $q->where('name', 'like', "%{$this->search}%")
                ->orWhere('slug', 'like', "%{$this->search}%"))
                ->latest()
                ->paginate($this->perPage),
            'departments' => Department::when($this->search, fn ($q) => $q->where('name', 'like', "%{$this->search}%"))
                ->latest()
                ->paginate($this->perPage),
            default => User::with(['department', 'role'])
                ->when($this->search, fn ($q) => $q->where('name', 'like', "%{$this->search}%")
                    ->orWhere('email', 'like', "%{$this->search}%"))
                ->latest()
                ->paginate($this->perPage),
        };

        return view('user.user-management', [
            'items' => $items,
            'departments' => Department::all(),
            'roles' => Role::all(),
        ]);
    }
}
