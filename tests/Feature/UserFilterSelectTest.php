<?php

use App\Livewire\Selects\BusinessUnitSelect;
use App\Livewire\Selects\DepartmentFilterSelect;
use App\Livewire\Selects\RoleFilterSelect;
use App\Livewire\User\Index as UserIndex;
use App\Models\BusinessUnit;
use App\Models\Department;
use App\Models\Role;
use Livewire\Livewire;

it('lists every department including nested ones', function () {
    $root = Department::factory()->create(['name' => 'Engineering']);
    $child = Department::factory()->create(['name' => 'Backend', 'parent_id' => $root->id]);

    $component = Livewire::test(DepartmentFilterSelect::class, ['name' => 'filterDepartment']);

    $ids = collect($component->get('data'))->pluck('id');

    expect($ids)->toContain($root->id)
        ->and($ids)->toContain($child->id);
});

it('searches departments by name', function () {
    Department::factory()->create(['name' => 'Engineering']);
    Department::factory()->create(['name' => 'Marketing']);

    $component = Livewire::test(DepartmentFilterSelect::class, ['name' => 'filterDepartment'])
        ->call('searchBuilder', 'eng');

    expect($component->get('data'))->toHaveCount(1)
        ->and($component->get('data.0.name'))->toBe('Engineering');
});

it('searches roles by name', function () {
    Role::factory()->create(['name' => 'Auditor']);
    Role::factory()->create(['name' => 'Operator']);

    $component = Livewire::test(RoleFilterSelect::class, ['name' => 'filterRole'])
        ->call('searchBuilder', 'aud');

    expect($component->get('data'))->toHaveCount(1)
        ->and($component->get('data.0.name'))->toBe('Auditor');
});

it('offers a remove button on both filter selects so the filter can be cleared', function () {
    $department = Livewire::test(DepartmentFilterSelect::class, ['name' => 'filterDepartment']);
    $role = Livewire::test(RoleFilterSelect::class, ['name' => 'filterRole']);

    expect($department->get('is_remove_button'))->toBeTrue()
        ->and($role->get('is_remove_button'))->toBeTrue();
});

it('renders the tomselect filter dropdowns on the user module page', function () {
    actingAsAdmin();
    Department::factory()->create(['name' => 'Engineering']);

    Livewire::test(UserIndex::class)
        ->assertSeeHtml('x-data="wireTomselect')
        ->assertSee('filterDepartment_select')
        ->assertSee('filterRole_select')
        ->assertSee('Engineering');
});

it('renders searchable tomselect dropdowns in the user create modal', function () {
    actingAsAdmin();
    BusinessUnit::factory()->create(['name' => 'Operations']);
    Department::factory()->create(['name' => 'Engineering']);
    Role::factory()->create(['name' => 'Auditor']);

    Livewire::test(UserIndex::class)
        ->assertSee('business_unit_id_select')
        ->assertSee('department_id_select')
        ->assertSee('role_id_select')
        ->assertSee('Operations')
        ->assertSee('Engineering')
        ->assertSee('Auditor');
});

it('disables the selects with a placeholder when there is no data yet', function () {
    Role::query()->delete();
    BusinessUnit::query()->delete();
    Department::query()->delete();

    $department = Livewire::test(DepartmentFilterSelect::class, ['name' => 'filterDepartment']);
    $role = Livewire::test(RoleFilterSelect::class, ['name' => 'filterRole']);
    $unit = Livewire::test(BusinessUnitSelect::class, ['name' => 'business_unit_id']);

    expect($department->get('disabled'))->toBeTrue()
        ->and($department->get('placeholder'))->toBe('No departments available.')
        ->and($role->get('disabled'))->toBeTrue()
        ->and($role->get('placeholder'))->toBe('No roles available.')
        ->and($unit->get('disabled'))->toBeTrue()
        ->and($unit->get('placeholder'))->toBe('No business units available.');
});
