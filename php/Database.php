<?php

declare(strict_types=1);

function enquiryTableName(array $settings): string
{
    $name = $settings['enquiries_table'];
    if (!preg_match('/\A[A-Za-z0-9_]{1,64}\z/', $name) || strcasecmp($name, 'schema_migrations') === 0) {
        throw new InvalidArgumentException('DB_ENQUIRIES_TABLE must be an unqualified table name of up to 64 letters, digits or underscores, distinct from schema_migrations.');
    }
    return $name;
}

function database(array $settings): PDO
{
    $dsn = sprintf(
        'mysql:host=%s;port=%d;dbname=%s;charset=utf8mb4',
        $settings['host'],
        $settings['port'],
        $settings['name']
    );
    $options = [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_EMULATE_PREPARES => false,
        PDO::ATTR_TIMEOUT => 4,
    ];

    if ($settings['ssl_ca'] !== '') {
        $options[Pdo\Mysql::ATTR_SSL_CA] = $settings['ssl_ca'];
        $options[Pdo\Mysql::ATTR_SSL_VERIFY_SERVER_CERT] = true;
    }

    return new PDO($dsn, $settings['user'], $settings['password'], $options);
}
