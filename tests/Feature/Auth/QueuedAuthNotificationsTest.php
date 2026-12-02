<?php

use App\Models\User;
use App\Notifications\ResetPasswordNotification;
use App\Notifications\VerifyEmailNotification;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\SendQueuedNotifications;
use Illuminate\Support\Facades\Queue;

test('password reset notification is queued', function () {
    $user = User::factory()->create();

    $notification = new ResetPasswordNotification('plain-token');

    expect($notification)->toBeInstanceOf(ResetPassword::class)
        ->and($notification)->toBeInstanceOf(ShouldQueue::class);

    Queue::fake();

    $user->sendPasswordResetNotification('plain-token');

    Queue::assertPushed(SendQueuedNotifications::class, function (SendQueuedNotifications $job) use ($user) {
        return $job->notification instanceof ResetPasswordNotification
            && $job->notifiables->first()->is($user);
    });
});

test('forgot password endpoint queues the reset mail instead of sending it inline', function () {
    $user = User::factory()->create();

    Queue::fake();

    $this->post('/forgot-password', ['email' => $user->email])->assertSessionHasNoErrors();

    Queue::assertPushed(SendQueuedNotifications::class, function (SendQueuedNotifications $job) {
        return $job->notification instanceof ResetPasswordNotification;
    });
});

test('email verification notification is queued', function () {
    $user = User::factory()->create(['email_verified_at' => null]);

    $notification = new VerifyEmailNotification;

    expect($notification)->toBeInstanceOf(VerifyEmail::class)
        ->and($notification)->toBeInstanceOf(ShouldQueue::class);

    Queue::fake();

    $user->sendEmailVerificationNotification();

    Queue::assertPushed(SendQueuedNotifications::class, function (SendQueuedNotifications $job) {
        return $job->notification instanceof VerifyEmailNotification;
    });
});

test('queued reset notification still builds a valid signed url', function () {
    $user = User::factory()->create();

    $mail = (new ResetPasswordNotification('plain-token'))->toMail($user);

    expect($mail->actionUrl)
        ->toContain('/reset-password/plain-token')
        ->toContain('email=');
});
