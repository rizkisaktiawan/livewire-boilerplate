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

test('health check reports queue, storage, version and backup status', function () {
    $response = $this->get(route('health'));

    $response->assertOk()
        ->assertJsonPath('checks.queue', true)
        ->assertJsonPath('checks.storage', true)
        ->assertJsonStructure(['version', 'checks' => ['last_backup']]);
});

test('liveness endpoint responds without probing dependencies', function () {
    $this->get('/up')->assertOk();
});
