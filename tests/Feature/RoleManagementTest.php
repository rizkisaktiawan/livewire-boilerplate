<?php

use App\Livewire\Role\Index as RoleIndex;
use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use Livewire\Livewire;
use Spatie\Permission\PermissionRegistrar;

function actingWithRolePermissions(string ...$permissions): User
{
    $user = User::factory()->create();
    $role = Role::firstOrCreate(['name' => 'Limited', 'guard_name' => 'web']);

    app()[PermissionRegistrar::class]->forgetCachedPermissions();
    $role->syncPermissions($permissions);
    $user->assignRole($role);
    $user->refresh();

    Livewire::actingAs($user);

    return $user;
}

test('role detail modal shows the role permissions grouped by module', function () {
    actingAsAdmin();

    $role = Role::factory()->create(['name' => 'Auditor', 'description' => 'Read only auditor']);
    $role->syncPermissions(['view-users', 'create-users']);

    Livewire::test(RoleIndex::class)
        ->call('openViewModal', $role->id)
        ->assertSet('showViewModal', true)
        ->assertSet('viewingId', $role->id)
        ->assertSee('Role Details')
        ->assertSee('Auditor')
        ->assertSee('Read only auditor')
        ->assertViewHas('viewingMatrix', fn (array $matrix) => $matrix['actions'] === ['view', 'create']
            && $matrix['modules'] === ['users' => ['view', 'create']]);
});

test('role detail modal can be opened with the view permission only', function () {
    $role = Role::factory()->create(['name' => 'Auditor']);
    $role->syncPermissions(['view-users']);

    actingWithRolePermissions('view-roles');

    Livewire::test(RoleIndex::class)
        ->call('openViewModal', $role->id)
        ->assertSet('showViewModal', true)
        ->assertSet('viewingId', $role->id);
});

test('roles page is forbidden without the view permission', function () {
    actingWithRolePermissions('view-users');

    Livewire::test(RoleIndex::class)->assertForbidden();
});

test('roles table shows a full access badge for roles with every permission', function () {
    actingAsAdmin();

    Livewire::test(RoleIndex::class)
        ->assertSee('Full Access ('.Permission::count().' permissions)');
});

test('roles table truncates long permission lists with a more badge', function () {
    actingAsAdmin();

    $role = Role::factory()->create(['name' => 'Operator']);
    $role->syncPermissions([
        'view-users',
        'create-users',
        'edit-users',
        'delete-users',
        'view-roles',
        'create-roles',
    ]);

    Livewire::test(RoleIndex::class)
        ->assertSee('+2 more');
});
