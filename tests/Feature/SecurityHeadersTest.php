<?php

test('security headers are applied to responses', function () {
    $response = $this->get(route('home'));

    // Basic security headers
    $response->assertHeader('X-Frame-Options', 'DENY')
        ->assertHeader('X-XSS-Protection', '1; mode=block')
        ->assertHeader('X-Content-Type-Options', 'nosniff')
        ->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin')
        ->assertHeader('Permissions-Policy', 'geolocation=(), microphone=(), camera=(), payment=(), usb=(), magnetometer=(), gyroscope=(), accelerometer=()');

    // CSP header should exist
    $response->assertHeader('Content-Security-Policy');

    // Verify CSP contains essential directives
    $csp = $response->headers->get('Content-Security-Policy');
    expect($csp)->toContain("default-src 'self'")
        ->toContain("frame-ancestors 'none'")
        ->toContain("base-uri 'self'")
        ->toContain("form-action 'self'")
        ->toContain('font-src')
        ->toContain('data:');
});

test('all 6 security headers are present', function () {
    $response = $this->get(route('home'));

    $expectedHeaders = [
        'X-Frame-Options',
        'X-XSS-Protection',
        'X-Content-Type-Options',
        'Referrer-Policy',
        'Content-Security-Policy',
        'Permissions-Policy',
    ];

    foreach ($expectedHeaders as $header) {
        $response->assertHeader($header);
    }
});
