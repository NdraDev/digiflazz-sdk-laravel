<?php

return [

    'username' => env('DIGIFLAZZ_USERNAME', ''),

    'api_key' => env('DIGIFLAZZ_API_KEY', ''),

    'production' => env('DIGIFLAZZ_PRODUCTION', false),

    'http_client' => null,

    'timeout' => 30,

    'connect_timeout' => 10,

    'webhook' => [
        'secret' => env('DIGIFLAZZ_WEBHOOK_SECRET', ''),
        'enabled' => env('DIGIFLAZZ_WEBHOOK_ENABLED', true),
    ],

];
