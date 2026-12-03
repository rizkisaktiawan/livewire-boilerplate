<?php

use App\Livewire\Settings\Application;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;

test('application settings page can be rendered by an admin', function () {
    actingAsAdmin();

    $this->get(route('settings.application'))
        ->assertOk()
        ->assertSee('Application name')
        ->assertSee('Timezone');
});

test('application settings page is forbidden without permission', function () {
    // Tests\TestCase::actingAs() force-assigns the Admin role, so log in directly.
    $user = User::factory()->create();
    Auth::guard('web')->setUser($user);
    Auth::shouldUse('web');

    $this->get(route('settings.application'))->assertForbidden();
});

test('application settings are persisted and applied to the app config', function () {
    actingAsAdmin();

    Livewire::test(Application::class)
        ->set('appName', 'Acme Portal')
        ->set('timezone', 'Asia/Jakarta')
        ->set('locale', 'id')
        ->set('companyName', 'Acme Corp')
        ->call('save')
        ->assertHasNoErrors();

    expect(Setting::get('app_name'))->toBe('Acme Portal')
        ->and(Setting::get('timezone'))->toBe('Asia/Jakarta')
        ->and(Setting::get('company_name'))->toBe('Acme Corp');

    $this->get(route('home'))->assertOk();

    expect(config('app.name'))->toBe('Acme Portal')
        ->and(config('app.timezone'))->toBe('Asia/Jakarta');
});

test('an uploaded logo is stored and can be removed', function () {
    Storage::fake('public');
    actingAsAdmin();

    Livewire::test(Application::class)
        ->set('logo', UploadedFile::fake()->image('logo.png'))
        ->call('save')
        ->assertHasNoErrors();

    $logoPath = Setting::get('logo_path');

    expect($logoPath)->not->toBeNull();
    Storage::disk('public')->assertExists($logoPath);

    Livewire::test(Application::class)
        ->call('removeLogo')
        ->assertHasNoErrors();

    expect(Setting::get('logo_path'))->toBeNull();
    Storage::disk('public')->assertMissing($logoPath);
});

test('the logo upload is validated', function () {
    actingAsAdmin();

    Livewire::test(Application::class)
        ->set('logo', UploadedFile::fake()->create('document.pdf', 10))
        ->call('save')
        ->assertHasErrors(['logo']);
});
