<?php

namespace App\Livewire\User;

use App\Actions\Exports\ExportData;
use App\Actions\Users\ImportUsers;
use App\Actions\Users\SaveUser;
use App\Livewire\Concerns\WithBulkActionsAndSoftDeletes;
use App\Models\ActivityLog;
use App\Models\Role;
use App\Models\User;
use Flux\Flux;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Gate;
use InvalidArgumentException;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;
use Livewire\WithFileUploads;
use Livewire\WithPagination;
use RuntimeException;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\StreamedResponse;

#[Title('Users')]
class Index extends Component
{
    public bool $showBulkDeleteModal = false;

    public bool $showBulkRestoreModal = false;

    public bool $showBulkForceDeleteModal = false;

    /** @var array<int, string> */
    public array $importErrors = [];

    /** @use WithBulkActionsAndSoftDeletes<User> */
    use WithBulkActionsAndSoftDeletes, WithFileUploads, WithPagination {
        WithBulkActionsAndSoftDeletes::bulkDelete as protected traitBulkDelete;
        WithBulkActionsAndSoftDeletes::bulkForceDelete as protected traitBulkForceDelete;
    }

    public string $search = '';

    public int $perPage = 10;

    public bool $showModal = false;

    public bool $showImportModal = false;

    public ?TemporaryUploadedFile $csvFile = null;

    public ?string $editingId = null;

    public string $name = '';

    public string $email = '';

    public ?string $department_id = null;

    public ?string $business_unit_id = null;

    public ?string $role_id = null;

    public bool $is_active = true;

    public ?string $deletingId = null;

    public bool $showDeleteModal = false;

    public ?string $restoringId = null;

    public bool $showRestoreModal = false;

    public ?string $forceDeletingId = null;

    public bool $showForceDeleteModal = false;

    public ?string $filterDepartment = null;

    public ?string $filterRole = null;

    public ?string $filterStatus = null;

    /**
     * @param  string  $property
     * @param  mixed  $value
     */
    public function updated($property, $value): void
    {
        if (in_array($property, ['filterDepartment', 'filterRole', 'filterStatus'])) {
            $this->resetPage();
            $this->selected = [];
            $this->selectAll = false;
        }
    }

    public function clearFilters(): void
    {
        $this->filterDepartment = null;
        $this->filterRole = null;
        $this->filterStatus = null;
        $this->search = '';
        $this->resetPage();
        $this->selected = [];
        $this->selectAll = false;
    }

    public function getActiveFilterCountProperty(): int
    {
        $count = 0;
        if ($this->filterDepartment) {
            $count++;
        }
        if ($this->filterRole) {
            $count++;
        }
        if ($this->filterStatus !== null && $this->filterStatus !== '') {
            $count++;
        }

        return $count;
    }

    public function confirmDelete(string $id): void
    {
        abort_unless(Gate::allows('delete-users'), 403);

        // Check the guards before opening the dialog so the user sees why the
        // action is blocked instead of confirming a delete that cannot happen.
        if ($id === (string) auth()->id()) {
            session()->flash('error', __('You cannot delete your own account.'));

            return;
        }

        $this->deletingId = $id;
        $this->showDeleteModal = true;
    }

    public function deleteConfirmed(): void
    {
        abort_unless(Gate::allows('delete-users'), 403);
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
            session()->flash('success', __('User moved to the Trash Bin.'));
        }
        $this->showDeleteModal = false;
        $this->deletingId = null;
        $this->selected = [];
    }

    public function confirmRestore(string $id): void
    {
        abort_unless(Gate::allows('delete-users'), 403);
        $this->restoringId = $id;
        $this->showRestoreModal = true;
    }

    public function restoreConfirmed(): void
    {
        abort_unless(Gate::allows('delete-users'), 403);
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
        abort_unless(Gate::allows('delete-users'), 403);

        if ($id === (string) auth()->id()) {
            session()->flash('error', __('You cannot delete your own account.'));

            return;
        }

        $this->forceDeletingId = $id;
        $this->showForceDeleteModal = true;
    }

    public function forceDeleteConfirmed(): void
    {
        abort_unless(Gate::allows('delete-users'), 403);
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
        $this->authorize($id ? 'update' : 'create', $id ? User::withTrashed()->findOrFail($id) : User::class);
        $this->resetValidation();
        $this->editingId = $id;

        if ($id) {
            $user = User::with('roles')->withTrashed()->find($id);
            if ($user) {
                $this->name = $user->name;
                $this->email = $user->email;
                $this->department_id = $user->department_id;
                $this->business_unit_id = $user->business_unit_id;
                $this->is_active = $user->is_active;

                $role = $user->roles->first();
                $this->role_id = $role instanceof Role ? (string) $role->getKey() : null;
            }
        } else {
            $this->name = '';
            $this->email = '';
            $this->department_id = null;
            $this->business_unit_id = null;
            $this->role_id = null;
            $this->is_active = true;
        }

        $this->showModal = true;
    }

    public function openImportModal(): void
    {
        abort_unless(Gate::allows('create-users'), 403);
        $this->resetValidation();
        $this->csvFile = null;
        $this->importErrors = [];
        $this->showImportModal = true;
    }

    public function exportUsers(ExportData $exportData, string $format = 'csv'): StreamedResponse|BinaryFileResponse
    {
        abort_unless(Gate::allows('view-users'), 403);

        $headings = ['ID', 'Name', 'Email', 'Department', 'Roles', 'Status', 'Email Verified', 'Created At'];
        $escaped = $this->getEscapedSearch();
        $query = User::with(['department', 'roles'])
            ->when($this->search, fn ($q) => $q->where(function ($sub) use ($escaped) {
                $sub->where('name', 'like', "%{$escaped}%")
                    ->orWhere('email', 'like', "%{$escaped}%");
            }));
        $query = $this->applySoftDeleteFilter($query);

        if ($format === 'csv') {
            return response()->streamDownload(function () use ($query, $headings) {
                $handle = fopen('php://output', 'w');

                if ($handle === false) {
                    throw new RuntimeException('Unable to open the CSV output stream.');
                }

                fputcsv($handle, $headings);

                $query->chunk(100, function ($users) use ($handle) {
                    foreach ($users as $user) {
                        fputcsv($handle, $this->exportRow($user));
                    }
                });

                fclose($handle);
            }, 'users-'.date('Y-m-d').'.csv');
        }

        $rows = [];
        $query->chunk(100, function ($users) use (&$rows) {
            foreach ($users as $user) {
                $rows[] = $this->exportRow($user);
            }
        });

        $filename = 'users-'.date('Y-m-d');

        return match ($format) {
            'xlsx' => $exportData->spreadsheet($filename.'.xlsx', __('Users'), $headings, $rows),
            'pdf' => $exportData->pdf($filename.'.pdf', __('Users'), $headings, $rows),
            default => throw new InvalidArgumentException('Unsupported export format.'),
        };
    }

    /**
     * @return array<int, mixed>
     */
    private function exportRow(User $user): array
    {
        return [
            $user->id,
            $user->name,
            $user->email,
            $user->department->name ?? '',
            $user->roles->pluck('name')->implode(', '),
            $user->trashed() ? 'Trashed' : ($user->is_active ? 'Active' : 'Inactive'),
            $user->email_verified_at ? 'Verified' : 'Unverified',
            $user->created_at,
        ];
    }

    public function importUsers(ImportUsers $importUsers): void
    {
        abort_unless(Gate::allows('create-users'), 403);
        $this->validate([
            'csvFile' => ['required', 'file', 'mimes:csv,txt', 'max:2048'],
        ]);

        $path = $this->csvFile?->getRealPath();

        if ($path === null) {
            throw new RuntimeException('Unable to read the uploaded CSV file.');
        }

        $this->importErrors = [];
        $result = $importUsers->handle($path);

        if ($result['errors'] !== []) {
            $this->importErrors = $result['errors'];

            return;
        }

        $this->showImportModal = false;
        $this->csvFile = null;
        $this->importErrors = [];
        Flux::toast(variant: 'success', text: __(':count users imported successfully.', ['count' => $result['imported']]));
    }

    public function save(SaveUser $saveUser): void
    {
        $this->authorize(
            $this->editingId ? 'update' : 'create',
            $this->editingId ? User::withTrashed()->findOrFail($this->editingId) : User::class,
        );
        $rules = [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email,'.$this->editingId],
            'department_id' => ['nullable', 'exists:departments,id'],
            'business_unit_id' => ['nullable', 'exists:business_units,id'],
            'role_id' => ['nullable', 'exists:roles,id'],
        ];

        $validated = $this->validate($rules);

        // Convert empty string to null for foreign keys (Livewire sends empty string for blank selects)
        if ($validated['department_id'] === '') {
            $validated['department_id'] = null;
        }
        if ($validated['business_unit_id'] === '') {
            $validated['business_unit_id'] = null;
        }
        if ($validated['role_id'] === '') {
            $validated['role_id'] = null;
        }

        $saveUser->handle(
            $validated,
            $this->editingId,
            $this->is_active,
        );

        $this->showModal = false;
        session()->flash('success', __('User saved successfully.'));
    }

    public function bulkDelete(): void
    {
        abort_unless(Gate::allows('delete-users'), 403);
        if (empty($this->selected)) {
            return;
        }

        // Skip the current account but still delete the rest of the selection.
        if (in_array((string) auth()->id(), $this->selected, true)) {
            $this->selected = array_values(array_diff($this->selected, [(string) auth()->id()]));
            Flux::toast(variant: 'danger', text: __('Your own account was skipped; it cannot be deleted.'));
        }

        if (empty($this->selected)) {
            return;
        }

        $this->traitBulkDelete();
    }

    public function bulkForceDelete(): void
    {
        abort_unless(Gate::allows('delete-users'), 403);
        if (empty($this->selected)) {
            return;
        }

        // Skip the current account but still permanently delete the rest of the selection.
        if (in_array((string) auth()->id(), $this->selected, true)) {
            $this->selected = array_values(array_diff($this->selected, [(string) auth()->id()]));
            Flux::toast(variant: 'danger', text: __('Your own account was skipped; it cannot be permanently deleted.'));
        }

        if (empty($this->selected)) {
            return;
        }

        $this->traitBulkForceDelete();
    }

    public function render(): View
    {
        abort_unless(Gate::allows('view-users'), 403);
        $escaped = $this->getEscapedSearch();
        $query = User::with(['department', 'roles'])
            ->when($this->search, fn ($q) => $q->where(function ($sub) use ($escaped) {
                $sub->where('name', 'like', "%{$escaped}%")
                    ->orWhere('email', 'like', "%{$escaped}%");
            }))
            ->when($this->filterDepartment, fn ($q) => $q->where('department_id', $this->filterDepartment))
            ->when($this->filterRole, fn ($q) => $q->whereHas('roles', fn ($r) => $r->where('id', $this->filterRole)))
            ->when($this->filterStatus !== null && $this->filterStatus !== '', fn ($q) => $q->where('is_active', $this->filterStatus));

        $query = $this->applySoftDeleteFilter($query);
        $users = $query->latest()->paginate($this->perPage);

        return view('user.index', [
            'users' => $users,
            'activeFilterCount' => $this->getActiveFilterCountProperty(),
        ]);
    }
}
