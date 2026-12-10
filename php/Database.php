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
    if (!extension_loaded('pdo_mysql')) {
        throw new InvalidArgumentException('Enable pdo_mysql in the PHP runtime.');
    }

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

function requireProductionDatabaseCredentials(array $settings): void
{
    foreach (['name' => 'DB_NAME', 'user' => 'DB_USER', 'password' => 'DB_PASS'] as $field => $key) {
        if ($settings[$field] === '' || str_starts_with($settings[$field], 'YOUR_DATABASE_')) {
            throw new InvalidArgumentException("Set {$key} in the private database configuration.");
        }
    }
}

function prepareEnquiryInsert(PDO $connection, string $table): PDOStatement
{
    return $connection->prepare(
        "INSERT INTO `{$table}` (submission_key, name, email, organisation, service, message, security_domain, source_path)
         VALUES (:submission_key, :name, :email, :organisation, :service, :message, :domain, :source_path)"
    );
}

function databaseFailureDetails(PDOException $error): string
{
    $driverCode = (int) ($error->errorInfo[1] ?? 0);
    $sqlState = (string) ($error->errorInfo[0] ?? $error->getCode());
    $details = match ($driverCode) {
        1045, 1698 => 'MySQL rejected the login. Check DB_USER and DB_PASS.',
        1044 => 'The MySQL user has no access to the configured database. Check DB_NAME and the database assignment.',
        1049 => 'The configured database does not exist. Check DB_NAME.',
        1142, 1143 => 'MySQL denied a table operation. Check the database user’s permissions.',
        1146 => 'The enquiry table is missing. Check DB_ENQUIRIES_TABLE and the migrations.',
        1048, 1054, 1265, 1364, 1406, 3819, 4025 => 'The enquiry table definition rejected the query. Compare it with the migrations.',
        2002, 2003, 2005 => 'Could not reach MySQL. Check DB_HOST, DB_PORT and local socket availability.',
        2026 => 'MySQL TLS negotiation failed. Check DB_SSL_CA and the database server’s certificate.',
        default => 'MySQL could not complete the operation.',
    };
    if (preg_match('/\A[A-Z0-9]{5}\z/', $sqlState) === 1) {
        $details .= " SQLSTATE={$sqlState}.";
    }
    if ($driverCode > 0) {
        $details .= " MySQL={$driverCode}.";
    }
    return $details;
}

function enquiryErrorCategory(PDOException | InvalidArgumentException $error): string
{
    if ($error instanceof InvalidArgumentException) {
        return match ($error->getMessage()) {
            'Set DB_NAME in the private database configuration.' => 'E01',
            'Set DB_USER in the private database configuration.' => 'E02',
            'Set DB_PASS in the private database configuration.' => 'E03',
            'Enable pdo_mysql in the PHP runtime.' => 'E04',
            default => 'E05',
        };
    }

    return match ((int) ($error->errorInfo[1] ?? 0)) {
        1045, 1698 => 'E11',
        1044, 1142, 1143 => 'E12',
        1049, 1146 => 'E13',
        1048, 1054, 1265, 1364, 1406, 3819, 4025 => 'E14',
        2002, 2003, 2005 => 'E15',
        2026 => 'E16',
        default => 'E19',
    };
}
