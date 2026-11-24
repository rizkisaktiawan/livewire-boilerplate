<?php

namespace App\Livewire\Concerns;

trait WithBulkActionsAndSoftDeletes
{
    public array $selected = [];

    public bool $selectAll = false;

    public string $trashedFilter = ''; // '', 'with', 'only'

    public function updatedSelectAll($value): void
    {
        if ($value) {
            $query = $this->getQuery();
            $query = $this->applySoftDeleteFilter($query);
            $this->selected = $query->pluck('id')->map(fn ($id) => (string) $id)->toArray();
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

    public function restore(string $id): void
    {
        $model = $this->getModelClass()::withTrashed()->findOrFail($id);
        $model->restore();
        $this->selected = [];
        session()->flash('success', __('Record restored successfully.'));
    }

    public function forceDelete(string $id): void
    {
        $model = $this->getModelClass()::withTrashed()->findOrFail($id);
        $model->forceDelete();
        $this->selected = [];
        session()->flash('success', __('Record permanently deleted.'));
    }

    public function bulkDelete(): void
    {
        if (empty($this->selected)) {
            return;
        }

        $this->getModelClass()::withTrashed()->whereIn('id', $this->selected)->delete();
        $this->selected = [];
        $this->selectAll = false;
        session()->flash('success', __('Selected records deleted successfully.'));
    }

    public function bulkRestore(): void
    {
        if (empty($this->selected)) {
            return;
        }

        $this->getModelClass()::withTrashed()->whereIn('id', $this->selected)->restore();
        $this->selected = [];
        $this->selectAll = false;
        session()->flash('success', __('Selected records restored successfully.'));
    }

    public function bulkForceDelete(): void
    {
        if (empty($this->selected)) {
            return;
        }

        $this->getModelClass()::withTrashed()->whereIn('id', $this->selected)->forceDelete();
        $this->selected = [];
        $this->selectAll = false;
        session()->flash('success', __('Selected records permanently deleted.'));
    }

    protected function applySoftDeleteFilter($query)
    {
        if ($this->trashedFilter === 'with') {
            return $query->withTrashed();
        } elseif ($this->trashedFilter === 'only') {
            return $query->onlyTrashed();
        }

        return $query;
    }
}
