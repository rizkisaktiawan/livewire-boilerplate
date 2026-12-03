<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Notification Channels
    |--------------------------------------------------------------------------
    |
    | Channels used by App\Notifications\SystemNotification. "database" powers
    | the bell menu, "mail" sends email, and "telegram" requires a bot token
    | and chat id below.
    |
    */

    'channels' => array_values(array_filter(array_map(
        'trim',
        explode(',', (string) env('NOTIFICATION_CHANNELS', 'database,mail')),
    ))),

    'telegram' => [
        'token' => env('TELEGRAM_BOT_TOKEN'),
        'chat_id' => env('TELEGRAM_CHAT_ID'),
    ],

];
