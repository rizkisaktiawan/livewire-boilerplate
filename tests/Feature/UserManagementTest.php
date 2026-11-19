<?php

use App\Livewire\Department\Index as DepartmentIndex;
use App\Livewire\Role\Index as RoleIndex;
use App\Livewire\User\Index as UserIndex;
use App\Models\Department;
use App\Models\Role;
use App\Models\User;
use Livewire\Livewire;
use Spatie\Permission\Models\Permission;

test('users page can be rendered', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->get(route('users.index'))
        ->assertOk()
        ->assertSee('Users');
});

test('roles page can be rendered', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->get(route('roles.index'))
        ->assertOk()
        ->assertSee('Roles');
});

test('departments page can be rendered', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->get(route('departments.index'))
        ->assertOk()
        ->assertSee('Departments');
});

test('department component can manage departments', function () {
    $user = User::factory()->create();
    $this->actingAs($user);

    Livewire::test(DepartmentIndex::class)
        ->set('name', 'Engineering')
        ->set('description', 'Software and Infrastructure')
        ->call('save');

    expect(Department::where('name', 'Engineering')->exists())->toBeTrue();
});

test('role component can manage roles and assign permissions', function () {
    $user = User::factory()->create();
    $this->actingAs($user);

    $perm = Permission::create(['name' => 'view-users']);

    Livewire::test(RoleIndex::class)
        ->set('name', 'Manager')
        ->set('description', 'Manager role')
        ->set('selectedPermissions', [$perm->name])
        ->call('save');

    $role = Role::where('name', 'Manager')->first();
    expect($role)->not->toBeNull();
    expect($role->hasPermissionTo('view-users'))->toBeTrue();
});

test('user component can manage users', function () {
    $user = User::factory()->create();
    $this->actingAs($user);

    $dept = Department::factory()->create();
    $role = Role::factory()->create();

    Livewire::test(UserIndex::class)
        ->set('name', 'John Doe')
        ->set('email', 'john@example.com')
        ->set('password', 'password123')
        ->set('department_id', $dept->id)
        ->set('role_id', $role->id)
        ->call('save');

    expect(User::where('email', 'john@example.com')->exists())->toBeTrue();
});
