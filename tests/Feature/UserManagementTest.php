<?php

use App\Livewire\Department\Index as DepartmentIndex;
use App\Livewire\Role\Index as RoleIndex;
use App\Livewire\User\Index as UserIndex;
use App\Models\Department;
use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use Livewire\Livewire;

test('users page can be rendered', function () {
    $user = actingAsAdmin();

    $this->get(route('users.index'))
        ->assertOk()
        ->assertSee('Users');
});

test('roles page can be rendered', function () {
    $user = actingAsAdmin();

    $this->get(route('roles.index'))
        ->assertOk()
        ->assertSee('Roles');
});

test('departments page can be rendered', function () {
    $user = actingAsAdmin();

    $this->get(route('departments.index'))
        ->assertOk()
        ->assertSee('Departments');
});

test('department component can manage departments', function () {
    $user = actingAsAdmin();

    Livewire::test(DepartmentIndex::class)
        ->set('name', 'Engineering')
        ->set('description', 'Software and Infrastructure')
        ->call('save');

    expect(Department::where('name', 'Engineering')->exists())->toBeTrue();
});

test('role component can manage roles and assign permissions', function () {
    $user = actingAsAdmin();

    $perm = Permission::firstOrCreate(['name' => 'view-users']);

    Livewire::test(RoleIndex::class)
        ->set('name', 'Manager')
        ->set('description', 'Manager role')
        ->set('selectedPermissions', [$perm->name])
        ->call('save');

    $role = Role::where('name', 'Manager')->first();
    expect($role)->not->toBeNull();
    expect($role->hasPermissionTo('view-users'))->toBeTrue();
});

test('role component requires at least one permission', function () {
    $user = actingAsAdmin();

    $component = Livewire::test(RoleIndex::class)
        ->set('name', 'Empty Role')
        ->set('description', 'Role without permissions')
        ->set('selectedPermissions', [])
        ->call('save');

    $component->assertHasErrors('selectedPermissions')
        ->assertSee('A role must have at least one permission assigned');

    expect(Role::where('name', 'Empty Role')->doesntExist())->toBeTrue();
});

test('user component can manage users', function () {
    $user = actingAsAdmin();

    $dept = Department::factory()->create();
    $role = Role::factory()->create();

    Livewire::test(UserIndex::class)
        ->set('name', 'John Doe')
        ->set('email', 'john@example.com')
        ->set('department_id', $dept->id)
        ->set('role_id', $role->id)
        ->call('save');

    expect(User::where('email', 'john@example.com')->exists())->toBeTrue();
});

test('users can be exported to csv', function () {
    $user = actingAsAdmin();

    Livewire::test(UserIndex::class)
        ->call('exportUsers')
        ->assertFileDownloaded();
});
