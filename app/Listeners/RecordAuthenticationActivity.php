<?php

namespace App\Listeners;

use App\Actions\ActivityLog\RecordActivity;
use App\Models\User;
use Illuminate\Auth\Events\Failed;
use Illuminate\Auth\Events\Login;
use Illuminate\Auth\Events\Logout;
use Illuminate\Auth\Events\PasswordReset;
use Laravel\Fortify\Events\TwoFactorAuthenticationDisabled;
use Laravel\Fortify\Events\TwoFactorAuthenticationEnabled;

class RecordAuthenticationActivity
{
    public function __construct(private readonly RecordActivity $recordActivity) {}

    public function handleLogin(Login $event): void
    {
        if (! $event->user instanceof User) {
            return;
        }

        $this->recordActivity->handle(
            'LOGIN',
            'User logged in: '.$event->user->name,
            $event->user,
            causer: $event->user,
        );
    }

    public function handleLogout(Logout $event): void
    {
        if (! $event->user instanceof User) {
            return;
        }

        $this->recordActivity->handle(
            'LOGOUT',
            'User logged out: '.$event->user->name,
            $event->user,
            causer: $event->user,
        );
    }

    public function handleFailed(Failed $event): void
    {
        $credentials = $event->credentials;
        $email = is_string($credentials['email'] ?? null) ? $credentials['email'] : 'unknown';

        $this->recordActivity->handle(
            'LOGIN_FAILED',
            'Failed login attempt for: '.$email,
            properties: ['email' => $email],
        );
    }

    public function handlePasswordReset(PasswordReset $event): void
    {
        if (! $event->user instanceof User) {
            return;
        }

        $this->recordActivity->handle(
            'PASSWORD_RESET',
            'Password reset for: '.$event->user->email,
            $event->user,
            causer: $event->user,
        );
    }

    public function handleTwoFactorEnabled(TwoFactorAuthenticationEnabled $event): void
    {
        $this->recordActivity->handle(
            'ENABLE_2FA',
            'Two-factor authentication enabled for: '.$event->user->name,
            $event->user,
            causer: $event->user,
        );
    }

    public function handleTwoFactorDisabled(TwoFactorAuthenticationDisabled $event): void
    {
        $this->recordActivity->handle(
            'DISABLE_2FA',
            'Two-factor authentication disabled for: '.$event->user->name,
            $event->user,
            causer: $event->user,
        );
    }
}
