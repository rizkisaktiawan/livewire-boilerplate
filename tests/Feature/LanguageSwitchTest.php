<?php

use App\Models\Setting;
use App\Models\User;

test('a guest can switch the locale from the welcome page', function () {
    $this->from(route('home'))
        ->get(route('locale.switch', 'id'))
        ->assertRedirect(route('home'))
        ->assertSessionHas('locale', 'id');

    $this->get(route('home'))
        ->assertOk()
        ->assertSee('Bangun Aplikasi Skala Perusahaan');

    $this->get(route('locale.switch', 'en'))->assertRedirect(route('home'));

    $this->get(route('home'))
        ->assertOk()
        ->assertSee('Ship Enterprise Apps');
});

test('the locale switch button points at the other language', function () {
    $this->get(route('home'))
        ->assertOk()
        ->assertSee(route('locale.switch', 'id'));

    $this->withSession(['locale' => 'id'])
        ->get(route('home'))
        ->assertOk()
        ->assertSee(route('locale.switch', 'en'));
});

test('an authenticated user locale choice is persisted to settings', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->from(route('dashboard'))
        ->get(route('locale.switch', 'id'))
        ->assertRedirect(route('dashboard'));

    expect(Setting::get('locale'))->toBe('id');
});

test('the settings locale is used when the session has no choice', function () {
    Setting::setMany(['locale' => 'id']);

    $this->get(route('home'))
        ->assertOk()
        ->assertSee('Bangun Aplikasi Skala Perusahaan');
});
