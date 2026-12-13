<?php

declare(strict_types=1);

function runSite(): void
{
    $root = dirname(__DIR__);
    $config = require $root . '/config/app.php';
    $services = require $root . '/content/services.php';
    $method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
    [$requestedPath, $query] = array_pad(explode('?', $_SERVER['REQUEST_URI'] ?? '/', 2), 2, '');
    $path = cleanPagePath($requestedPath);

    header('Cache-Control: no-store');
    if ($config['secure'] && $config['production']) {
        header('Strict-Transport-Security: max-age=31536000');
    }

    if ($path === '/admin/') {
        require __DIR__ . '/Dashboard.php';
        handleDashboard($config, $services, $method, $requestedPath);
        return;
    }

    $pages = require __DIR__ . '/routes.php';
    $page = $pages[$path] ?? null;
    $enquiryEndpoint = $path === '/enquiry/';
    $hasEnquiry = $page !== null && pageHasEnquiry($path, $page);
    $indexable = $config['indexable'] && $page !== null && ($page['indexable'] ?? true);
    $allowed = $enquiryEndpoint || $hasEnquiry ? ['GET', 'HEAD', 'POST'] : ['GET', 'HEAD'];

    if (!$indexable) {
        header('X-Robots-Tag: noindex, nofollow');
    }

    if (!in_array($method, $allowed, true)) {
        http_response_code(405);
        header('Allow: ' . implode(', ', $allowed));
        header('Content-Type: text/plain; charset=utf-8');
        echo 'Method not allowed.';
        return;
    }

    if ($requestedPath === '/robots.txt' || $requestedPath === '/sitemap.xml') {
        if ($requestedPath === '/sitemap.xml' && !$config['indexable']) {
            http_response_code(404);
            header('Content-Type: text/plain; charset=utf-8');
            if ($method !== 'HEAD') {
                echo "The sitemap is available on the indexable production site.\n";
            }
            return;
        }

        $robots = $requestedPath === '/robots.txt';
        header($robots ? 'Content-Type: text/plain; charset=utf-8' : 'Content-Type: application/xml; charset=utf-8');
        header('Cache-Control: public, max-age=300');
        if ($method !== 'HEAD') {
            echo $robots ? robotsFile($config['url'], $config['indexable']) : sitemapFile($config['url'], $pages);
        }
        return;
    }

    $destination = $config['production'] ? ($page['canonicalPath'] ?? $path) : $path;
    if (($page !== null || $enquiryEndpoint) && $requestedPath !== $destination) {
        $query = preg_replace('/[\x00-\x20\x7f]/', '', $query);
        header('Location: ' . $destination . ($query !== '' ? '?' . $query : ''), true, 308);
        return;
    }

    if ($enquiryEndpoint || ($hasEnquiry && $method === 'POST')) {
        header('X-Robots-Tag: noindex');
        if ($method !== 'HEAD') {
            require __DIR__ . '/Contact.php';
            handleEnquiry($method, $config, $services, $pages, $enquiryEndpoint ? null : $path);
        }
        return;
    }

    header('Content-Type: text/html; charset=utf-8');
    if ($page === null) {
        http_response_code(404);
    } else {
        header('Cache-Control: public, max-age=300');
    }
    if ($method === 'HEAD') {
        return;
    }

    $file = $root . '/html' . ($page === null ? '/404.html' : $path . 'index.html');
    $html = file_get_contents($file);
    if ($html === false) {
        throw new RuntimeException('Could not read a static page.');
    }
    if (preg_match('~<script type="application/ld\+json">(.*?)</script>~s', $html, $schema) === 1) {
        $hash = base64_encode(hash('sha256', $schema[1], true));
        header("Content-Security-Policy: default-src 'self'; base-uri 'self'; form-action 'self'; frame-ancestors 'none'; object-src 'none'; script-src 'self' 'sha256-$hash'");
    }
    echo $html;
}

function pageHasEnquiry(string $path, array $page): bool
{
    return $path === '/' || $path === '/contact-us/' || $page['view'] === 'service';
}

function cleanPagePath(string $path): string
{
    $path = trim($path, '/');
    if ($path === '' || preg_match('~^(?:index|home)(?:\.(?:html|php))?$~i', $path)) {
        return '/';
    }

    $path = preg_replace('~/index\.(?:html|php)$~i', '', $path);
    $path = preg_replace('~(?<=[a-z0-9-])\.(?:html|php)$~i', '', $path);

    return '/' . $path . '/';
}
