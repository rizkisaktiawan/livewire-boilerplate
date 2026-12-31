<?php

use App\Actions\Reports\BuildDashboardReport;
use App\Models\ActivityLog;
use App\Models\User;

test('guests are redirected to the login page', function () {
    $response = $this->get(route('dashboard'));
    $response->assertRedirect(route('login'));
});

test('authenticated users can visit the dashboard', function () {
    $user = User::factory()->create();
    $this->actingAs($user);

    $response = $this->get(route('dashboard'));
    $response->assertOk();
});

test('the dashboard renders the configured widgets and a breadcrumb', function () {
    $this->actingAs(User::factory()->create());

    config(['dashboard.widgets' => ['dashboard.widgets.system-status']]);

    $this->get(route('dashboard'))
        ->assertOk()
        ->assertSee('System Status: Operational')
        ->assertSee('data-flux-breadcrumbs', false);
});

test('the dashboard report counts active users and daily activity within the range', function () {
    activity()->disableLogging();

    $before = app(BuildDashboardReport::class)->handle(7);

    User::factory()->count(2)->create(['is_active' => true]);
    $causer = User::factory()->create(['is_active' => false]);
    ActivityLog::factory()->count(3)->create(['created_at' => now()->subDay(), 'causer_id' => $causer->id]);
    ActivityLog::factory()->create(['created_at' => now()->subDays(20), 'causer_id' => $causer->id]);

    $report = app(BuildDashboardReport::class)->handle(7);

    expect($report['activeUsersCount'])->toBe(2)
        ->and($report['activityChart']->sum('count') - $before['activityChart']->sum('count'))->toBe(3)
        ->and($report['totalActivityLogs'] - $before['totalActivityLogs'])->toBe(3);
});

test('the dashboard shows metric context and the activity trend tab', function () {
    $this->actingAs(User::factory()->create(['is_active' => true]));

    $this->get(route('dashboard'))
        ->assertOk()
        ->assertSee('Activity Overview')
        ->assertSee('Activity Log')
        ->assertSee('1 active')
        ->assertSee('User Registrations');
});

test('the chart series zero-fills days and aggregates long ranges by month', function () {
    activity()->disableLogging();

    $report = app(BuildDashboardReport::class);

    User::factory()->create();

    $weekly = $report->handle(7)['chartData'];

    expect($weekly)->toHaveCount(7)
        ->and($weekly->sum('count'))->toBe(1)
        ->and($weekly->last()['date'])->toBe(now()->format('Y-m-d'));

    User::factory()->create(['created_at' => now()->subMonths(2)->startOfMonth()]);

    $monthly = $report->handle(3650)['chartData'];

    expect($monthly)->toHaveCount(3)
        ->and($monthly->sum('count'))->toBe(2)
        ->and($monthly->every(fn (array $point): bool => str_ends_with($point['date'], '-01')))->toBeTrue();
});

test('the date range filters dashboard metrics', function () {
    activity()->disableLogging();

    $report = app(BuildDashboardReport::class);
    $before7 = $report->handle(7)['totalActivityLogs'];
    $before30 = $report->handle(30)['totalActivityLogs'];

    $causer = User::factory()->create();
    ActivityLog::factory()->create(['created_at' => now()->subDay(), 'causer_id' => $causer->id]);
    ActivityLog::factory()->create(['created_at' => now()->subDays(20), 'causer_id' => $causer->id]);

    expect($report->handle(7)['totalActivityLogs'] - $before7)->toBe(1)
        ->and($report->handle(30)['totalActivityLogs'] - $before30)->toBe(2);
});
