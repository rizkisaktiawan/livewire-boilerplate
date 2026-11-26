<?php

test('production CSP is strict without unsafe directives', function () {
    // Simulate production environment
    app()->detectEnvironment(function () {
        return 'production';
    });

    $response = $this->get(route('home'));

    $response->assertHeader('Content-Security-Policy');

    $csp = $response->headers->get('Content-Security-Policy');

    // Production CSP should NOT have unsafe-inline or unsafe-eval
    expect($csp)->not->toContain('unsafe-inline')
        ->not->toContain('unsafe-eval')
        ->not->toContain('localhost:5173')
        ->toContain("default-src 'self'")
        ->toContain("script-src 'self'");
});

test('development CSP allows Vite dev server', function () {
    // Default environment is local/development
    $response = $this->get(route('home'));

    $response->assertHeader('Content-Security-Policy');

    $csp = $response->headers->get('Content-Security-Policy');

    // Development CSP should allow Vite via http/https schemes and have unsafe-inline for inline scripts
    expect($csp)->toContain('http:')
        ->toContain('https:')
        ->toContain('unsafe-inline')
        ->toContain('unsafe-eval');
});
