<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Monitoring Configuration
    |--------------------------------------------------------------------------
    |
    | Configuration for application monitoring and health checks (INFRA-01)
    |
    */

    'enabled' => env('MONITORING_ENABLED', true),

    'health_check_enabled' => env('HEALTH_CHECK_ENABLED', true),

    'alert_email' => env('MONITORING_ALERT_EMAIL'),

    'alert_threshold_minutes' => env('MONITORING_ALERT_THRESHOLD', 5),

    'log_file' => env('MONITORING_LOG_FILE', storage_path('logs/monitor.log')),
];
