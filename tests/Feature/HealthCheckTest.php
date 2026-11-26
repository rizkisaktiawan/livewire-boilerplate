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
                'mail',
            ],
        ])
        ->assertJsonPath('status', 'healthy');
});

test('health check includes database check', function () {
    $response = $this->get(route('health'));
    $response->assertOk()
        ->assertJsonPath('checks.database', true);
});
