<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Backup Configuration
    |--------------------------------------------------------------------------
    |
    | Configuration for automated database backups (INFRA-02)
    |
    */

    'enabled' => env('BACKUP_ENABLED', false),

    // Cron expression for backup schedule (e.g., "0 2 * * *" = daily at 2 AM)
    'schedule' => env('BACKUP_SCHEDULE', '0 2 * * *'),

    // Number of days to retain backups
    'retention_days' => env('BACKUP_RETENTION_DAYS', 30),

    // Path where backups will be stored
    'path' => env('BACKUP_PATH', storage_path('backups')),

    // Compress backups with gzip
    'compress' => true,

    // Backup filename pattern (will include timestamp)
    'filename' => 'hotel_system_' . date('Y-m-d_H-i-s') . '.sql',

    // Database connection to backup
    'connection' => env('DB_CONNECTION', 'sqlite'),
];
