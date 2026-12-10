<?php

declare(strict_types=1);

// For Hostinger, copy this file to algoritha-deploy/local.php outside public_html.
// Set APP_URL to the staging site's HTTPS URL for the first deployment.
return [
    'APP_URL' => 'https://algoritha.in',
    'APP_ENV' => 'production',
    'SITE_INDEXABLE' => false,
    'DB_HOST' => 'localhost',
    'DB_PORT' => 3306,
    'DB_NAME' => 'u545411682_algoritha',
    'DB_USER' => 'u545411682_algoritha_user',
    'DB_PASS' => 'YOUR_DATABASE_PASSWORD',
    'DB_ENQUIRIES_TABLE' => 'enquiries',
    'DB_SSL_CA' => '',
];
