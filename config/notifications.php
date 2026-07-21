<?php

return [

    /*
     * Notification Channels
     * Configure available notification channels and their settings.
    */
    'channels' => [
        'email' => [
            'enabled' => env('NOTIFICATION_EMAIL_ENABLED', true),
            'from' => env('MAIL_FROM_ADDRESS', 'noreply@example.com'),
            'from_name' => env('MAIL_FROM_NAME', 'Notification Service'),
        ],
        'telegram' => [
            'enabled' => env('NOTIFICATION_TELEGRAM_ENABLED', true),
            'bot_token' => env('TELEGRAM_BOT_TOKEN'),
        ],
    ],

    /*
     * Retry Configuration
     * Configure retry behavior for failed notifications.
    */
    'retry' => [
        'enabled' => env('NOTIFICATION_RETRY_ENABLED', true),
        'max_attempts' => env('NOTIFICATION_RETRY_MAX_ATTEMPTS', 5),
        'delay_seconds' => env('NOTIFICATION_RETRY_DELAY_SECONDS', 30),
        'max_delay_seconds' => env('NOTIFICATION_RETRY_MAX_DELAY_SECONDS', 3600),
        'backoff_multiplier' => env('NOTIFICATION_RETRY_BACKOFF_MULTIPLIER', 2.0),
    ],

    /*
     * Dead Letter Queue
     * Configure dead letter queue for permanently failed notifications.
    */
    'dead_letter' => [
        'enabled' => env('NOTIFICATION_DEAD_LETTER_ENABLED', true),
        'retention_days' => env('NOTIFICATION_DEAD_LETTER_RETENTION_DAYS', 30),
    ],

    /*
     * Queue Configuration
     * Configure queue names for different priority levels.
    */
    'queue' => [
        'low' => 'notifications-low',
        'default' => 'notifications',
        'high' => 'notifications-high',
        'critical' => 'notifications-critical',
        'retry' => 'notifications-retry',
    ],

];
