<?php

declare(strict_types=1);

return static function (PDO $pdo, string $table): void {
    $existing = $pdo->query("SHOW COLUMNS FROM {$table}")->fetchAll(PDO::FETCH_COLUMN);
    $columns = [
        'security_domain' => 'VARCHAR(64) NULL',
        'source_path' => 'VARCHAR(255) NULL',
    ];
    $changes = [];
    foreach ($columns as $name => $definition) {
        if (!in_array($name, $existing, true)) {
            $changes[] = "ADD COLUMN {$name} {$definition}";
        }
    }
    if ($changes !== []) {
        $pdo->exec("ALTER TABLE {$table} " . implode(', ', $changes));
    }
};
