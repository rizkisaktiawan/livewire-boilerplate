<?php

use App\Livewire\ActivityLogs;
use App\Models\ActivityLog;
use App\Models\Department;
use App\Models\User;
use Livewire\Livewire;

test('activity logs page can be rendered', function () {
    $user = actingAsAdmin();

    $this->get(route('activity-logs'))
        ->assertOk()
        ->assertSee('Activity Logs');
});

test('activity logs component can paginate and change per page', function () {
    $user = actingAsAdmin();
    ActivityLog::query()->delete();

    // Create 15 activity logs
    ActivityLog::factory()->count(15)->create([
        'causer_id' => $user->id,
        'causer_type' => User::class,
        'properties' => [
            'action' => 'TEST_ACTION',
            'ip_address' => '127.0.0.1',
        ],
    ]);

    Livewire::test(ActivityLogs::class)
        ->assertSet('perPage', 10)
        ->assertViewHas('logs', fn ($logs) => count($logs) === 10)
        ->set('perPage', 25)
        ->assertSet('perPage', 25)
        ->assertViewHas('logs', fn ($logs) => count($logs) === 15);
});

test('activity logs can be searched', function () {
    $user = actingAsAdmin();
    ActivityLog::query()->delete();

    $log1 = ActivityLog::factory()->create([
        'causer_id' => $user->id,
        'causer_type' => User::class,
        'action' => 'LOGIN_SUCCESS',
        'ip_address' => '127.0.0.1',
        'description' => 'User logged in successfully',
    ]);

    $log2 = ActivityLog::factory()->create([
        'causer_id' => $user->id,
        'causer_type' => User::class,
        'action' => 'LOGOUT',
        'ip_address' => '127.0.0.1',
        'description' => 'User logged out',
    ]);

    expect(ActivityLog::count())->toBe(2);

    Livewire::test(ActivityLogs::class)
        ->set('search', 'LOGIN_SUCCESS')
        ->assertSee('LOGIN_SUCCESS')
        ->assertDontSee('LOGOUT');
});

test('activity logs can be filtered by user, model and date', function () {
    $admin = actingAsAdmin();
    ActivityLog::query()->delete();

    $other = User::factory()->create();

    ActivityLog::factory()->create([
        'causer_id' => $admin->id,
        'causer_type' => User::class,
        'subject_type' => User::class,
        'action' => 'ADMIN_ACTION',
        'description' => 'Admin action',
        'created_at' => now()->subDays(3),
    ]);

    ActivityLog::factory()->create([
        'causer_id' => $other->id,
        'causer_type' => User::class,
        'subject_type' => Department::class,
        'action' => 'OTHER_ACTION',
        'description' => 'Other action',
        'created_at' => now(),
    ]);

    Livewire::test(ActivityLogs::class)
        ->set('filterUser', $admin->id)
        ->assertSee('ADMIN_ACTION')
        ->assertDontSee('OTHER_ACTION');

    Livewire::test(ActivityLogs::class)
        ->set('filterModel', Department::class)
        ->assertSee('OTHER_ACTION')
        ->assertDontSee('ADMIN_ACTION');

    Livewire::test(ActivityLogs::class)
        ->set('filterDateFrom', now()->subDay()->toDateString())
        ->assertSee('OTHER_ACTION')
        ->assertDontSee('ADMIN_ACTION');

    Livewire::test(ActivityLogs::class)
        ->set('filterDateTo', now()->subDay()->toDateString())
        ->assertSee('ADMIN_ACTION')
        ->assertDontSee('OTHER_ACTION');
});

test('quick date range presets set the filters and reset clears them', function () {
    actingAsAdmin();

    Livewire::test(ActivityLogs::class)
        ->call('setDateRange', '7d')
        ->assertSet('filterDateFrom', now()->subDays(7)->toDateString())
        ->assertSet('filterDateTo', now()->toDateString())
        ->assertViewHas('dateRangePreset', '7d')
        ->call('clearFilters')
        ->assertSet('filterDateFrom', '')
        ->assertSet('filterDateTo', '')
        ->assertViewHas('activeFilterCount', 0)
        ->assertViewHas('dateRangePreset', 'all');
});

test('activity log details modal shows attribute changes and properties readably', function () {
    $user = actingAsAdmin();

    $log = ActivityLog::factory()->create([
        'causer_id' => $user->id,
        'causer_type' => User::class,
        'action' => 'UPDATE_USER',
        'event' => 'updated',
        'description' => 'User updated',
        'attribute_changes' => [
            'attributes' => ['name' => 'New Name', 'is_active' => true],
            'old' => ['name' => 'Old Name', 'is_active' => false],
        ],
        'properties' => ['reason' => 'sync'],
    ]);

    Livewire::test(ActivityLogs::class)
        ->call('showDetails', $log->id)
        ->assertSet('showLogModal', true)
        ->assertSee('UPDATE_USER')
        ->assertSee('Old Name')
        ->assertSee('New Name')
        ->assertSee('is_active')
        ->assertSee('reason')
        ->assertSee('sync');
});

test('activity logs can be exported to csv, excel, and pdf', function (string $format, string $extension) {
    actingAsAdmin();
    ActivityLog::factory()->create();

    Livewire::test(ActivityLogs::class)
        ->call('exportLogs', $format)
        ->assertFileDownloaded('activity-logs-'.date('Y-m-d').'.'.$extension);

    expect(ActivityLog::where('action', 'EXPORT_ACTIVITY_LOGS')->exists())->toBeTrue();
})->with([
    'csv' => ['csv', 'csv'],
    'excel' => ['xlsx', 'xlsx'],
    'pdf' => ['pdf', 'pdf'],
]);
