<?php

namespace App\Livewire\BusinessUnit;

use App\Actions\BusinessUnits\SaveBusinessUnit;
use App\Livewire\Concerns\WithBulkActionsAndSoftDeletes;
use App\Models\ActivityLog;
use App\Models\BusinessUnit;
use App\Models\User;
use Flux\Flux;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;

#[Title('Business Units')]
class Index extends Component
{
    /** @use WithBulkActionsAndSoftDeletes<BusinessUnit> */
    use WithBulkActionsAndSoftDeletes, WithPagination;

    private const PAGE_SIZES = [10, 25, 50, 100];

    public string $search = '';

    public int $perPage = 10;

    public bool $showModal = false;

    public ?string $editingId = null;

    public string $name = '';

    public string $code = '';

    public ?string $parentId = null;

    public string $description = '';

    public bool $isTree = false;

    /**
     * Ids of tree nodes the user folded shut. Kept on the component so the
     * state survives a re-render; searching ignores it so matches are visible.
     *
     * @var array<int, string>
     */
    public array $collapsed = [];

    public ?string $deletingId = null;

    public bool $showBulkDeleteModal = false;

    public bool $showBulkRestoreModal = false;

    public bool $showBulkForceDeleteModal = false;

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

    protected function getModelClass(): string
    {
        return BusinessUnit::class;
    }

    protected function getEscapedSearch(): string
    {
        return addcslashes($this->search, '%_\\');
    }

    /**
     * @param  Builder<BusinessUnit>  $query
     * @return Builder<BusinessUnit>
     */
    protected function applySoftDeleteFilter(Builder $query): Builder
    {
        return match ($this->trashedFilter) {
            'with' => $query->withTrashed(),
            'only' => $query->onlyTrashed(),
            default => $query->withoutTrashed(),
        };
    }

    /**
     * @return Builder<BusinessUnit>
     */
    public function getQuery(): Builder
    {
        $escaped = $this->getEscapedSearch();

        $query = BusinessUnit::with('parent', 'children')
            ->when($this->search, fn ($q) => $q->where('name', 'like', "%{$escaped}%"));

        return $this->applySoftDeleteFilter($query);
    }

    /**
     * @return Builder<BusinessUnit>
     */
    public function getFilteredQuery(): Builder
    {
        return $this->getQuery()->orderBy('name');
    }

    /**
     * @return Builder<BusinessUnit>
     */
    public function getTrashedModelQuery(): Builder
    {
        return BusinessUnit::onlyTrashed();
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

    protected function wouldCreateCycle(string $parentId): bool
    {
        $parents = BusinessUnit::withTrashed()->pluck('parent_id', 'id')->all();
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
        if ($id) {
            $businessUnit = BusinessUnit::withTrashed()->find($id);
            $this->editingId = $id;
            $this->name = $businessUnit->name ?? '';
            $this->code = $businessUnit->code ?? '';
            $this->description = $businessUnit->description ?? '';
            $this->parentId = $businessUnit->parent_id ?? null;
        } else {
            $this->editingId = null;
            $this->name = '';
            $this->code = '';
            $this->description = '';
            $this->parentId = null;
        }

        $this->showModal = true;
    }

    public function save(SaveBusinessUnit $action): void
    {
        $validated = $this->validate([
            'name' => ['required', 'string', 'max:255', Rule::unique(BusinessUnit::class, 'name')->ignore($this->editingId)],
            'code' => ['nullable', 'string', 'max:50', Rule::unique(BusinessUnit::class, 'code')->ignore($this->editingId)],
            'description' => ['nullable', 'string', 'max:65535'],
            'parentId' => [
                'nullable', 'string', Rule::unique(BusinessUnit::class, 'id')->ignore($this->editingId),
                function (string $attribute, mixed $value, \Closure $fail) {
                    if (! $value) {
                        return;
                    }

                    if ($this->editingId && (string) $value === (string) $this->editingId) {
                        $fail(__('A business unit cannot be its own parent.'));

                        return;
                    }

                    if ($this->editingId && $this->wouldCreateCycle((string) $value)) {
                        $fail(__('A business unit cannot be nested under one of its own sub-units.'));
                    }
                },
            ],
        ]);

        // Convert empty string to null for parent_id (Livewire sends empty string for blank selects)
        if ($validated['parentId'] === '') {
            $validated['parentId'] = null;
        }

        $isEditing = $this->editingId !== null;

        $action->handle([
            'name' => $validated['name'],
            'code' => $validated['code'] ?: null,
            'description' => $validated['description'] ?: null,
            'parent_id' => $validated['parentId'] ?: null,
        ], $this->editingId);

        $this->showModal = false;
        $this->editingId = null;
        $this->collapsed = [];

        Flux::toast(variant: 'success', text: $isEditing
            ? __('Business Unit updated successfully.')
            : __('Business Unit saved successfully.'));
    }

    public function deleteConfirmed(string $id): void
    {
        $this->confirmDelete($id);
    }

    public function confirmDelete(string $id): void
    {
        abort_unless(Gate::allows('delete-business-units'), 403);

        $bu = BusinessUnit::withTrashed()->find($id);

        if (! $bu) {
            Flux::toast(variant: 'error', text: __('Business Unit not found.'));

            return;
        }

        if ($bu->trashed()) {
            Flux::toast(variant: 'error', text: __('This business unit is already in the Trash Bin.'));

            return;
        }

        $this->deletingId = $id;
        $this->showDeleteModal = true;
    }

    public function deleteConfirmedAction(): void
    {
        abort_unless(Gate::allows('delete-business-units'), 403);

        if ($this->deletingId) {
            $bu = BusinessUnit::withTrashed()->find($this->deletingId);
            if (! $bu) {
                Flux::toast(variant: 'error', text: __('Business Unit not found.'));
            } elseif ($bu->trashed()) {
                Flux::toast(variant: 'error', text: __('This business unit is already in the Trash Bin.'));
            } else {
                $bu->delete();
                ActivityLog::create([
                    'causer_type' => User::class,
                    'causer_id' => Auth::id(),
                    'action' => 'DELETE_BUSINESS_UNIT',
                    'description' => 'Deleted business unit: '.$bu->name,
                    'ip_address' => request()->ip(),
                ]);
                Flux::toast(variant: 'success', text: __('Business Unit moved to the Trash Bin.'));
            }
        }

        $this->showDeleteModal = false;
        $this->deletingId = null;
        $this->selected = [];
    }

    public function confirmRestore(string $id): void
    {
        abort_unless(Gate::allows('delete-business-units'), 403);
        $this->restoringId = $id;
        $this->showRestoreModal = true;
    }

    public function restoreConfirmed(): void
    {
        abort_unless(Gate::allows('delete-business-units'), 403);
        if ($this->restoringId) {
            $bu = BusinessUnit::withTrashed()->findOrFail($this->restoringId);
            $bu->restore();
            Flux::toast(variant: 'success', text: __('Business Unit restored successfully.'));
        }
        $this->showRestoreModal = false;
        $this->restoringId = null;
        $this->selected = [];
    }

    public function confirmForceDelete(string $id): void
    {
        abort_unless(Gate::allows('delete-business-units'), 403);

        $bu = BusinessUnit::withTrashed()->find($id);

        if (! $bu) {
            Flux::toast(variant: 'danger', text: __('Business Unit not found.'));

            return;
        }

        $this->forceDeletingId = $id;
        $this->showForceDeleteModal = true;
    }

    public function forceDeleteConfirmed(): void
    {
        abort_unless(Gate::allows('delete-business-units'), 403);
        if ($this->forceDeletingId) {
            $bu = BusinessUnit::withTrashed()->findOrFail($this->forceDeletingId);
            $bu->forceDelete();
            Flux::toast(variant: 'success', text: __('Business Unit permanently deleted.'));
        }
        $this->showForceDeleteModal = false;
        $this->forceDeletingId = null;
        $this->selected = [];
    }

    public function restoreSelected(): void
    {
        abort_unless(Gate::allows('delete-business-units'), 403);

        if ($this->selected) {
            BusinessUnit::whereIn('id', $this->selected)->each(fn ($bu) => $bu->restore());
            $this->selected = [];
        }

        Flux::toast(variant: 'success', text: __('Selected business units restored.'));
    }

    public function forceDeleteSelected(): void
    {
        abort_unless(Gate::allows('delete-business-units'), 403);

        if ($this->selected) {
            BusinessUnit::whereIn('id', $this->selected)->forceDelete();
            $this->selected = [];
        }

        Flux::toast(variant: 'success', text: __('Selected business units permanently deleted.'));
    }

    /**
     * Build the whole tree from a single query.
     *
     * @return Collection<int, BusinessUnit>
     */
    protected function buildTree(): Collection
    {
        $businessUnits = $this->applySoftDeleteFilter(BusinessUnit::query()->withCount('users'))
            ->orderBy('name')
            ->get();

        /** @var array<string, array<int, BusinessUnit>> $byParent */
        $byParent = [];

        foreach ($businessUnits as $bu) {
            $byParent[$bu->parent_id ?? ''][] = $bu;
        }

        $roots = $businessUnits
            ->filter(fn (BusinessUnit $bu): bool => $bu->parent_id === null)
            ->values()
            ->map(fn (BusinessUnit $root): BusinessUnit => $this->attachChildren($root, [$root->id], $byParent))
            ->values();

        return $this->search === '' ? $roots : $this->pruneTree($roots);
    }

    /**
     * Recursively attach the children of a node, guarding against cycles.
     *
     * @param  array<int, string>  $ancestors
     * @param  array<string, array<int, BusinessUnit>>  $byParent
     */
    protected function attachChildren(BusinessUnit $node, array $ancestors, array $byParent): BusinessUnit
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
     * reach them.
     *
     * @param  Collection<int, BusinessUnit>  $nodes
     * @return Collection<int, BusinessUnit>
     */
    protected function pruneTree(Collection $nodes): Collection
    {
        return $nodes
            ->flatMap(function (BusinessUnit $node): array {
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
     * @param  Collection<int, BusinessUnit>  $nodes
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
     * @param  Collection<int, BusinessUnit>  $nodes
     * @return array<int, string>
     */
    protected function collectCollapsibleIds(Collection $nodes): array
    {
        return $nodes->flatMap(fn (BusinessUnit $node) => $node->children->isNotEmpty()
            ? [$node->id, ...$this->collectCollapsibleIds($node->children)]
            : [])->all();
    }

    public function render(): View
    {
        abort_unless(Gate::allows('view-business-units'), 403);

        $businessUnits = null;
        $rootBusinessUnits = collect();
        $treeTotal = 0;

        if ($this->isTree) {
            $rootBusinessUnits = $this->buildTree();
            $treeTotal = $this->countTreeNodes($rootBusinessUnits);
        } else {
            $escaped = $this->getEscapedSearch();
            $query = BusinessUnit::with('parent', 'children')
                ->when($this->search, fn ($q) => $q->where('name', 'like', "%{$escaped}%"));
            $businessUnits = $this->applySoftDeleteFilter($query)->latest()->paginate($this->perPage);
        }

        return view('business-unit.index', [
            'businessUnits' => $businessUnits,
            'rootBusinessUnits' => $rootBusinessUnits,
            'treeTotal' => $treeTotal,
        ]);
    }
}
