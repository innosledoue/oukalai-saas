<?php

return [
    /*
    |--------------------------------------------------------------------------
    | OTP Driver
    |--------------------------------------------------------------------------
    | Driver d'envoi des codes OTP par SMS.
    | Valeurs : log (dev), orange (Orange SMS API CI), twilio (fallback)
    */
    'driver' => env('OTP_DRIVER', 'log'),

    /*
    |--------------------------------------------------------------------------
    | OTP Settings
    |--------------------------------------------------------------------------
    */
    'length'          => env('OTP_LENGTH', 6),
    'expiry_minutes'  => env('OTP_EXPIRY_MINUTES', 5),
    'max_attempts'    => env('OTP_MAX_ATTEMPTS', 3),

    /*
    |--------------------------------------------------------------------------
    | Rate limit
    |--------------------------------------------------------------------------
    | Nombre max d'envois OTP par numéro de téléphone par fenêtre.
    */
    'rate_limit_per_phone'  => env('OTP_RATE_LIMIT_PER_PHONE', 3),
    'rate_limit_window_min' => env('OTP_RATE_LIMIT_WINDOW_MIN', 15),
];
