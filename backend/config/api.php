<?php

return [
    // Rate limiting configuration (API-05)
    'rate_limiting' => [
        'enabled' => env('RATE_LIMITING_ENABLED', true),

        // Per-endpoint limits
        'endpoints' => [
            'auth' => [
                'login' => 5, // 5 requests per minute
                'guest-session' => 10, // 10 requests per minute
            ],
            'api' => [
                'default' => 60, // 60 requests per minute (API-05 default)
                'strict' => 30, // 30 requests per minute for expensive operations
            ],
        ],

        // Per-user vs per-IP limiting
        'by_user' => true, // Prioritize user-based limiting if authenticated
        'by_ip' => true, // Fall back to IP-based limiting

        // Retry-after header
        'retry_after_header' => true,
    ],

    // Response format (API-02)
    'response_format' => [
        'envelope' => env('API_ENVELOPE', true), // Wrap responses in {data, meta}
        'include_metadata' => true,
    ],

    // Error handling
    'errors' => [
        'detailed' => env('API_DETAILED_ERRORS', env('APP_DEBUG', false)),
        'log_all' => env('API_LOG_ALL_ERRORS', true),
    ],
];
