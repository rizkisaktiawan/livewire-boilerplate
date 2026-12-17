<?php

namespace App\Livewire\Department;

use App\Actions\Departments\SaveDepartment;
use App\Livewire\Concerns\WithBulkActionsAndSoftDeletes;
use App\Models\ActivityLog;
use App\Models\Department;
use App\Models\User;
use Flux\Flux;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Livewire\Component;
use Livewire\WithPagination;

use Livewire\Attributes\Title;

#[Title('Departments')]
class Index extends Component
{
    /** @use WithBulkActionsAndSoftDeletes<Department> */
    use WithBulkActionsAndSoftDeletes, WithPagination;

    /**
     * Page sizes offered by the datatable. Anything else coming from the
     * client is rejected, otherwise paginate(0) divides by zero.
     */
    private const PAGE_SIZES = [10, 25, 50, 100];

    public string $search = '';

    public int $perPage = 10;

    public bool $showModal = false;

    public bool $showBulkDeleteModal = false;

    public bool $showBulkRestoreModal = false;

    public bool $showBulkForceDeleteModal = false;

    public ?string $editingId = null;

    public string $name = '';

    public string $description = '';

    public ?string $parent_id = null;

    public bool $isTree = false;

    /**
     * Ids of tree nodes the user folded shut. Kept on the component so the
     * state survives a re-render; searching ignores it so matches are visible.
     *
     * @var array<int, string>
     */
    public array $collapsed = [];

    public ?string $deletingId = null;

    public bool $showDeleteModal = false;

    public ?string $restoringId = null;

    public bool $showRestoreModal = false;

    public ?string $forceDeletingId = null;

    public bool $showForceDeleteModal = false;

    protected function onTrashedFilterChanged(): void
    {
        $this->collapsed = [];
    }

    public function showTable(): void
    {
        $this->isTree = false;
    }

    public function showTree(): void
    {
        $this->isTree = true;
    }

    public function toggleNode(string $id): void
    {
        $this->collapsed = in_array($id, $this->collapsed, true)
            ? array_values(array_diff($this->collapsed, [$id]))
            : [...$this->collapsed, $id];
    }

    public function collapseAll(): void
    {
        $this->collapsed = $this->collectCollapsibleIds($this->buildTree());
    }

    public function expandAll(): void
    {
        $this->collapsed = [];
    }

    public function confirmRestore(string $id): void
    {
        abort_unless(Gate::allows('delete-departments'), 403);
        $this->restoringId = $id;
        $this->showRestoreModal = true;
    }

    public function restoreConfirmed(): void
    {
        abort_unless(Gate::allows('delete-departments'), 403);
        if ($this->restoringId) {
            $dept = Department::withTrashed()->findOrFail($this->restoringId);
            $dept->restore();
            Flux::toast(variant: 'success', text: __('Department restored successfully.'));
        }
        $this->showRestoreModal = false;
        $this->restoringId = null;
        $this->selected = [];
    }

    public function confirmForceDelete(string $id): void
    {
        abort_unless(Gate::allows('delete-departments'), 403);

        $dept = Department::withTrashed()->find($id);

        if (! $dept) {
            Flux::toast(variant: 'danger', text: __('Department not found.'));

            return;
        }

        $this->forceDeletingId = $id;
        $this->showForceDeleteModal = true;
    }

    public function forceDeleteConfirmed(): void
    {
        abort_unless(Gate::allows('delete-departments'), 403);
        if ($this->forceDeletingId) {
            $dept = Department::withTrashed()->findOrFail($this->forceDeletingId);
            $dept->forceDelete();
            Flux::toast(variant: 'success', text: __('Department permanently deleted.'));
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

    /**
     * @return Builder<Department>
     */
    public function getQuery(): Builder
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
        if (! in_array($this->perPage, self::PAGE_SIZES, true)) {
            $this->perPage = self::PAGE_SIZES[0];
        }

        $this->resetPage();
        $this->selected = [];
        $this->selectAll = false;
    }

    /**
     * Walk up the parent chain of the requested parent. If we meet the record
     * being edited, the choice would close a loop and make the whole branch
     * disappear from the tree.
     */
    protected function wouldCreateCycle(string $parentId): bool
    {
        $parents = Department::withTrashed()->pluck('parent_id', 'id')->all();
        $visited = [];
        $cursor = $parentId;

        while ($cursor !== null && ! isset($visited[$cursor])) {
            if ((string) $cursor === (string) $this->editingId) {
                return true;
            }

            $visited[$cursor] = true;
            $cursor = $parents[$cursor] ?? null;
        }

        return false;
    }

    public function openModal(?string $id = null): void
    {
        $this->authorize($id ? 'update' : 'create', $id ? Department::withTrashed()->findOrFail($id) : Department::class);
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

    public function save(SaveDepartment $saveDepartment): void
    {
        $this->authorize(
            $this->editingId ? 'update' : 'create',
            $this->editingId ? Department::withTrashed()->findOrFail($this->editingId) : Department::class,
        );
        $validated = $this->validate([
            'name' => ['required', 'string', 'max:255', 'unique:departments,name,'.$this->editingId],
            'description' => ['nullable', 'string'],
            'parent_id' => [
                'nullable',
                Rule::exists('departments', 'id')->whereNull('deleted_at'),
                function (string $attribute, mixed $value, \Closure $fail) {
                    if (! $value) {
                        return;
                    }

                    if ($this->editingId && (string) $value === (string) $this->editingId) {
                        $fail(__('A department cannot be its own parent.'));

                        return;
                    }

                    if ($this->editingId && $this->wouldCreateCycle((string) $value)) {
                        $fail(__('A department cannot be nested under one of its own sub-departments.'));
                    }
                },
            ],
        ]);

        // Convert empty string to null for parent_id (Livewire sends empty string for blank selects)
        if ($validated['parent_id'] === '') {
            $validated['parent_id'] = null;
        }

        $saveDepartment->handle($validated, $this->editingId);

        $this->showModal = false;
        Flux::toast(variant: 'success', text: __('Department saved successfully.'));
    }

    public function confirmDelete(string $id): void
    {
        abort_unless(Gate::allows('delete-departments'), 403);

        // Check the guards before opening the dialog so the user sees why the
        // action is blocked instead of confirming a delete that cannot happen.
        $dept = Department::withTrashed()->find($id);

        if (! $dept) {
            Flux::toast(variant: 'error', text: __('Department not found.'));

            return;
        }

        if ($dept->trashed()) {
            Flux::toast(variant: 'error', text: __('This department is already in the Trash Bin.'));

            return;
        }

        if ($dept->users()->exists()) {
            Flux::toast(variant: 'error', text: __('Cannot delete department because it has assigned users.'));

            return;
        }

        if ($dept->children()->exists()) {
            Flux::toast(variant: 'error', text: __('Cannot delete department because it has sub-departments.'));

            return;
        }

        $this->deletingId = $id;
        $this->showDeleteModal = true;
    }

    public function deleteConfirmed(): void
    {
        abort_unless(Gate::allows('delete-departments'), 403);
        if ($this->deletingId) {
            // Trashed rows are outside the default scope, and deleting one again
            // is a no-op that used to surface as a 404 from the tree view.
            $dept = Department::withTrashed()->find($this->deletingId);
            if (! $dept) {
                Flux::toast(variant: 'error', text: __('Department not found.'));
            } elseif ($dept->trashed()) {
                Flux::toast(variant: 'error', text: __('This department is already in the Trash Bin.'));
            } elseif ($dept->users()->exists()) {
                Flux::toast(variant: 'error', text: __('Cannot delete department because it has assigned users.'));
            } elseif ($dept->children()->exists()) {
                Flux::toast(variant: 'error', text: __('Cannot delete department because it has sub-departments.'));
            } else {
                $dept->delete();
                ActivityLog::create([
                    'causer_type' => User::class,
                    'causer_id' => Auth::id(),
                    'action' => 'DELETE_DEPARTMENT',
                    'description' => 'Deleted department: '.$dept->name,
                    'ip_address' => request()->ip(),
                ]);
                Flux::toast(variant: 'success', text: __('Department moved to the Trash Bin.'));
            }
        }
        $this->showDeleteModal = false;
        $this->deletingId = null;
        $this->selected = [];
    }

    public function bulkDelete(): void
    {
        abort_unless(Gate::allows('delete-departments'), 403);
        if (empty($this->selected)) {
            return;
        }

        $assignedDepts = Department::whereIn('id', $this->selected)
            ->where(function ($query) {
                $query->has('users')->orHas('children');
            })
            ->pluck('name')
            ->toArray();

        if (! empty($assignedDepts)) {
            Flux::toast(variant: 'error', text: __('Cannot delete department(s) with assigned users or sub-departments: :depts', ['depts' => implode(', ', $assignedDepts)]));

            return;
        }

        $this->getModelClass()::withTrashed()->whereIn('id', $this->selected)->delete();
        $this->selected = [];
        $this->selectAll = false;
        Flux::toast(variant: 'success', text: __('Selected records moved to the Trash Bin.'));
    }

    /**
     * Build the whole tree from a single query. Eager loading a fixed number of
     * levels hid deeper branches behind lazy loads and ignored the trash filter.
     *
     * @return Collection<int, Department>
     */
    protected function buildTree(): Collection
    {
        $departments = $this->applySoftDeleteFilter(Department::query()->withCount('users'))
            ->orderBy('name')
            ->get();

        /** @var array<string, array<int, Department>> $byParent */
        $byParent = [];

        foreach ($departments as $department) {
            $byParent[$department->parent_id ?? ''][] = $department;
        }

        $roots = $departments
            ->filter(fn (Department $department): bool => $department->parent_id === null)
            ->values()
            ->map(fn (Department $root): Department => $this->attachChildren($root, [$root->id], $byParent))
            ->values();

        return $this->search === '' ? $roots : $this->pruneTree($roots);
    }

    /**
     * Recursively attach the children of a node, guarding against cycles.
     *
     * @param  array<int, string>  $ancestors
     * @param  array<string, array<int, Department>>  $byParent
     */
    protected function attachChildren(Department $node, array $ancestors, array $byParent): Department
    {
        $children = [];

        foreach ($byParent[$node->id] ?? [] as $child) {
            if (in_array($child->id, $ancestors, true)) {
                continue;
            }

            $children[] = $this->attachChildren($child, [...$ancestors, $child->id], $byParent);
        }

        return $node->setRelation('children', new Collection($children));
    }

    /**
     * Keep only the nodes that match the search plus the ancestors needed to
     * reach them, so a hit on a leaf still shows the branch it lives in.
     *
     * @param  Collection<int, Department>  $nodes
     * @return Collection<int, Department>
     */
    protected function pruneTree(Collection $nodes): Collection
    {
        return $nodes
            ->flatMap(function (Department $node): array {
                $children = $this->pruneTree($node->children);
                $matches = mb_stripos($node->name, $this->search) !== false;

                if (! $matches && $children->isEmpty()) {
                    return [];
                }

                return [$node->setRelation('children', $children)];
            })
            ->values();
    }

    /**
     * @param  Collection<int, Department>  $nodes
     */
    protected function countTreeNodes(Collection $nodes): int
    {
        $total = 0;

        foreach ($nodes as $node) {
            $total += 1 + $this->countTreeNodes($node->children);
        }

        return $total;
    }

    /**
     * @param  Collection<int, Department>  $nodes
     * @return array<int, string>
     */
    protected function collectCollapsibleIds(Collection $nodes): array
    {
        return $nodes->flatMap(fn (Department $node) => $node->children->isNotEmpty()
            ? [$node->id, ...$this->collectCollapsibleIds($node->children)]
            : [])->all();
    }

    public function render(): View
    {
        abort_unless(Gate::allows('view-departments'), 403);

        $departments = null;
        $rootDepartments = collect();
        $treeTotal = 0;

        if ($this->isTree) {
            $rootDepartments = $this->buildTree();
            $treeTotal = $this->countTreeNodes($rootDepartments);
        } else {
            $escaped = $this->getEscapedSearch();
            $query = Department::with('parent', 'children')
                ->when($this->search, fn ($q) => $q->where('name', 'like', "%{$escaped}%"));
            $departments = $this->applySoftDeleteFilter($query)->latest()->paginate($this->perPage);
        }

        return view('department.index', [
            'departments' => $departments,
            'rootDepartments' => $rootDepartments,
            'treeTotal' => $treeTotal,
        ]);
    }
}
