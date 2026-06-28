<?php

return [
    // WhatsApp Configuration
    'mode' => env('WHATSAPP_MODE', 'simulation'), // 'simulation', 'web-api', 'business-api'
    
    // WhatsApp Web API Configuration
    'web_api' => [
        'enabled' => env('WHATSAPP_WEB_API_ENABLED', false),
        'session_path' => env('WHATSAPP_SESSION_PATH', storage_path('app/whatsapp')),
        'qr_timeout' => env('WHATSAPP_QR_TIMEOUT', 60), // seconds
        'max_retries' => env('WHATSAPP_MAX_RETRIES', 3),
    ],
    
    // WhatsApp Business API Configuration
    'business_api' => [
        'enabled' => env('WHATSAPP_BUSINESS_API_ENABLED', false),
        'phone_number_id' => env('WHATSAPP_PHONE_NUMBER_ID'),
        'access_token' => env('WHATSAPP_ACCESS_TOKEN'),
        'verify_token' => env('WHATSAPP_VERIFY_TOKEN'),
        'webhook_url' => env('WHATSAPP_WEBHOOK_URL'),
    ],
    
    // Reminder Configuration
    'reminder' => [
        'minutes_before' => env('WHATSAPP_REMINDER_MINUTES_BEFORE', 30), // Default minutes before schedule time to send reminder
        'available_options' => [5, 15, 30, 60], // Available reminder options in minutes
        'default_message_template' => env('WHATSAPP_DEFAULT_MESSAGE', '📅 Reminder Konten - {content_title} pada {schedule_time}'),
        'retry_delay' => env('WHATSAPP_RETRY_DELAY', 300), // 5 minutes
        'max_retry_attempts' => env('WHATSAPP_MAX_RETRY_ATTEMPTS', 3),
        'queue_timeout' => env('WHATSAPP_QUEUE_TIMEOUT', 30), // seconds
    ],
    
    // Queue Configuration
    'queue' => [
        'connection' => env('WHATSAPP_QUEUE_CONNECTION', 'database'),
        'queue_name' => env('WHATSAPP_QUEUE_NAME', 'whatsapp-reminders'),
        'batch_size' => env('WHATSAPP_BATCH_SIZE', 10),
    ],
    
    // Logging Configuration
    'logging' => [
        'enabled' => env('WHATSAPP_LOGGING_ENABLED', true),
        'log_level' => env('WHATSAPP_LOG_LEVEL', 'info'),
        'log_file' => env('WHATSAPP_LOG_FILE', storage_path('logs/whatsapp.log')),
    ],
    
    // Rate Limiting
    'rate_limiting' => [
        'enabled' => env('WHATSAPP_RATE_LIMITING_ENABLED', true),
        'max_messages_per_minute' => env('WHATSAPP_MAX_MESSAGES_PER_MINUTE', 20),
        'max_messages_per_hour' => env('WHATSAPP_MAX_MESSAGES_PER_HOUR', 100),
    ],
];
