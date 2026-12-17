<?php

namespace App\Livewire\Selects;

use App\Models\BusinessUnit;
use Illuminate\Support\Collection;
use Livewire\Component;

class BusinessUnitSelect extends Component
{
    public ?string $value = null;

    public string $name = 'business_unit_id';

    public string $placeholder = '';

    public bool $disabled = false;

    public function mount(?string $value = null, string $name = 'business_unit_id', string $placeholder = '', bool $disabled = false): void
    {
        $this->value = $value;
        $this->name = $name;
        $this->placeholder = $placeholder ?: __('Search business unit…');
        $this->disabled = $disabled;
    }

    /**
     * @return Collection<int, BusinessUnit>
     */
    public function getBusinessUnitsProperty(): Collection
    {
        return BusinessUnit::orderBy('name')->get();
    }

    public function render(): string
    {
        return <<<'BLADE'
            <flux:select wire:model.live="value" name="{{ $name }}" placeholder="{{ $placeholder }}" :disabled="$disabled" searchable clearable>
                @foreach ($this->businessUnits as $bu)
                    <flux:select.option value="{{ $bu->id }}">{{ $bu->name }} @if($bu->code) ({{ $bu->code }}) @endif</flux:select.option>
                @endforeach
            </flux:select>
        BLADE;
    }
}
