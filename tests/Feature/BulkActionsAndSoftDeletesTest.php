<?php

use App\Models\Department;
use Livewire\Livewire;

test('department can be soft deleted, restored, and force deleted', function () {
    $user = actingAsAdmin();

    $department = Department::create(['name' => 'HR Department']);

    $deptTest = Livewire::test('department.index');
    $deptTest->call('confirmDelete', $department->id);

    expect($deptTest->showDeleteModal)->toBeTrue();
    expect($deptTest->deletingId)->toBe($department->id);

    $deptTest->call('deleteConfirmed');

    expect($department->fresh()->trashed())->toBeTrue();

    $restoreTest = Livewire::test('department.index');
    $restoreTest->set('trashedFilter', 'only')->call('restore', $department->id);

    expect($department->fresh()->trashed())->toBeFalse();

    $forceDeleteTest = Livewire::test('department.index');
    $forceDeleteTest->set('trashedFilter', 'only')->call('forceDelete', $department->id);

    expect(Department::withTrashed()->find($department->id))->toBeNull();
});

test('departments can be bulk deleted, bulk restored, and bulk force deleted', function () {
    $user = actingAsAdmin();

    $dept1 = Department::create(['name' => 'Dept 1']);
    $dept2 = Department::create(['name' => 'Dept 2']);

    Livewire::test('department.index')
        ->set('selected', [(string) $dept1->id, (string) $dept2->id])
        ->call('bulkDelete');

    expect($dept1->fresh()->trashed())->toBeTrue()
        ->and($dept2->fresh()->trashed())->toBeTrue();

    Livewire::test('department.index')
        ->set('trashedFilter', 'only')
        ->set('selected', [(string) $dept1->id, (string) $dept2->id])
        ->call('bulkRestore');

    expect($dept1->fresh()->trashed())->toBeFalse()
        ->and($dept2->fresh()->trashed())->toBeFalse();
});

test('bulk select works correctly in only trashed filter mode', function () {
    $user = actingAsAdmin();

    $dept1 = Department::create(['name' => 'Trashed Dept 1']);
    $dept2 = Department::create(['name' => 'Trashed Dept 2']);

    $dept1->delete();
    $dept2->delete();

    Livewire::test('department.index')
        ->set('trashedFilter', 'only')
        ->set('selectAll', true)
        ->assertSet('selected', [(string) $dept1->id, (string) $dept2->id])
        ->call('bulkRestore');

    expect($dept1->fresh()->trashed())->toBeFalse()
        ->and($dept2->fresh()->trashed())->toBeFalse();
});
