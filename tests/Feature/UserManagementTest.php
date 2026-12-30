<?php

use App\Actions\Users\ImportUsers;
use App\Livewire\Department\Index as DepartmentIndex;
use App\Livewire\Role\Index as RoleIndex;
use App\Livewire\User\Index as UserIndex;
use App\Models\BusinessUnit;
use App\Models\Department;
use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Auth;
use Livewire\Livewire;
use Spatie\Permission\PermissionRegistrar;

function actingWithUserPermissions(string ...$permissions): User
{
    $user = User::factory()->create();
    $role = Role::firstOrCreate(['name' => 'Limited', 'guard_name' => 'web']);

    app()[PermissionRegistrar::class]->forgetCachedPermissions();
    $role->syncPermissions($permissions);
    $user->assignRole($role);
    $user->refresh();

    Auth::guard('web')->setUser($user);
    Auth::shouldUse('web');
    Livewire::actingAs($user);

    return $user;
}

function csvUpload(string $contents): UploadedFile
{
    return UploadedFile::fake()->createWithContent('users.csv', $contents);
}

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

test('user component can assign a business unit when inviting and editing', function () {
    actingAsAdmin();

    $unit = BusinessUnit::factory()->create();
    $otherUnit = BusinessUnit::factory()->create();

    Livewire::test(UserIndex::class)
        ->set('name', 'Jane Doe')
        ->set('email', 'jane@example.com')
        ->set('business_unit_id', $unit->id)
        ->call('save')
        ->assertHasNoErrors();

    $user = User::where('email', 'jane@example.com')->firstOrFail();
    expect($user->business_unit_id)->toBe($unit->id);

    Livewire::test(UserIndex::class)
        ->call('openModal', $user->id)
        ->assertSee('Business Unit')
        ->assertSet('business_unit_id', $unit->id)
        ->set('business_unit_id', $otherUnit->id)
        ->call('save')
        ->assertHasNoErrors();

    expect($user->fresh()->business_unit_id)->toBe($otherUnit->id);
});

test('user component can clear the business unit', function () {
    actingAsAdmin();

    $unit = BusinessUnit::factory()->create();
    $user = User::factory()->create(['business_unit_id' => $unit->id]);

    Livewire::test(UserIndex::class)
        ->call('openModal', $user->id)
        ->set('business_unit_id', '')
        ->call('save')
        ->assertHasNoErrors();

    expect($user->fresh()->business_unit_id)->toBeNull();
});

test('delete confirmation modal shows the user-specific description', function () {
    actingAsAdmin();

    Livewire::test(UserIndex::class)
        ->assertSee('This user will be moved to the Trash Bin and can be restored later.')
        ->assertDontSee('The role will be moved to the Trash Bin')
        ->assertDontSee("__('");
});

test('users table shows account status and email verification', function () {
    actingAsAdmin();

    User::factory()->create(['is_active' => true, 'email_verified_at' => now()]);
    User::factory()->create(['is_active' => false, 'email_verified_at' => null]);

    Livewire::test(UserIndex::class)
        ->assertSee('Active')
        ->assertSee('Inactive')
        ->assertSee('Verified')
        ->assertSee('Unverified');
});

test('a deletable role can be moved to the trash bin', function () {
    actingAsAdmin();

    $role = Role::factory()->create();

    Livewire::test(RoleIndex::class)
        ->call('confirmDelete', $role->id)
        ->assertSet('showDeleteModal', true)
        ->call('deleteConfirmed');

    expect($role->fresh()->trashed())->toBeTrue();
});

test('delete confirmation is not opened when the action is not allowed', function () {
    $admin = actingAsAdmin();

    Livewire::test(UserIndex::class)
        ->call('confirmDelete', $admin->id)
        ->assertSet('showDeleteModal', false);

    $role = Role::firstOrNew(['name' => 'Admin', 'guard_name' => 'web']);
    if (! $role->exists) {
        $role->save();
    }

    Livewire::test(RoleIndex::class)
        ->call('confirmDelete', $role->id)
        ->assertSet('showDeleteModal', false);

    $assignedRole = Role::factory()->create();
    User::factory()->create()->assignRole($assignedRole);

    Livewire::test(RoleIndex::class)
        ->call('confirmDelete', $assignedRole->id)
        ->assertSet('showDeleteModal', false);
});

test('users can be exported to csv', function () {
    $user = actingAsAdmin();

    Livewire::test(UserIndex::class)
        ->call('exportUsers')
        ->assertFileDownloaded();
});

test('users can be exported to excel and pdf', function (string $format, string $extension) {
    actingAsAdmin();

    Livewire::test(UserIndex::class)
        ->call('exportUsers', $format)
        ->assertFileDownloaded('users-'.date('Y-m-d').'.'.$extension);
})->with([
    'excel' => ['xlsx', 'xlsx'],
    'pdf' => ['pdf', 'pdf'],
]);

test('editing a user is forbidden without the edit permission', function () {
    actingWithUserPermissions('view-users');

    $target = User::factory()->create();

    Livewire::test(UserIndex::class)
        ->call('openModal', $target->id)
        ->assertForbidden();
});

test('importing users can not overwrite an existing account without edit permission', function () {
    actingWithUserPermissions('view-users', 'create-users');

    $existing = User::factory()->create(['name' => 'Original', 'email' => 'existing@example.com']);

    Livewire::test(UserIndex::class)
        ->set('csvFile', csvUpload("name,email\nOverwritten,existing@example.com\n"))
        ->call('importUsers');

    expect($existing->refresh()->name)->toBe('Original');
});

test('importing users can not create a department without department permission', function () {
    actingWithUserPermissions('view-users', 'create-users');

    Livewire::test(UserIndex::class)
        ->set('csvFile', csvUpload("name,email,department\nJane,jane@example.com,New Unit\n"))
        ->call('importUsers');

    expect(Department::where('name', 'New Unit')->exists())->toBeFalse()
        ->and(User::where('email', 'jane@example.com')->exists())->toBeFalse();
});

test('importing users creates accounts and reuses existing departments', function () {
    actingWithUserPermissions('view-users', 'create-users', 'create-departments');

    $department = Department::factory()->create(['name' => 'Engineering']);

    Livewire::test(UserIndex::class)
        ->set('csvFile', csvUpload("name,email,department\nJane,jane@example.com,Engineering\n"))
        ->call('importUsers');

    expect(User::where('email', 'jane@example.com')->first()?->department_id)->toBe($department->id)
        ->and(Department::where('name', 'Engineering')->count())->toBe(1);
});

test('importing users reports the failing row number and reason', function () {
    actingWithUserPermissions('view-users', 'create-users');

    $path = tempnam(sys_get_temp_dir(), 'users');
    file_put_contents($path, "name,email\nJane,jane@example.com\nBad,bad-email\n");

    $result = app(ImportUsers::class)->handle($path);

    unlink($path);

    expect($result['imported'])->toBe(1)
        ->and($result['errors'])->toHaveCount(1)
        ->and($result['errors'][0])->toContain('Row 3')
        ->and($result['errors'][0])->toContain('not a valid email address');
});

test('bulk delete skips authenticated user and flashes error', function () {
    $admin = actingAsAdmin();
    $otherUser = User::factory()->create();

    Livewire::test(UserIndex::class)
        ->set('selected', [(string) $admin->id, (string) $otherUser->id])
        ->call('bulkDelete');

    expect($admin->fresh()->trashed())->toBeFalse()
        ->and($otherUser->fresh()->trashed())->toBeTrue();
});
