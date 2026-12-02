<?php

test('health check endpoint returns healthy status', function () {
    $response = $this->get(route('health'));
    $response->assertOk()
        ->assertJsonStructure([
            'status',
            'timestamp',
            'checks' => [
                'database',
                'redis',
            ],
        ])
        ->assertJsonPath('status', 'healthy')
        ->assertJsonMissingPath('checks.mail');
});

test('health check includes database check', function () {
    $response = $this->get(route('health'));
    $response->assertOk()
        ->assertJsonPath('checks.database', true);
});

test('liveness endpoint responds without probing dependencies', function () {
    $this->get('/up')->assertOk();
});
