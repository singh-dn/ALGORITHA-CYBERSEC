<?php

declare(strict_types=1);

// Serve only known public assets directly in PHP's development server.
$path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
if (is_string($path)
    && preg_match('~^/(?:assets|css|js)/(?:[a-z0-9-]+/)*[a-z0-9-]+\\.(?:css|js|webp|ico|png|svg|woff2|mp4)$~D', $path)
    && is_file(__DIR__ . $path)
) {
    return false;
}

require __DIR__ . '/index.php';
