<?php

return [
    'acme' => [
        'driver' => env('ACME_DB_DRIVER', 'pgsql'),
        'url' => env('ACME_DB_URL'),
        'host' => env('ACME_DB_HOST', '127.0.0.1'),
        'port' => env('ACME_DB_PORT', '5432'),
        // For sqlite this should be a file path
        'database' => env('ACME_DB_DATABASE', database_path('tenants/acme.sqlite')),
        'username' => env('ACME_DB_USERNAME', 'postgres'),
        'password' => env('ACME_DB_PASSWORD', ''),
    ],
];
