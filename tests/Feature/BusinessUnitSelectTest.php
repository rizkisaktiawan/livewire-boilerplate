<?php

use App\Livewire\BusinessUnit\Index as BusinessUnitIndex;
use App\Livewire\Selects\BusinessUnitSelect;
use App\Models\BusinessUnit;
use Livewire\Livewire;

it('searches business units by name or code', function () {
    BusinessUnit::factory()->create(['name' => 'Operations', 'code' => 'OPS-01']);
    BusinessUnit::factory()->create(['name' => 'Finance', 'code' => 'FIN-01']);

    $component = Livewire::test(BusinessUnitSelect::class, ['name' => 'parentId'])
        ->call('searchBuilder', 'ops');

    expect($component->get('data'))->toHaveCount(1)
        ->and($component->get('data.0.name'))->toBe('Operations (OPS-01)');
});

it('renders the searchable parent business unit select in the business unit modal', function () {
    actingAsAdmin();
    BusinessUnit::factory()->create(['name' => 'Operations', 'code' => 'OPS-01']);

    Livewire::test(BusinessUnitIndex::class)
        ->assertSee('parentId_select')
        ->assertSee('Operations (OPS-01)');
});
