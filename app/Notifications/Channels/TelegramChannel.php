<?php

namespace App\Notifications\Channels;

use App\Notifications\SystemNotification;
use Illuminate\Support\Facades\Http;

class TelegramChannel
{
    /**
     * Send the notification to the configured Telegram chat.
     */
    public function send(object $notifiable, SystemNotification $notification): void
    {
        $token = config('notifications.telegram.token');
        $chatId = config('notifications.telegram.chat_id');

        if (blank($token) || blank($chatId)) {
            return;
        }

        Http::post("https://api.telegram.org/bot{$token}/sendMessage", [
            'chat_id' => $chatId,
            'text' => $notification->toTelegram($notifiable)['text'],
        ])->throw();
    }
}
