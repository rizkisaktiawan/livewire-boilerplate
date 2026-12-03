<?php

use App\Livewire\Department\Index;
use App\Models\Department;
use App\Models\Role;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Livewire\Livewire;
use Spatie\Permission\PermissionRegistrar;

function actingWithPermissions(string ...$permissions): User
{
    $user = User::factory()->create();
    $role = Role::firstOrCreate(['name' => 'Limited', 'guard_name' => 'web']);

    app()[PermissionRegistrar::class]->forgetCachedPermissions();
    $role->syncPermissions($permissions);
    $user->assignRole($role);
    $user->refresh();

    // Tests\TestCase::actingAs() force-assigns the Admin role, which would defeat
    // the point of these tests, so log in through the guard directly.
    Auth::guard('web')->setUser($user);
    Auth::shouldUse('web');
    Livewire::actingAs($user);

    return $user;
}

it('rejects a parent that sits below the department being edited', function () {
    actingAsAdmin();

    $root = Department::factory()->create(['name' => 'Operations']);
    $child = Department::factory()->create(['name' => 'Logistics', 'parent_id' => $root->id]);
    $grandChild = Department::factory()->create(['name' => 'Fleet', 'parent_id' => $child->id]);

    Livewire::test(Index::class)
        ->call('openModal', $root->id)
        ->set('parent_id', $grandChild->id)
        ->call('save')
        ->assertHasErrors('parent_id');

    expect($root->fresh()->parent_id)->toBeNull();
});

it('rejects itself as its own parent', function () {
    actingAsAdmin();

    $dept = Department::factory()->create(['name' => 'Operations']);

    Livewire::test(Index::class)
        ->call('openModal', $dept->id)
        ->set('parent_id', $dept->id)
        ->call('save')
        ->assertHasErrors('parent_id');
});

it('rejects a trashed department as parent', function () {
    actingAsAdmin();

    $trashed = Department::factory()->create(['name' => 'Closed Unit']);
    $trashed->delete();

    Livewire::test(Index::class)
        ->call('openModal')
        ->set('name', 'New Unit')
        ->set('parent_id', $trashed->id)
        ->call('save')
        ->assertHasErrors('parent_id');
});

it('forbids force deleting in bulk without the delete permission', function () {
    $user = actingWithPermissions('view-departments');

    expect($user->can('delete-departments'))->toBeFalse();

    $dept = Department::factory()->create(['name' => 'Operations']);

    Livewire::test(Index::class)
        ->set('selected', [$dept->id])
        ->call('bulkForceDelete')
        ->assertForbidden();

    expect(Department::withTrashed()->find($dept->id))->not->toBeNull();
});

it('forbids restoring in bulk without the delete permission', function () {
    actingWithPermissions('view-departments');

    $dept = Department::factory()->create(['name' => 'Operations']);
    $dept->delete();

    Livewire::test(Index::class)
        ->set('selected', [$dept->id])
        ->call('bulkRestore')
        ->assertForbidden();

    expect($dept->fresh()->trashed())->toBeTrue();
});

it('falls back to a safe page size when the client sends a bogus value', function () {
    actingAsAdmin();

    Department::factory()->count(3)->create();

    $component = Livewire::test(Index::class);

    $component->set('perPage', 0);
    expect($component->get('perPage'))->toBe(10);

    $component->set('perPage', 5000);
    expect($component->get('perPage'))->toBe(10);

    $component->set('perPage', 25);
    expect($component->get('perPage'))->toBe(25);
});

it('shows trashed departments in the tree when the trash filter is active', function () {
    actingAsAdmin();

    $active = Department::factory()->create(['name' => 'Active Root']);
    $trashed = Department::factory()->create(['name' => 'Trashed Root']);
    $trashed->delete();

    Livewire::test(Index::class)
        ->set('isTree', true)
        ->call('setTrashedFilter', 'only')
        ->assertSee('Trashed Root')
        ->assertDontSee('Active Root');
});

it('renders the tree without a query per node', function () {
    actingAsAdmin();

    $root = Department::factory()->create(['name' => 'Operations']);
    Department::factory()->count(3)->create(['parent_id' => $root->id]);

    $component = Livewire::test(Index::class);

    $queries = [];
    DB::listen(function ($query) use (&$queries) {
        if (str_contains($query->sql, 'departments')) {
            $queries[] = $query->sql;
        }
    });

    $component->set('isTree', true);

    expect(count($queries))->toBeLessThanOrEqual(3);
});

it('exposes tree semantics for assistive technology', function () {
    actingAsAdmin();

    $root = Department::factory()->create(['name' => 'Accessible Root']);
    Department::factory()->create(['name' => 'Accessible Child', 'parent_id' => $root->id]);

    $html = Livewire::test(Index::class)
        ->set('isTree', true)
        ->html();

    expect($html)
        ->toContain('role="tree"')
        ->toContain('role="treeitem"')
        ->toContain('aria-level="1"')
        ->toContain('aria-level="2"')
        ->toContain('aria-label="Department hierarchy"');
});

it('finds child departments when searching the tree and keeps their ancestors', function () {
    actingAsAdmin();

    $root = Department::factory()->create(['name' => 'Agronesia']);
    Department::factory()->create(['name' => 'Saripetojo', 'parent_id' => $root->id]);
    Department::factory()->create(['name' => 'Unrelated Unit']);

    $html = Livewire::test(Index::class)
        ->set('isTree', true)
        ->set('search', 'sarip')
        ->html();

    // The match is wrapped in a <mark>, so compare the visible text instead.
    $text = html_entity_decode(strip_tags($html));

    expect($text)->toContain('Saripetojo')
        ->toContain('Agronesia')
        ->not->toContain('Unrelated Unit')
        ->not->toContain('No departments found.');
});

it('pluralises the user count on a tree node', function () {
    actingAsAdmin();

    $dept = Department::factory()->create(['name' => 'Agronesia']);
    User::factory()->create(['department_id' => $dept->id]);

    Livewire::test(Index::class)
        ->set('isTree', true)
        ->assertSee('1 user')
        ->assertDontSee('1 users');
});

it('offers restore and force delete actions on a trashed tree node', function () {
    actingAsAdmin();

    $dept = Department::factory()->create(['name' => 'Closed Unit']);
    $dept->delete();

    Livewire::test(Index::class)
        ->set('isTree', true)
        ->call('setTrashedFilter', 'only')
        ->assertSee('Trashed')
        ->assertSee('confirmRestore', false)
        ->assertSee('confirmForceDelete', false);

    Livewire::test(Index::class)
        ->set('isTree', true)
        ->assertDontSee('confirmRestore', false)
        ->assertDontSee('confirmForceDelete', false);
});

it('does not open the delete confirmation when the department is still in use', function () {
    actingAsAdmin();

    $withUsers = Department::factory()->create(['name' => 'Staffed Unit']);
    User::factory()->create(['department_id' => $withUsers->id]);

    $withChildren = Department::factory()->create(['name' => 'Parent Unit']);
    Department::factory()->create(['name' => 'Child Unit', 'parent_id' => $withChildren->id]);

    Livewire::test(Index::class)
        ->call('confirmDelete', $withUsers->id)
        ->assertSet('showDeleteModal', false);

    Livewire::test(Index::class)
        ->call('confirmDelete', $withChildren->id)
        ->assertSet('showDeleteModal', false);
});

it('does not error when deleting a department that is already in the trash', function () {
    actingAsAdmin();

    $dept = Department::factory()->create(['name' => 'Ghost Unit']);
    $dept->delete();

    Livewire::test(Index::class)
        ->set('deletingId', $dept->id)
        ->call('deleteConfirmed')
        ->assertSet('deletingId', null)
        ->assertSet('showDeleteModal', false);

    expect($dept->fresh()->trashed())->toBeTrue();
});

it('collapses and expands a tree node', function () {
    actingAsAdmin();

    $root = Department::factory()->create(['name' => 'Root Unit']);
    Department::factory()->create(['name' => 'Child Unit', 'parent_id' => $root->id]);

    $component = Livewire::test(Index::class)
        ->set('isTree', true)
        ->call('toggleNode', $root->id)
        ->assertSet('collapsed', [$root->id])
        ->assertDontSee('Child Unit');

    $component->call('toggleNode', $root->id)
        ->assertSet('collapsed', [])
        ->assertSee('Child Unit');
});

it('ignores the collapsed state while a search is active', function () {
    actingAsAdmin();

    $root = Department::factory()->create(['name' => 'Root Unit']);
    Department::factory()->create(['name' => 'Child Unit', 'parent_id' => $root->id]);

    $html = Livewire::test(Index::class)
        ->set('isTree', true)
        ->call('toggleNode', $root->id)
        ->set('search', 'child')
        ->html();

    expect(html_entity_decode(strip_tags($html)))->toContain('Child Unit');
});

it('shows the department totals in the tree header', function () {
    actingAsAdmin();

    $root = Department::factory()->create(['name' => 'Root Unit']);
    Department::factory()->create(['name' => 'Child Unit', 'parent_id' => $root->id]);
    Department::factory()->create(['name' => 'Second Root']);

    Livewire::test(Index::class)
        ->set('isTree', true)
        ->assertSee('3 departments')
        ->assertSee('2 roots');
});
