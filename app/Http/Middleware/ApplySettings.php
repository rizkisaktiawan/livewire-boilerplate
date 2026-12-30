<?php

namespace App\Http\Middleware;

use App\Models\Setting;
use Closure;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ApplySettings
{
    /**
     * Override the config values that administrators can change at runtime.
     */
    public function handle(Request $request, Closure $next): Response
    {
        try {
            $settings = Setting::values();
        } catch (QueryException) {
            // The settings table does not exist yet (fresh install before migrate).
            $settings = [];
        }

        if (filled($settings['app_name'] ?? null)) {
            config(['app.name' => $settings['app_name']]);
        }

        config(['app.logo_path' => $settings['logo_path'] ?? null]);

        if (filled($settings['timezone'] ?? null)) {
            config(['app.timezone' => $settings['timezone']]);
            date_default_timezone_set($settings['timezone']);
        }

        $locale = session('locale') ?? $settings['locale'] ?? null;

        if (filled($locale)) {
            app()->setLocale($locale);
        }

        return $next($request);
    }
}
