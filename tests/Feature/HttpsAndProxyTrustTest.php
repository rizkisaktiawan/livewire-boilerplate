<?php

use App\Providers\AppServiceProvider;
use Illuminate\Http\Middleware\TrustProxies;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\URL;

afterEach(function () {
    TrustProxies::flushState();
});

test('https is not forced outside production by default', function () {
    expect(config('app.force_https'))->toBeFalse();

    (new AppServiceProvider(app()))->boot();

    expect(URL::to('/dashboard'))->toStartWith('http://');
});

test('https is forced when app.force_https is enabled', function () {
    config(['app.force_https' => true]);

    (new AppServiceProvider(app()))->boot();

    expect(URL::to('/dashboard'))->toStartWith('https://');
});

test('trusted proxies are read from the trusted_proxies configuration value', function () {
    $original = config('app.trusted_proxies');

    config(['app.trusted_proxies' => '10.0.0.1, 10.0.0.2']);
    expect(AppServiceProvider::trustedProxies())->toBe(['10.0.0.1', '10.0.0.2']);

    config(['app.trusted_proxies' => '*']);
    expect(AppServiceProvider::trustedProxies())->toBe('*');

    config(['app.trusted_proxies' => '']);
    expect(AppServiceProvider::trustedProxies())->toBeNull();

    config(['app.trusted_proxies' => $original]);
});

test('the configured proxies are applied to the trust proxies middleware', function () {
    $property = new ReflectionProperty(TrustProxies::class, 'alwaysTrustProxies');
    $property->setAccessible(true);

    $original = config('app.trusted_proxies');

    config(['app.trusted_proxies' => '10.0.0.1, 10.0.0.2']);
    AppServiceProvider::configureTrustedProxies();

    expect($property->getValue())->toBe(['10.0.0.1', '10.0.0.2']);

    config(['app.trusted_proxies' => $original]);
});

test('the client ip is resolved from the forwarded header of a trusted proxy', function () {
    Route::get('/__proxy-probe', fn (Request $request) => $request->ip());

    $original = config('app.trusted_proxies');

    config(['app.trusted_proxies' => '10.0.0.1']);
    AppServiceProvider::configureTrustedProxies();

    $this->withServerVariables(['REMOTE_ADDR' => '10.0.0.1'])
        ->withHeaders(['X-Forwarded-For' => '203.0.113.9'])
        ->get('/__proxy-probe')
        ->assertSee('203.0.113.9');

    config(['app.trusted_proxies' => $original]);
});
