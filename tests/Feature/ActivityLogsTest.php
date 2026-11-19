<?php

use App\Livewire\ActivityLogs;
use App\Models\ActivityLog;
use App\Models\User;
use Livewire\Livewire;

test('activity logs page can be rendered', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->get(route('activity-logs'))
        ->assertOk()
        ->assertSee('Activity Logs');
});

test('activity logs component can paginate and change per page', function () {
    $user = User::factory()->create();
    $this->actingAs($user);

    // Create 15 activity logs
    ActivityLog::factory()->count(15)->create([
        'user_id' => $user->id,
        'action' => 'TEST_ACTION',
    ]);

    Livewire::test(ActivityLogs::class)
        ->assertSet('perPage', 10)
        ->assertViewHas('logs', fn ($logs) => count($logs) === 10)
        ->set('perPage', 25)
        ->assertSet('perPage', 25)
        ->assertViewHas('logs', fn ($logs) => count($logs) === 15);
});

test('activity logs can be searched', function () {
    $user = User::factory()->create();
    $this->actingAs($user);

    ActivityLog::factory()->create([
        'user_id' => $user->id,
        'action' => 'LOGIN_SUCCESS',
        'description' => 'User logged in successfully',
    ]);

    ActivityLog::factory()->create([
        'user_id' => $user->id,
        'action' => 'LOGOUT',
        'description' => 'User logged out',
    ]);

    Livewire::test(ActivityLogs::class)
        ->set('search', 'LOGIN_SUCCESS')
        ->assertSee('LOGIN_SUCCESS')
        ->assertDontSee('LOGOUT');
});
