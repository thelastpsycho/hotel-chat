<?php

namespace App\Helpers;

use Illuminate\Support\Facades\Log;

class Logger
{
    /**
     * Log authentication events to the auth channel
     *
     * @param string $message
     * @param array $context
     * @return void
     */
    public static function auth(string $message, array $context = []): void
    {
        Log::channel('auth')->info($message, $context);
    }

    /**
     * Log API errors to the api channel
     *
     * @param string $message
     * @param array $context
     * @return void
     */
    public static function api(string $message, array $context = []): void
    {
        Log::channel('api')->error($message, $context);
    }

    /**
     * Log audit events with structured data
     *
     * @param string $action The action performed (create, update, delete, etc.)
     * @param string $model The model type (User, Hotel, Room, etc.)
     * @param array $data Additional data about the action
     * @return void
     */
    public static function audit(string $action, string $model, array $data = []): void
    {
        Log::info('AUDIT', [
            'action' => $action,
            'model' => $model,
            'data' => $data,
            'timestamp' => now()->toIso8601String(),
        ]);
    }

    /**
     * Log application info to the daily channel
     *
     * @param string $message
     * @param array $context
     * @return void
     */
    public static function info(string $message, array $context = []): void
    {
        Log::info($message, $context);
    }

    /**
     * Log application warnings to the daily channel
     *
     * @param string $message
     * @param array $context
     * @return void
     */
    public static function warning(string $message, array $context = []): void
    {
        Log::warning($message, $context);
    }

    /**
     * Log application errors to the daily channel
     *
     * @param string $message
     * @param array $context
     * @return void
     */
    public static function error(string $message, array $context = []): void
    {
        Log::error($message, $context);
    }

    /**
     * Log debug information to the daily channel
     *
     * @param string $message
     * @param array $context
     * @return void
     */
    public static function debug(string $message, array $context = []): void
    {
        Log::debug($message, $context);
    }
}
