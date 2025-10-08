<?php

return [
    'acme' => [
        'url' => env('ACME_DB_URL'),
        'host' => env('ACME_DB_HOST', '127.0.0.1'),
        'port' => env('ACME_DB_PORT', '5432'),
        'database' => env('ACME_DB_DATABASE', 'organization'),
        'username' => env('ACME_DB_USERNAME', 'postgres'),
        'password' => env('ACME_DB_PASSWORD', ''),
    ],
];
