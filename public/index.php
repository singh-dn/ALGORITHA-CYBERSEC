<?php

declare(strict_types=1);

ini_set('display_errors', '0');
if (str_starts_with($_SERVER['REQUEST_URI'] ?? '', '/algoritha-admin/')) {
    require dirname(__DIR__) . '/algoritha-admin/entry.php';
    return;
}

require dirname(__DIR__) . '/php/View.php';
require dirname(__DIR__) . '/php/Seo.php';

header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: DENY');
header('Referrer-Policy: strict-origin-when-cross-origin');
header("Content-Security-Policy: default-src 'self'; base-uri 'self'; form-action 'self'; frame-ancestors 'none'; object-src 'none'; script-src 'self'");

try {
    require dirname(__DIR__) . '/php/Http.php';
    runSite();
} catch (Throwable $error) {
    error_log('Algoritha website failed: ' . $error::class);
    http_response_code(500);
    header('X-Robots-Tag: noindex');
    header('Cache-Control: no-store');
    header('Content-Type: text/plain; charset=utf-8');
    echo 'The website is temporarily unavailable. Please try again shortly.';
}
