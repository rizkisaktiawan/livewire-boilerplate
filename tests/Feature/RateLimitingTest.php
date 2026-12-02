<?php

use App\Providers\AppServiceProvider;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;

afterEach(function () {
    RateLimiter::clear('web');
});

it('registers a global web rate limiter', function () {
    $callback = RateLimiter::limiter('web');

    expect($callback)->toBeCallable();

    $limit = $callback(Request::create('/'));

    expect($limit)->toBeInstanceOf(Limit::class)
        ->and($limit->maxAttempts)->toBe(AppServiceProvider::WEB_RATE_LIMIT);
});

it('throttles web requests once the limit is exhausted', function () {
    RateLimiter::for('web', fn (Request $request): Limit => Limit::perMinute(3)->by((string) $request->ip()));

    foreach (range(1, 3) as $attempt) {
        $this->get('/')->assertOk();
    }

    $this->get('/')
        ->assertStatus(429)
        ->assertHeader('Retry-After');
});

it('throttles livewire updates because they run in the web group', function () {
    RateLimiter::for('web', fn (Request $request): Limit => Limit::perMinute(2)->by((string) $request->ip()));

    $this->get('/')->assertOk();
    $this->get('/')->assertOk();

    $this->post(route('default-livewire.update'))->assertStatus(429);
});
