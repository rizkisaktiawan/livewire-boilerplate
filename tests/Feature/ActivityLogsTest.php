<?php

use App\Livewire\ActivityLogs;
use App\Models\ActivityLog;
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
