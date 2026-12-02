<?php

namespace App\Notifications;

use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Contracts\Queue\ShouldQueue;

/**
 * Queued so the HTTP request never waits for the SMTP round trip.
 * Set "after_commit" on the queue connection to defer dispatch until the
 * surrounding database transaction commits.
 */
class ResetPasswordNotification extends ResetPassword implements ShouldQueue
{
    //
}
