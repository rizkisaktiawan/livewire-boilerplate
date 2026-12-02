<?php

namespace App\Livewire\User;

use App\Livewire\Concerns\WithBulkActionsAndSoftDeletes;
use App\Models\ActivityLog;
use App\Models\Department;
use App\Models\Role;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Livewire\Component;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;
use Livewire\WithFileUploads;
use Livewire\WithPagination;
use RuntimeException;
use Symfony\Component\HttpFoundation\StreamedResponse;

class Index extends Component
{
    /** @use WithBulkActionsAndSoftDeletes<User> */
    use WithBulkActionsAndSoftDeletes, WithFileUploads, WithPagination {
        WithBulkActionsAndSoftDeletes::bulkDelete as protected traitBulkDelete;
    }

    public string $search = '';

    public int $perPage = 10;

    public bool $showModal = false;

    public bool $showImportModal = false;

    public ?TemporaryUploadedFile $csvFile = null;

    public ?string $editingId = null;

    public string $name = '';

    public string $email = '';

    public string $password = '';

    public ?string $department_id = null;

    public ?string $role_id = null;

    public ?string $deletingId = null;

    public bool $showDeleteModal = false;

    public ?string $restoringId = null;

    public bool $showRestoreModal = false;

    public ?string $forceDeletingId = null;

    public bool $showForceDeleteModal = false;

    public function confirmDelete(string $id): void
    {
        abort_unless(auth()->user()->can('delete-users'), 403);
        $this->deletingId = $id;
        $this->showDeleteModal = true;
    }

    public function deleteConfirmed(): void
    {
        abort_unless(auth()->user()->can('delete-users'), 403);
        if ($this->deletingId) {
            $user = User::withTrashed()->findOrFail($this->deletingId);
            if ($user->id === auth()->id()) {
                session()->flash('error', __('You cannot delete your own account.'));
                $this->showDeleteModal = false;
                $this->deletingId = null;

                return;
            }
            $user->delete();
            ActivityLog::create([
                'causer_type' => User::class,
                'causer_id' => auth()->id(),
                'action' => 'DELETE_USER',
                'description' => 'Deleted user: '.$user->name,
                'ip_address' => request()->ip(),
            ]);
            session()->flash('success', __('User moved to trash.'));
        }
        $this->showDeleteModal = false;
        $this->deletingId = null;
        $this->selected = [];
    }

    public function confirmRestore(string $id): void
    {
        abort_unless(auth()->user()->can('delete-users'), 403);
        $this->restoringId = $id;
        $this->showRestoreModal = true;
    }

    public function restoreConfirmed(): void
    {
        abort_unless(auth()->user()->can('delete-users'), 403);
        if ($this->restoringId) {
            $user = User::withTrashed()->findOrFail($this->restoringId);
            $user->restore();
            session()->flash('success', __('User restored successfully.'));
        }
        $this->showRestoreModal = false;
        $this->restoringId = null;
        $this->selected = [];
    }

    public function confirmForceDelete(string $id): void
    {
        abort_unless(auth()->user()->can('delete-users'), 403);
        $this->forceDeletingId = $id;
        $this->showForceDeleteModal = true;
    }

    public function forceDeleteConfirmed(): void
    {
        abort_unless(auth()->user()->can('delete-users'), 403);
        if ($this->forceDeletingId) {
            $user = User::withTrashed()->findOrFail($this->forceDeletingId);
            if ($user->id === auth()->id()) {
                session()->flash('error', __('You cannot delete your own account.'));
                $this->showForceDeleteModal = false;
                $this->forceDeletingId = null;

                return;
            }
            $user->forceDelete();
            session()->flash('success', __('User permanently deleted.'));
        }
        $this->showForceDeleteModal = false;
        $this->forceDeletingId = null;
        $this->selected = [];
    }

    public function getModelClass(): string
    {
        return User::class;
    }

    protected function getEscapedSearch(): string
    {
        return addcslashes($this->search, '%_\\');
    }

    /**
     * @return Builder<User>
     */
    public function getQuery(): Builder
    {
        $escaped = $this->getEscapedSearch();

        return User::when($this->search, fn ($q) => $q->where(function ($sub) use ($escaped) {
            $sub->where('name', 'like', "%{$escaped}%")
                ->orWhere('email', 'like', "%{$escaped}%");
        }));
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
        abort_unless(auth()->user()->can($id ? 'edit-users' : 'create-users'), 403);
        $this->resetValidation();
        $this->editingId = $id;

        if ($id) {
            $user = User::with('roles')->withTrashed()->find($id);
            if ($user) {
                $this->name = $user->name;
                $this->email = $user->email;
                $this->password = '';
                $this->department_id = $user->department_id;

                $role = $user->roles->first();
                $this->role_id = $role instanceof Role ? (string) $role->getKey() : null;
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

    public function openImportModal(): void
    {
        abort_unless(auth()->user()->can('create-users'), 403);
        $this->resetValidation();
        $this->csvFile = null;
        $this->showImportModal = true;
    }

    public function exportUsers(): StreamedResponse
    {
        abort_unless(auth()->user()->can('view-users'), 403);

        return response()->streamDownload(function () {
            $handle = fopen('php://output', 'w');

            if ($handle === false) {
                throw new RuntimeException('Unable to open the CSV output stream.');
            }

            fputcsv($handle, ['ID', 'Name', 'Email', 'Department', 'Roles', 'Created At']);

            $escaped = $this->getEscapedSearch();
            $query = User::with(['department', 'roles'])
                ->when($this->search, fn ($q) => $q->where(function ($sub) use ($escaped) {
                    $sub->where('name', 'like', "%{$escaped}%")
                        ->orWhere('email', 'like', "%{$escaped}%");
                }));
            $query = $this->applySoftDeleteFilter($query);

            $query->chunk(100, function ($users) use ($handle) {
                foreach ($users as $user) {
                    fputcsv($handle, [
                        $user->id,
                        $user->name,
                        $user->email,
                        $user->department->name ?? '',
                        $user->roles->pluck('name')->implode(', '),
                        $user->created_at,
                    ]);
                }
            });

            fclose($handle);
        }, 'users-'.date('Y-m-d').'.csv');
    }

    public function importUsers(): void
    {
        abort_unless(auth()->user()->can('create-users'), 403);
        $this->validate([
            'csvFile' => ['required', 'file', 'mimes:csv,txt', 'max:2048'],
        ]);

        $path = $this->csvFile?->getRealPath();

        if ($path === null) {
            throw new RuntimeException('Unable to read the uploaded CSV file.');
        }

        $handle = fopen($path, 'r');

        if ($handle === false) {
            throw new RuntimeException('Unable to open the uploaded CSV file.');
        }

        // Skip header
        fgetcsv($handle);

        $importedCount = 0;
        while (($row = fgetcsv($handle)) !== false) {
            if (count($row) >= 2) {
                $name = trim($row[0]);
                $email = trim($row[1]);
                $deptName = isset($row[2]) ? trim($row[2]) : null;
                $password = isset($row[3]) && ! empty(trim($row[3])) ? trim($row[3]) : Str::password(16);

                if (! empty($name) && ! empty($email)) {
                    $departmentId = null;
                    if (! empty($deptName)) {
                        $department = Department::firstOrCreate(['name' => $deptName]);
                        $departmentId = $department->id;
                    }

                    User::updateOrCreate(
                        ['email' => $email],
                        [
                            'name' => $name,
                            'password' => Hash::make($password),
                            'department_id' => $departmentId,
                            'email_verified_at' => now(),
                        ]
                    );
                    $importedCount++;
                }
            }
        }
        fclose($handle);

        $this->showImportModal = false;
        $this->csvFile = null;

        ActivityLog::create([
            'causer_type' => User::class,
            'causer_id' => auth()->id(),
            'action' => 'IMPORT_USERS',
            'description' => 'Imported '.$importedCount.' users from CSV',
            'ip_address' => request()->ip(),
        ]);

        session()->flash('success', __(':count users imported successfully.', ['count' => $importedCount]));
    }

    public function save(): void
    {
        abort_unless(auth()->user()->can($this->editingId ? 'edit-users' : 'create-users'), 403);
        $rules = [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email,'.$this->editingId],
            'department_id' => ['nullable', 'exists:departments,id'],
            'role_id' => ['nullable', 'exists:roles,id'],
        ];

        if (! $this->editingId) {
            // Password not required for new user, handled via invite flow
        } else {
            if (! empty($this->password)) {
                $rules['password'] = ['string', 'min:8'];
            }
        }

        $validated = $this->validate($rules);

        // Convert empty string to null for foreign keys (Livewire sends empty string for blank selects)
        if ($validated['department_id'] === '') {
            $validated['department_id'] = null;
        }
        if ($validated['role_id'] === '') {
            $validated['role_id'] = null;
        }

        if ($this->editingId) {
            $user = User::withTrashed()->findOrFail($this->editingId);
            $data = [
                'name' => $validated['name'],
                'email' => $validated['email'],
                'department_id' => $validated['department_id'],
            ];
            if (! empty($this->password)) {
                $data['password'] = Hash::make($this->password);
            }
            $user->update($data);
            ActivityLog::create([
                'causer_type' => User::class,
                'causer_id' => auth()->id(),
                'action' => 'UPDATE_USER',
                'description' => 'Updated user: '.$user->name,
                'ip_address' => request()->ip(),
            ]);
        } else {
            $user = User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'password' => Hash::make(Str::random(32)),
                'department_id' => $validated['department_id'],
                'email_verified_at' => now(),
            ]);

            try {
                $token = Password::createToken($user);
                $user->sendPasswordResetNotification($token);
            } catch (\Throwable $e) {
                // Ignore if mail driver fails in test environment
            }

            ActivityLog::create([
                'causer_type' => User::class,
                'causer_id' => auth()->id(),
                'action' => 'INVITE_USER',
                'description' => 'Invited user: '.$user->name.' ('.$user->email.')',
                'ip_address' => request()->ip(),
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

    public function bulkDelete(): void
    {
        abort_unless(auth()->user()->can('delete-users'), 403);
        if (empty($this->selected)) {
            return;
        }

        // Prevent deleting current user
        if (in_array((string) auth()->id(), $this->selected)) {
            session()->flash('error', __('You cannot delete your own account in bulk action.'));
            $this->selected = array_diff($this->selected, [(string) auth()->id()]);

            return;
        }

        $this->traitBulkDelete();
    }

    public function render(): View
    {
        abort_unless(auth()->user()->can('view-users'), 403);
        $escaped = $this->getEscapedSearch();
        $query = User::with(['department', 'roles'])
            ->when($this->search, fn ($q) => $q->where(function ($sub) use ($escaped) {
                $sub->where('name', 'like', "%{$escaped}%")
                    ->orWhere('email', 'like', "%{$escaped}%");
            }));

        $query = $this->applySoftDeleteFilter($query);
        $users = $query->latest()->paginate($this->perPage);

        return view('user.index', [
            'users' => $users,
            'departments' => Department::all(),
            'roles' => Role::all(),
        ]);
    }
}
