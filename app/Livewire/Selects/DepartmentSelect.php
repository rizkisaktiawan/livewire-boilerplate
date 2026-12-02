<?php

namespace App\Livewire\Selects;

use App\Models\Department;
use Illuminate\Database\Eloquent\Builder;
use Rishadblack\WireTomselect\SearchComponent;

class DepartmentSelect extends SearchComponent
{
    /**
     * @return Builder<Department>
     */
    public function builder(): Builder
    {
        // Only root departments can be a parent, matching the old controller's rule.
        return Department::query()->whereNull('parent_id');
    }

    public function configure(): void
    {
        $this->isSearchable();
        $this->setSearchField(['name']);
        $this->setMaxOptions(25);
        $this->showRemoveButton();
    }
}
