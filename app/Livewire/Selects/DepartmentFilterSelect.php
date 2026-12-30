<?php

namespace App\Livewire\Selects;

use App\Livewire\Concerns\HandlesEmptySelectOptions;
use App\Models\Department;
use Illuminate\Database\Eloquent\Builder;
use Rishadblack\WireTomselect\SearchComponent;

class DepartmentFilterSelect extends SearchComponent
{
    use HandlesEmptySelectOptions;

    /**
     * @return Builder<Department>
     */
    public function builder(): Builder
    {
        // Filter lists every department, including nested ones.
        return Department::query();
    }

    public function configure(): void
    {
        $this->isSearchable();
        $this->setSearchField(['name']);
        $this->setMaxOptions(50);
        $this->showRemoveButton();
    }

    protected function emptyMessage(): string
    {
        return 'No departments available.';
    }
}
