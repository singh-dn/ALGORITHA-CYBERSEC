<?php

declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    exit(1);
}

$root = dirname(__DIR__);
require $root . '/php/Database.php';

try {
    if (PHP_VERSION_ID < 80400 || !extension_loaded('pdo_mysql') || !extension_loaded('session')) {
        throw new RuntimeException('PHP 8.4+, pdo_mysql and sessions are required.');
    }

    $config = require $root . '/config/app.php';
    $settings = $config['database'];
    if (!$config['production']) {
        throw new RuntimeException('Set APP_ENV=production before running the deployment check.');
    }

    foreach (['name', 'user', 'password'] as $field) {
        if ($settings[$field] === '' || str_starts_with($settings[$field], 'YOUR_DATABASE_')) {
            throw new RuntimeException('Fill in the SQL database name, username and password.');
        }
    }

    $table = enquiryTableName($settings);
    if (!is_readable($root . '/public/css/app.css')) {
        throw new RuntimeException('The compiled public/css/app.css is missing.');
    }

    try {
        $connection = database($settings);
    } catch (PDOException) {
        throw new RuntimeException('Unable to connect to MySQL. Check the SQL settings and network access.');
    }

    try {
        $columns = $connection->query("SHOW COLUMNS FROM `{$table}`")->fetchAll(PDO::FETCH_COLUMN);
    } catch (PDOException) {
        throw new RuntimeException('Unable to inspect the enquiry table. Apply the migrations and check runtime permissions.');
    }
    $required = ['id', 'submission_key', 'name', 'email', 'organisation', 'service', 'message',
        'security_domain', 'source_path', 'created_at'];
    if (array_diff($required, $columns) !== []) {
        throw new RuntimeException('The enquiry schema is incomplete. Run php bin/migrate.php.');
    }

    $indexing = $config['indexable'] ? 'enabled' : 'disabled';
    fwrite(STDOUT, "Production configuration, MySQL connection, enquiry schema and compiled CSS passed. Indexing is {$indexing}.\n");
} catch (Throwable $error) {
    fwrite(STDERR, 'Deployment check failed: ' . $error->getMessage() . "\n");
    exit(1);
}
