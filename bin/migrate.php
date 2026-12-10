<?php

declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    exit(1);
}

require dirname(__DIR__) . '/php/Database.php';

try {
    $config = require dirname(__DIR__) . '/config/app.php';
    $settings = $config['database'];
    $table = enquiryTableName($settings);
    $quotedTable = '`' . $table . '`';
    $pdo = database($settings);
    $files = glob(dirname(__DIR__) . '/database/migrations/*.{sql,php}', GLOB_BRACE);
    if ($files === false || $files === []) {
        throw new RuntimeException('No migration files were found.');
    }
    // MySQL releases this connection-scoped lock when the migration process exits.
    $lock = $pdo->prepare('SELECT GET_LOCK(:name, 10)');
    $lock->execute(['name' => hash('sha256', 'algoritha:' . $settings['name'])]);
    if ((int) $lock->fetchColumn() !== 1) {
        throw new RuntimeException('Another migration is running. Try again shortly.');
    }
    $lock->closeCursor();

    $pdo->exec('CREATE TABLE IF NOT EXISTS schema_migrations (
        version VARCHAR(191) CHARACTER SET ascii COLLATE ascii_bin PRIMARY KEY,
        applied_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB');
    $existing = $pdo->query('SELECT version FROM schema_migrations')->fetchAll(PDO::FETCH_COLUMN);
    $record = $pdo->prepare('INSERT INTO schema_migrations (version) VALUES (:version)');

    sort($files, SORT_STRING);
    foreach ($files as $file) {
        $filename = basename($file);
        $version = $table === 'enquiries' ? $filename : $table . ':' . $filename;
        if (in_array($version, $existing, true)) {
            continue;
        }
        if (str_ends_with($file, '.php')) {
            $migrate = require $file;
            $migrate($pdo, $quotedTable);
        } else {
            $sql = file_get_contents($file);
            if ($sql === false) {
                throw new RuntimeException('Could not read ' . $filename);
            }
            $pdo->exec(str_replace('{{enquiries_table}}', $quotedTable, $sql));
        }
        $record->execute(['version' => $version]);
        fwrite(STDOUT, $version . " applied\n");
    }
} catch (Throwable $error) {
    fwrite(STDERR, 'Migration failed. ' . $error->getMessage() . "\n");
    exit(1);
}
