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
        'host' => (string) $value('DB_HOST', '127.0.0.1'),
        'port' => (int) $value('DB_PORT', 3306),
        'name' => (string) $value('DB_NAME', 'algoritha'),
        'user' => (string) $value('DB_USER', 'algoritha'),
        'password' => (string) $value('DB_PASS', ''),
        'enquiries_table' => (string) $value('DB_ENQUIRIES_TABLE', 'enquiries'),
        'ssl_ca' => (string) $value('DB_SSL_CA', ''),
    ],
];
