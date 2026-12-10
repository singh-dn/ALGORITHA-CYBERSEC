<?php

declare(strict_types=1);

// Copy this file to config/local.php on the production host.
return [
    'APP_URL' => 'https://algoritha.in',
    'APP_ENV' => 'production',
    'SITE_INDEXABLE' => true,
    'DB_HOST' => '127.0.0.1',
    'DB_PORT' => 3306,
    'DB_NAME' => 'YOUR_DATABASE_NAME',
    'DB_USER' => 'YOUR_DATABASE_USER',
    'DB_PASS' => 'YOUR_DATABASE_PASSWORD',
    'DB_ENQUIRIES_TABLE' => 'enquiries',
    'DB_SSL_CA' => '',
];
