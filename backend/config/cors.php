<?php

return [

    'paths' => ['api/*', 'sanctum/csrf-cookie'],

    'allowed_methods' => ['*'],

    'allowed_origins' => [],

    'allowed_origins_patterns' => [
        '/^http:\/\/localhost(:[0-9]+)?$/',
    ],

    'allowed_headers' => ['*'],

    'supports_credentials' => false,
];
