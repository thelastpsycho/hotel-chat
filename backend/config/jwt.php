<?php

return [
    /*
    |--------------------------------------------------------------------------
    | JWT Authentication Configuration
    |--------------------------------------------------------------------------
    |
    | Configuration for JWT token generation and validation.
    |
    */

    // Staff token expiry in minutes (7 days = 10080 minutes per D-01)
    'staff_expiry' => env('JWT_STAFF_EXPIRY', 10080),

    // Guest token expiry in minutes (24 hours = 1440 minutes per D-02)
    'guest_expiry' => env('JWT_GUEST_EXPIRY', 1440),

    // Renew guest token if less than this many minutes remaining (60 min per D-02)
    'guest_renewal_threshold' => env('JWT_GUEST_RENEWAL', 60),

    // JWT signing algorithm
    'algorithm' => env('JWT_ALGORITHM', 'HS256'),

    // Secret key for signing tokens (must be at least 32 characters)
    'secret' => env('JWT_SECRET'),
];
