<?php

use App\Livewire\Dashboard;
use App\Models\ActivityLog;
use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Livewire\Livewire;
use Spatie\Permission\PermissionRegistrar;

test('dashboard renders analytics and respects date range filter', function () {
    $user = actingAsAdmin();

    ActivityLog::create([
        'causer_type' => $user::class,
        'causer_id' => $user->id,
        'action' => 'test-action',
        'description' => 'Test activity description',
    ]);

    Livewire::test(Dashboard::class)
        ->set('dateRange', '7')
        ->assertSet('dateRange', '7')
        ->assertSee('test-action')
        ->assertSee('Total Users');
});

test('dashboard can export analytics report csv', function () {
    $user = actingAsAdmin();

    $response = Livewire::test(Dashboard::class)
        ->set('dateRange', '30')
        ->call('exportReport');

    $response->assertFileDownloaded();
});

test('dashboard can export analytics report as excel and pdf', function (string $format, string $extension) {
    actingAsAdmin();

    Livewire::test(Dashboard::class)
        ->set('dateRange', '30')
        ->call('exportReport', $format)
        ->assertFileDownloaded('analytics-report-'.now()->format('Y-m-d').'.'.$extension);
})->with([
    'excel' => ['xlsx', 'xlsx'],
    'pdf' => ['pdf', 'pdf'],
]);

test('exporting the analytics report requires the export permission', function () {
    $user = User::factory()->create();
    $role = Role::firstOrCreate(['name' => 'Viewer', 'guard_name' => 'web']);

    app()[PermissionRegistrar::class]->forgetCachedPermissions();
    $role->syncPermissions([Permission::firstOrCreate(['name' => 'view-users', 'guard_name' => 'web'])]);
    $user->assignRole($role);
    $user->refresh();

    Auth::guard('web')->setUser($user);
    Auth::shouldUse('web');
    Livewire::actingAs($user);

    expect($user->can('export-reports'))->toBeFalse();

    Livewire::test(Dashboard::class)
        ->call('exportReport')
        ->assertForbidden();
});
