<?php

use App\Models\User;
use App\Notifications\Channels\TelegramChannel;
use App\Notifications\SystemNotification;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Notification;

test('a system notification is stored in the database and sent by mail', function () {
    Notification::fake();

    $user = User::factory()->create();

    $user->notify(new SystemNotification('Maintenance', 'Tonight at 22:00', route('dashboard')));

    Notification::assertSentTo($user, SystemNotification::class, function (SystemNotification $notification) use ($user): bool {
        return in_array('database', $notification->via($user), true)
            && in_array('mail', $notification->via($user), true);
    });
});

test('the telegram channel posts to the configured chat', function () {
    Http::fake();

    config([
        'notifications.telegram.token' => 'test-token',
        'notifications.telegram.chat_id' => '12345',
    ]);

    $user = User::factory()->create();
    $notification = new SystemNotification('Maintenance', 'Tonight at 22:00');

    (new TelegramChannel)->send($user, $notification);

    Http::assertSent(fn ($request): bool => $request->url() === 'https://api.telegram.org/bottest-token/sendMessage'
        && $request['chat_id'] === '12345'
        && $request['text'] === "Maintenance\n\nTonight at 22:00");
});

test('the telegram channel is skipped when not configured', function () {
    Http::fake();

    config(['notifications.telegram.token' => null, 'notifications.telegram.chat_id' => null]);

    (new TelegramChannel)->send(User::factory()->create(), new SystemNotification('Hi', 'Body'));

    Http::assertNothingSent();
});
