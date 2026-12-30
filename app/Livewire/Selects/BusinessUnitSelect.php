<?php

namespace App\Livewire\Selects;

use App\Livewire\Concerns\HandlesEmptySelectOptions;
use App\Models\BusinessUnit;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Rishadblack\WireTomselect\SearchComponent;

class BusinessUnitSelect extends SearchComponent
{
    use HandlesEmptySelectOptions;

    /**
     * @return Builder<BusinessUnit>
     */
    public function builder(): Builder
    {
        return BusinessUnit::query();
    }

    /**
     * @param  Collection<int, Model>  $collection
     * @return array<int, array{id: mixed, name: mixed}>
     */
    public function map(Collection $collection): array
    {
        return $collection->map(function (Model $unit): array {
            $name = (string) $unit->getAttribute('name');
            $code = (string) $unit->getAttribute('code');

            return [
                'id' => $unit->getKey(),
                'name' => $code !== '' ? "{$name} ({$code})" : $name,
            ];
        })->values()->all();
    }

    public function configure(): void
    {
        $this->isSearchable();
        $this->setSearchField(['name', 'code']);
        $this->setMaxOptions(50);
        $this->showRemoveButton();
    }

    protected function emptyMessage(): string
    {
        return 'No business units available.';
    }
}
