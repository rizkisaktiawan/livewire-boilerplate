<?php

namespace App\Livewire\Selects;

use App\Livewire\Concerns\HandlesEmptySelectOptions;
use App\Models\Role;
use Illuminate\Database\Eloquent\Builder;
use Rishadblack\WireTomselect\SearchComponent;

class RoleFilterSelect extends SearchComponent
{
    use HandlesEmptySelectOptions;

    /**
     * @return Builder<Role>
     */
    public function builder(): Builder
    {
        return Role::query();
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
        return 'No roles available.';
    }
}
