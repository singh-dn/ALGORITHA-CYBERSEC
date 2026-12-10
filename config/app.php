<?php

declare(strict_types=1);

$localFile = __DIR__ . '/local.php';
$local = is_file($localFile) ? require $localFile : [];

$value = static function (string $key, mixed $default) use ($local): mixed {
    $environment = getenv($key);
    return $environment === false ? ($local[$key] ?? $default) : $environment;
};

$url = rtrim((string) $value('APP_URL', 'http://127.0.0.1:8080'), '/');
$urlParts = parse_url($url);
$production = $value('APP_ENV', 'local') === 'production';

if (!is_array($urlParts)
    || !in_array($urlParts['scheme'] ?? '', $production ? ['https'] : ['http', 'https'], true)
    || empty($urlParts['host'])
    || array_diff(array_keys($urlParts), ['scheme', 'host', 'port']) !== []
    || filter_var($url, FILTER_VALIDATE_URL) === false
) {
    throw new RuntimeException('APP_URL must be a valid site origin. Production requires HTTPS.');
}

$hostinger = $production && strcasecmp($urlParts['host'], 'algoritha.in') === 0
    ? require __DIR__ . '/production.example.php'
    : [];
$databaseSetting = static function (string $key, string $fallback) use ($value, $hostinger): string {
    $default = $hostinger[$key] ?? $fallback;
    $configured = (string) $value($key, $default);
    if (isset($hostinger[$key]) && (trim($configured) === '' || str_starts_with($configured, 'YOUR_DATABASE_'))) {
        return $default;
    }
    return $configured;
};

$databasePassword = (string) $value('DB_PASS', '');
if ($hostinger !== [] && ($databasePassword === '' || str_starts_with($databasePassword, 'YOUR_DATABASE_'))) {
    $documentRoot = realpath($_SERVER['DOCUMENT_ROOT'] ?? '') ?: '';
    if (basename($documentRoot) === 'public_html') {
        $privateFile = dirname($documentRoot) . '/algoritha-deploy/local.php';
        if (is_file($privateFile) && realpath($privateFile) !== realpath($localFile)) {
            $databasePassword = (string) ((require $privateFile)['DB_PASS'] ?? $databasePassword);
        }
    }
    if ($databasePassword === '' || str_starts_with($databasePassword, 'YOUR_DATABASE_')) {
        $databasePassword = (string) ($local['DB_PASS'] ?? $databasePassword);
    }
}

return [
    'url' => $url,
    'secure' => $urlParts['scheme'] === 'https',
    'production' => $production,
    'indexable' => $production && filter_var($value('SITE_INDEXABLE', false), FILTER_VALIDATE_BOOL),
    'name' => 'Algoritha Security',
    'legal_name' => 'Algoritha Security Private Limited',
    'email' => 'triveni@algoritha.in',
    'phone' => '+91 96961 00100',
    'phone_link' => '+919696100100',
    'database' => [
        'host' => $databaseSetting('DB_HOST', '127.0.0.1'),
        'port' => (int) $value('DB_PORT', 3306),
        'name' => $databaseSetting('DB_NAME', 'algoritha'),
        'user' => $databaseSetting('DB_USER', 'algoritha'),
        'password' => $databasePassword,
        'enquiries_table' => (string) $value('DB_ENQUIRIES_TABLE', 'enquiries'),
        'ssl_ca' => (string) $value('DB_SSL_CA', ''),
    ],
];
