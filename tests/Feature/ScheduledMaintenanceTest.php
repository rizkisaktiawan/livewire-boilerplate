<?php

use Illuminate\Console\Scheduling\Schedule;

test('maintenance commands are scheduled', function () {
    $events = collect(app(Schedule::class)->events());

    $commands = $events->map(fn ($event) => (string) $event->command)->implode("\n");

    expect($commands)->toContain('activitylog:clean')
        ->toContain('queue:prune-failed')
        ->toContain('queue:prune-batches');
});

test('scheduled maintenance runs without overlapping', function () {
    $events = collect(app(Schedule::class)->events())
        ->filter(fn ($event) => str_contains((string) $event->command, 'activitylog:clean'));

    expect($events)->toHaveCount(1)
        ->and($events->first()->withoutOverlapping)->toBeTrue();
});

test('database backups are scheduled', function () {
    $events = collect(app(Schedule::class)->events());

    $commands = $events->map(fn ($event) => (string) $event->command)->implode("\n");

    expect($commands)->toContain('backup:run --only-db')
        ->toContain('backup:clean')
        ->toContain('backup:monitor');

    $backup = $events->first(fn ($event) => str_contains((string) $event->command, 'backup:run'));

    expect($backup)->not->toBeNull()
        ->and($backup->withoutOverlapping)->toBeTrue();
});
