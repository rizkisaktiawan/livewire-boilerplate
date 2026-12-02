<?php

test('security headers are applied to every response', function () {
    $response = $this->get(route('home'));

    $response->assertHeader('X-Frame-Options', 'DENY')
        ->assertHeader('X-Content-Type-Options', 'nosniff')
        ->assertHeader('Cross-Origin-Opener-Policy', 'same-origin')
        ->assertHeader('X-Permitted-Cross-Domain-Policies', 'none')
        ->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin')
        ->assertHeader('Permissions-Policy', 'geolocation=(), microphone=(), camera=(), payment=(), usb=(), magnetometer=(), gyroscope=(), accelerometer=()');

    // The deprecated X-XSS-Protection header is intentionally not sent.
    $response->assertHeaderMissing('X-XSS-Protection');

    $csp = $response->headers->get('Content-Security-Policy');

    expect($csp)->toContain("default-src 'self'")
        ->toContain("frame-ancestors 'none'")
        ->toContain("base-uri 'self'")
        ->toContain("form-action 'self'")
        ->toContain("object-src 'none'")
        ->toContain('font-src')
        ->toContain('data:');
});

test('development CSP allows the Vite dev server', function () {
    $csp = $this->get(route('home'))->headers->get('Content-Security-Policy');

    expect($csp)->toContain('http:')
        ->toContain('https:')
        ->toContain('ws:')
        ->toContain("'unsafe-inline'")
        ->toContain("'unsafe-eval'");
});

test('development responses do not send HSTS', function () {
    $this->get('https://localhost/')
        ->assertHeaderMissing('Strict-Transport-Security');
});
