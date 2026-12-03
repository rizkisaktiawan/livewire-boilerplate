<?php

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
