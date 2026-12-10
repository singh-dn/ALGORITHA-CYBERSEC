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

    requireProductionDatabaseCredentials($settings);
    $table = enquiryTableName($settings);
    if (!is_readable($root . '/public/css/app.css')) {
        throw new RuntimeException('The compiled public/css/app.css is missing.');
    }

    try {
        $connection = database($settings);
    } catch (PDOException $error) {
        throw new RuntimeException('Database connection failed. ' . databaseFailureDetails($error));
    }

    try {
        $columns = $connection->query("SHOW COLUMNS FROM `{$table}`")->fetchAll(PDO::FETCH_COLUMN);
    } catch (PDOException $error) {
        throw new RuntimeException('Enquiry table inspection failed. ' . databaseFailureDetails($error));
    }
    $required = ['id', 'submission_key', 'name', 'email', 'organisation', 'service', 'message',
        'security_domain', 'source_path', 'created_at'];
    if (array_diff($required, $columns) !== []) {
        throw new RuntimeException('The enquiry schema is incomplete. Run php bin/migrate.php.');
    }

    try {
        prepareEnquiryInsert($connection, $table);
    } catch (PDOException $error) {
        throw new RuntimeException('Enquiry insert could not be prepared. ' . databaseFailureDetails($error));
    }

    $indexing = $config['indexable'] ? 'enabled' : 'disabled';
    fwrite(STDOUT, "Production configuration, MySQL connection, enquiry schema, insert preparation and compiled CSS passed. Indexing is {$indexing}.\n");
} catch (RuntimeException | InvalidArgumentException $error) {
    fwrite(STDERR, 'Deployment check failed: ' . $error->getMessage() . "\n");
    exit(1);
} catch (Throwable) {
    fwrite(STDERR, "Deployment check failed while loading the application. Check the private configuration file and PHP runtime.\n");
    exit(1);
}
