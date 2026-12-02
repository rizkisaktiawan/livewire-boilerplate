<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Vite;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\Response;

class SecurityHeaders
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Inline scripts/styles emitted by Livewire and Flux are nonce-tagged, so the
        // nonce must exist before the response is rendered.
        $nonce = app()->environment('production') ? Str::random(32) : null;

        if ($nonce !== null) {
            Vite::useCspNonce($nonce);
        }

        $response = $next($request);

        // Prevent clickjacking
        $response->headers->set('X-Frame-Options', 'DENY');

        // Prevent MIME-type sniffing
        $response->headers->set('X-Content-Type-Options', 'nosniff');

        // Isolate the browsing context from cross-origin openers
        $response->headers->set('Cross-Origin-Opener-Policy', 'same-origin');

        // Block Adobe cross-domain policy files
        $response->headers->set('X-Permitted-Cross-Domain-Policies', 'none');

        // Referrer Policy
        $response->headers->set('Referrer-Policy', 'strict-origin-when-cross-origin');

        // Permissions Policy
        $response->headers->set('Permissions-Policy', 'geolocation=(), microphone=(), camera=(), payment=(), usb=(), magnetometer=(), gyroscope=(), accelerometer=()');

        // HSTS is only meaningful (and only honoured by browsers) over TLS.
        if ($nonce !== null && $request->secure()) {
            $response->headers->set('Strict-Transport-Security', 'max-age=31536000; includeSubDomains');
        }

        $response->headers->set(
            'Content-Security-Policy',
            $nonce === null ? $this->developmentPolicy() : $this->productionPolicy($nonce),
        );

        return $response;
    }

    /**
     * Development CSP - relaxed for the Vite dev server and HMR websocket.
     */
    protected function developmentPolicy(): string
    {
        return "default-src 'self' http: https: data:; script-src 'self' http: https: 'unsafe-inline' 'unsafe-eval'; style-src 'self' http: https: 'unsafe-inline'; img-src 'self' http: https: data:; font-src 'self' http: https: data:; connect-src 'self' http: https: ws: wss:; frame-ancestors 'none'; base-uri 'self'; form-action 'self'; object-src 'none'";
    }

    /**
     * Production CSP.
     *
     * Inline scripts and styles are allowed through a per-request nonce that Livewire
     * and Flux both read from Vite::cspNonce(). Two exceptions are unavoidable today:
     *
     * - 'unsafe-eval' in script-src: Alpine (bundled with Livewire/Flux) compiles
     *   x-* expressions with `new Function`. Removing it requires the CSP build of
     *   Alpine and registering every expression as a component.
     * - 'unsafe-inline' in style-src-attr: nonces do not apply to style attributes,
     *   which are used by wire-tomselect and the error pages.
     */
    protected function productionPolicy(string $nonce): string
    {
        return "default-src 'self'; script-src 'self' 'nonce-{$nonce}' 'unsafe-eval'; style-src 'self' 'nonce-{$nonce}'; style-src-attr 'unsafe-inline'; img-src 'self' data: blob:; font-src 'self' data:; connect-src 'self'; frame-ancestors 'none'; base-uri 'self'; form-action 'self'; object-src 'none'";
    }
}
