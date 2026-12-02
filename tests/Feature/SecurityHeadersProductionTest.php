<?php

use Illuminate\Support\Facades\Vite;

function cspDirectives(string $csp): array
{
    $directives = [];

    foreach (explode(';', $csp) as $part) {
        $part = trim($part);

        if ($part === '') {
            continue;
        }

        [$name, $value] = array_pad(preg_split('/\s+/', $part, 2), 2, '');

        $directives[$name] = $value;
    }

    return $directives;
}

beforeEach(function () {
    app()->detectEnvironment(fn () => 'production');
});

test('production CSP uses a per-request nonce for inline scripts and styles', function () {
    $response = $this->get(route('home'));

    $nonce = Vite::cspNonce();

    expect($nonce)->toBeString()->not->toBeEmpty();

    $directives = cspDirectives($response->headers->get('Content-Security-Policy'));

    expect($directives['default-src'])->toBe("'self'")
        ->and($directives['script-src'])->toContain("'self'")
        ->and($directives['script-src'])->toContain("'nonce-{$nonce}'")
        ->and($directives['style-src'])->toContain("'nonce-{$nonce}'")
        // Flux and Livewire both read Vite::cspNonce() when rendering inline tags.
        ->and($response->getContent())->toContain('nonce="'.$nonce.'"');
});

test('production CSP keeps script-src free of unsafe-inline', function () {
    $directives = cspDirectives($this->get(route('home'))->headers->get('Content-Security-Policy'));

    expect($directives['script-src'])->not->toContain('unsafe-inline')
        // Alpine (bundled with Livewire/Flux) compiles expressions with `new Function`,
        // so 'unsafe-eval' is required until the CSP build of Alpine is adopted.
        ->and($directives['script-src'])->toContain("'unsafe-eval'")
        // Inline style attributes (e.g. wire-tomselect, error pages) are governed by
        // style-src-attr and cannot be nonce'd.
        ->and($directives['style-src-attr'])->toBe("'unsafe-inline'")
        ->and($directives['connect-src'])->toBe("'self'")
        ->and($directives['img-src'])->toContain("'self'")
        ->and($directives['frame-ancestors'])->toBe("'none'")
        ->and($directives['object-src'])->toBe("'none'");
});

test('each production response receives a unique nonce', function () {
    $first = Vite::cspNonce();
    $this->get(route('home'));
    $second = Vite::cspNonce();

    $this->get(route('home'));
    $third = Vite::cspNonce();

    expect($second)->not->toBe($third);
});

test('production responses over https send HSTS', function () {
    $response = $this->get('https://localhost/');

    $response->assertHeader('Strict-Transport-Security', 'max-age=31536000; includeSubDomains');
});

test('production responses over plain http do not send HSTS', function () {
    $this->get(route('home'))->assertHeaderMissing('Strict-Transport-Security');
});
