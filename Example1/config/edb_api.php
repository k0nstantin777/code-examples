<?php

declare(strict_types=1);

return [
    /*
    |--------------------------------------------------------------------------
    | Default Token Expiration
    |--------------------------------------------------------------------------
    |
    | This value controls the default expiration time (in minutes) for API tokens.
    | Set to null for tokens that never expire.
    |
    */

    'token_expiration' => env('EDB_TOKEN_EXPIRATION', null),

    /*
    |--------------------------------------------------------------------------
    | Rate Limiting
    |--------------------------------------------------------------------------
    |
    | Configure rate limiting for authentication attempts.
    |
    */

    'rate_limiting' => [
        'enabled' => env('EDB_RATE_LIMITING_ENABLED', true),
        'max_attempts' => env('EDB_RATE_LIMIT_MAX_ATTEMPTS', 60),
        'decay_minutes' => env('EDB_RATE_LIMIT_DECAY_MINUTES', 1),
    ],

    /*
    |--------------------------------------------------------------------------
    | Default Abilities
    |--------------------------------------------------------------------------
    |
    | Default abilities assigned to new tokens when none are specified.
    |
    */

    'default_abilities' => ['*'],
];
