<?php

use App\Livewire\Selects\DepartmentSelect;
use App\Models\Department;
use Livewire\Livewire;

it('lists only root departments', function () {
    $root = Department::factory()->create(['name' => 'Engineering']);
    $child = Department::factory()->create(['name' => 'Backend', 'parent_id' => $root->id]);

    $component = Livewire::test(DepartmentSelect::class, ['name' => 'parent_id']);

    $ids = collect($component->get('data'))->pluck('id');

    expect($ids)->toContain($root->id)
        ->and($ids)->not()->toContain($child->id);
});

it('searches root departments by name', function () {
    Department::factory()->create(['name' => 'Engineering']);
    Department::factory()->create(['name' => 'Marketing']);

    $component = Livewire::test(DepartmentSelect::class, ['name' => 'parent_id'])
        ->call('searchBuilder', 'eng');

    expect($component->get('data'))->toHaveCount(1)
        ->and($component->get('data.0.name'))->toBe('Engineering');
});

it('preloads the selected parent even when outside the option limit', function () {
    Department::factory()->count(25)->create();
    $selected = Department::factory()->create(['name' => 'Zz Last']);

    $component = Livewire::test(DepartmentSelect::class, [
        'name' => 'parent_id',
        'value' => $selected->id,
    ]);

    expect(collect($component->get('data'))->pluck('id'))->toContain($selected->id);
});

/*
 * Tom Select copies the native <select>'s class attribute onto the wrapper it
 * builds (.ts-wrapper). A "hidden" utility on the select therefore hides the
 * whole control, leaving an invisible but focusable field.
 */
it('does not put a hiding utility class on the native select', function () {
    $html = Livewire::test(DepartmentSelect::class, ['name' => 'parent_id'])->html();

    preg_match('/<select[^>]*\sclass="([^"]*)"/', $html, $matches);

    $classes = preg_split('/\s+/', trim($matches[1] ?? ''), -1, PREG_SPLIT_NO_EMPTY);

    expect($classes)->not->toContain('hidden');
});

it('offers a remove button so a single selection can be cleared', function () {
    $component = Livewire::test(DepartmentSelect::class, ['name' => 'parent_id']);

    expect($component->get('is_remove_button'))->toBeTrue();
});

it('disables the control with a placeholder when no departments exist yet', function () {
    $component = Livewire::test(DepartmentSelect::class, ['name' => 'parent_id']);

    expect($component->get('disabled'))->toBeTrue()
        ->and($component->get('placeholder'))->toBe('No departments available.');
});
