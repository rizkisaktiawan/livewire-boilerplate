<?php

use App\Livewire\QueueMonitor;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Livewire\Livewire;

function failedJob(array $attributes = []): void
{
    DB::table('failed_jobs')->insert(array_merge([
        'uuid' => (string) Str::uuid(),
        'connection' => 'database',
        'queue' => 'default',
        'payload' => '{}',
        'exception' => "RuntimeException: boom\n#0 stack trace",
        'failed_at' => now(),
    ], $attributes));
}

test('the queue monitor lists failed jobs', function () {
    actingAsAdmin();
    failedJob();

    Livewire::test(QueueMonitor::class)
        ->assertSee('default')
        ->assertSee('RuntimeException: boom');
});

test('a failed job can be retried', function () {
    actingAsAdmin();
    $uuid = (string) Str::uuid();
    failedJob(['uuid' => $uuid]);

    Livewire::test(QueueMonitor::class)
        ->call('retry', $uuid);

    expect(DB::table('jobs')->count())->toBe(1)
        ->and(DB::table('failed_jobs')->count())->toBe(0);
});

test('a failed job can be forgotten', function () {
    actingAsAdmin();
    $uuid = (string) Str::uuid();
    failedJob(['uuid' => $uuid]);

    Livewire::test(QueueMonitor::class)
        ->call('forget', $uuid);

    expect(DB::table('failed_jobs')->count())->toBe(0);
});

test('the queue monitor requires permission', function () {
    Auth::guard('web')->setUser(User::factory()->create());
    Auth::shouldUse('web');

    Livewire::test(QueueMonitor::class)->assertForbidden();
});
