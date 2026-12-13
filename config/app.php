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

$hostConfigDir = null;
if ($hostinger !== [] && preg_match('~^(/.+?)/public_html(?:/|$)~', $_SERVER['DOCUMENT_ROOT'] ?? '', $hostRoot) === 1) {
    $hostConfigDir = $hostRoot[1] . '/algoritha-deploy';
}
$localConfigDir = dirname(realpath($localFile) ?: $localFile);
$hostSiteDir = $hostConfigDir !== null ? dirname($hostConfigDir) : null;
if ($hostinger !== [] && $hostSiteDir === null && basename($localConfigDir) === 'algoritha-deploy') {
    $hostSiteDir = dirname($localConfigDir);
}
$publicConfigDir = $hostSiteDir === null ? null : $hostSiteDir . '/public_html/config';
$privateDatabase = [];
$passwordState = $hostSiteDir === null ? 'PATH' : 'FILE';
foreach ([$publicConfigDir, $hostConfigDir, $localConfigDir, __DIR__] as $directory) {
    if ($directory === null || !is_file($directory . '/database.local.php')) {
        continue;
    }
    $databaseFile = $directory . '/database.local.php';
    if (!is_readable($databaseFile)) {
        $passwordState = 'PERMISSIONS';
        continue;
    }
    ob_start();
    try {
        $loaded = require $databaseFile;
    } catch (ParseError) {
        $loaded = null;
    } finally {
        ob_end_clean();
    }
    if (!is_array($loaded)) {
        $passwordState = 'FORMAT';
        continue;
    }
    $privateDatabase = $loaded;
    $passwordState = 'VALUE';
    break;
}

$databaseSetting = static function (string $key, mixed $fallback) use ($privateDatabase, $value, $hostinger): mixed {
    if (isset($privateDatabase[$key])) {
        return $privateDatabase[$key];
    }
    $default = $key !== 'DB_PASS' ? ($hostinger[$key] ?? $fallback) : $fallback;
    $configured = $value($key, $default);
    if ($key !== 'DB_PASS' && isset($hostinger[$key]) && is_string($configured)
        && (trim($configured) === '' || str_starts_with($configured, 'YOUR_DATABASE_'))
    ) {
        return $default;
    }
    return $configured;
};

$databasePassword = (string) $databaseSetting('DB_PASS', '');
if ($hostinger !== [] && !isset($privateDatabase['DB_PASS'])
    && ($databasePassword === '' || str_starts_with($databasePassword, 'YOUR_DATABASE_'))
) {
    if ($hostConfigDir !== null) {
        $privateFile = $hostConfigDir . '/local.php';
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
    'dashboard' => [
        'username' => trim((string) $value('DASHBOARD_USERNAME', '')),
        'password_hash' => (string) $value('DASHBOARD_PASSWORD_HASH', ''),
        'state_dir' => (string) $value('DASHBOARD_STATE_DIR', $localConfigDir . '/dashboard-state'),
    ],
    'database' => [
        'host' => (string) $databaseSetting('DB_HOST', '127.0.0.1'),
        'port' => (int) $databaseSetting('DB_PORT', 3306),
        'name' => (string) $databaseSetting('DB_NAME', 'algoritha'),
        'user' => (string) $databaseSetting('DB_USER', 'algoritha'),
        'password' => $databasePassword,
        'password_state' => $passwordState,
        'enquiries_table' => (string) $databaseSetting('DB_ENQUIRIES_TABLE', 'enquiries'),
        'ssl_ca' => (string) $databaseSetting('DB_SSL_CA', ''),
    ],
];
