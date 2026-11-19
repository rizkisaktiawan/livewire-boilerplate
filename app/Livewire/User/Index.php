<?php

namespace App\Livewire\User;

use App\Models\Department;
use App\Models\Role;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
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

    public string $email = '';

    public string $password = '';

    public ?int $department_id = null;

    public ?int $role_id = null;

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
            $user = User::with('roles')->find($id);
            if ($user) {
                $this->name = $user->name;
                $this->email = $user->email;
                $this->password = '';
                $this->department_id = $user->department_id;
                $this->role_id = $user->roles->first()?->id;
            }
        } else {
            $this->name = '';
            $this->email = '';
            $this->password = '';
            $this->department_id = null;
            $this->role_id = null;
        }

        $this->showModal = true;
    }

    public function save(): void
    {
        $rules = [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email,' . $this->editingId],
            'department_id' => ['nullable', 'exists:departments,id'],
            'role_id' => ['nullable', 'exists:roles,id'],
        ];

        if (! $this->editingId) {
            $rules['password'] = ['required', 'string', 'min:8'];
        } else {
            if (! empty($this->password)) {
                $rules['password'] = ['string', 'min:8'];
            }
        }

        $validated = $this->validate($rules);

        if ($this->editingId) {
            $user = User::findOrFail($this->editingId);
            $data = [
                'name' => $validated['name'],
                'email' => $validated['email'],
                'department_id' => $validated['department_id'],
            ];
            if (! empty($this->password)) {
                $data['password'] = Hash::make($this->password);
            }
            $user->update($data);
        } else {
            $user = User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'password' => Hash::make($this->password),
                'department_id' => $validated['department_id'],
                'email_verified_at' => now(),
            ]);
        }

        if ($validated['role_id']) {
            $role = Role::find($validated['role_id']);
            if ($role) {
                $user->syncRoles([$role]);
            }
        } else {
            $user->syncRoles([]);
        }

        $this->showModal = false;
        session()->flash('success', __('User saved successfully.'));
    }

    public function delete(int $id): void
    {
        $user = User::findOrFail($id);
        if ($user->id === auth()->id()) {
            session()->flash('error', __('You cannot delete your own account.'));
            return;
        }
        $user->delete();
        session()->flash('success', __('User deleted successfully.'));
    }

    public function render()
    {
        $users = User::with(['department', 'roles'])
            ->when($this->search, fn ($q) => $q->where('name', 'like', "%{$this->search}%")
                ->orWhere('email', 'like', "%{$this->search}%"))
            ->latest()
            ->paginate($this->perPage);

        return view('user.index', [
            'users' => $users,
            'departments' => Department::all(),
            'roles' => Role::all(),
        ]);
    }
}
