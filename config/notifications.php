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
        'sms' => [
            'enabled' => env('NOTIFICATION_SMS_ENABLED', false),
            'gateway' => env('SMS_GATEWAY', 'generic'),
            'api_key' => env('SMS_GATEWAY_API_KEY'),
            'api_secret' => env('SMS_GATEWAY_API_SECRET'),
            'sender_id' => env('SMS_GATEWAY_SENDER_ID'),
        ],
        'push' => [
            'enabled' => env('NOTIFICATION_PUSH_ENABLED', false),
            'fcm_project_id' => env('FCM_PROJECT_ID'),
            'fcm_service_account_path' => env('FCM_SERVICE_ACCOUNT_PATH'),
        ],
    ],

    /*
     * Retry Configuration
     * Configure retr behavior for failed notifications.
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
     * Confiure dead letter queue for permanently failed notifications.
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
