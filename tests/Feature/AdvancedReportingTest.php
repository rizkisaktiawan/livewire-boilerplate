<?php

use App\Livewire\Dashboard;
use App\Models\ActivityLog;
use Livewire\Livewire;

test('dashboard renders analytics and respects date range filter', function () {
    $user = actingAsAdmin();

    ActivityLog::create([
        'user_id' => $user->id,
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
