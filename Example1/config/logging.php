<?php

return [
    'enterprise-data-bus' => [
        'driver' => 'daily',
        'path' => storage_path('logs/enterprise-data-bus/events.log'),
        'level' => env('LOG_LEVEL', 'debug'),
        'days' => 14,
    ],
];
