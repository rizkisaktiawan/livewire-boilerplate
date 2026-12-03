<?php

use App\Http\Middleware\ApplySettings;
use App\Http\Middleware\EnsureUserIsActive;
use App\Http\Middleware\SecurityHeaders;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // Trusted proxies are applied in AppServiceProvider::boot() because this
        // callback runs before the configuration repository is available.
        $middleware->append([
            SecurityHeaders::class,
        ]);

        // Lets "log out other browser sessions" invalidate sessions that were
        // authenticated with the previous password hash.
        $middleware->authenticateSessions();

        // Global throttle for pages and Livewire updates (see the "web" limiter
        // registered in AppServiceProvider::configureRateLimiting()).
        $middleware->web(append: [
            'throttle:web',
            ApplySettings::class,
            EnsureUserIsActive::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );
    })->create();
