<?php

namespace App\Livewire\Concerns;

use Flux\Flux;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Gate;

/**
 * Shared selection state, soft-delete filtering and bulk actions for the
 * datatables of every module.
 *
 * @template TModel of Model
 */
trait WithBulkActionsAndSoftDeletes
{
    /** @var array<int, string> */
    public array $selected = [];

    public bool $selectAll = false;

    public string $trashedFilter = ''; // '', 'with', 'only'

    /** @return class-string<TModel> */
    abstract protected function getModelClass(): string;

    /** @return Builder<TModel> */
    abstract protected function getQuery(): Builder;

    public function updatedSelectAll(bool $value): void
    {
        if ($value) {
            $query = $this->applySoftDeleteFilter($this->getQuery());
            $this->selected = $query->pluck('id')->map(fn ($id): string => (string) $id)->all();
        } else {
            $this->selected = [];
        }
    }

    public function updatedSelected(): void
    {
        $this->selectAll = false;
    }

    public function updatedTrashedFilter(): void
    {
        $this->resetPage();
        $this->selected = [];
        $this->selectAll = false;
    }

    /**
     * Shared entry point for the Active / Trash Bin switch so every module
     * resets pagination and selection the same way.
     */
    public function setTrashedFilter(string $filter): void
    {
        $this->trashedFilter = $filter;
        $this->onTrashedFilterChanged();
        $this->resetPage();
        $this->selected = [];
        $this->selectAll = false;
    }

    /** Hook for components that keep extra view state (e.g. collapsed nodes). */
    protected function onTrashedFilterChanged(): void {}

    public function showActive(): void
    {
        $this->setTrashedFilter('');
    }

    public function showTrashed(): void
    {
        $this->setTrashedFilter('only');
    }

    /** Shared "Clear search" action used by the empty state component. */
    public function clearSearch(): void
    {
        $this->search = '';
        $this->resetPage();
        $this->selected = [];
        $this->selectAll = false;
    }

    /**
     * Ability guarding destructive and restorative actions. Derived from the
     * model name so every module keeps its own `delete-{resource}` permission.
     */
    protected function bulkActionPermission(): string
    {
        return 'delete-'.str(class_basename($this->getModelClass()))->plural()->kebab();
    }

    protected function authorizeBulkAction(): void
    {
        abort_unless(Gate::allows($this->bulkActionPermission()), 403);
    }

    public function restore(string $id): void
    {
        $this->authorizeBulkAction();

        $model = $this->getModelClass()::withTrashed()->findOrFail($id);
        $model->restore();
        $this->selected = [];
        Flux::toast(variant: 'success', text: __('Record restored successfully.'));
    }

    public function forceDelete(string $id): void
    {
        $this->authorizeBulkAction();

        $model = $this->getModelClass()::withTrashed()->findOrFail($id);
        $model->forceDelete();
        $this->selected = [];
        Flux::toast(variant: 'success', text: __('Record permanently deleted.'));
    }

    public function bulkDelete(): void
    {
        $this->authorizeBulkAction();

        if (empty($this->selected)) {
            return;
        }

        $this->getModelClass()::withTrashed()->whereIn('id', $this->selected)->get()
            ->each(fn (Model $model) => $model->delete());
        $this->selected = [];
        $this->selectAll = false;
        Flux::toast(variant: 'success', text: __('Selected records moved to the Trash Bin.'));
    }

    public function bulkRestore(): void
    {
        $this->authorizeBulkAction();

        if (empty($this->selected)) {
            return;
        }

        $this->getModelClass()::onlyTrashed()->whereIn('id', $this->selected)->get()
            ->each(fn (Model $model) => $model->restore());
        $this->selected = [];
        $this->selectAll = false;
        Flux::toast(variant: 'success', text: __('Selected records restored successfully.'));
    }

    public function bulkForceDelete(): void
    {
        $this->authorizeBulkAction();

        if (empty($this->selected)) {
            return;
        }

        $this->getModelClass()::withTrashed()->whereIn('id', $this->selected)->get()
            ->each(fn (Model $model) => $model->forceDelete());
        $this->selected = [];
        $this->selectAll = false;
        Flux::toast(variant: 'success', text: __('Selected records permanently deleted.'));
    }

    /**
     * @param  Builder<TModel>  $query
     * @return Builder<TModel>
     */
    protected function applySoftDeleteFilter(Builder $query): Builder
    {
        if ($this->trashedFilter === 'with') {
            return $query->withTrashed();
        } elseif ($this->trashedFilter === 'only') {
            return $query->onlyTrashed();
        }

        return $query;
    }
}
