<?php

declare(strict_types=1);

function runSite(): void
{
    $root = dirname(__DIR__);
    $config = require $root . '/config/app.php';
    $services = require $root . '/content/services.php';
    $pages = require __DIR__ . '/routes.php';
    $method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
    [$requestedPath, $query] = array_pad(explode('?', $_SERVER['REQUEST_URI'] ?? '/', 2), 2, '');
    $path = cleanPagePath($requestedPath);
    $page = $pages[$path] ?? null;
    $hasEnquiry = $path === '/' || $path === '/contact-us/' || ($page['view'] ?? '') === 'service';
    header('Cache-Control: no-store');

    if ($config['secure'] && $config['production']) {
        header('Strict-Transport-Security: max-age=31536000');
    }
    if (!$config['indexable'] || !($page['indexable'] ?? true)) {
        header('X-Robots-Tag: noindex, nofollow');
    }

    $crawlPaths = [
        '/robots.txt' => 'text/plain; charset=utf-8',
        '/sitemap.xml' => 'application/xml; charset=utf-8',
    ];
    $allowed = $hasEnquiry ? ['GET', 'HEAD', 'POST'] : ['GET', 'HEAD'];

    if (!in_array($method, $allowed, true)) {
        http_response_code(405);
        header('Allow: ' . implode(', ', $allowed));
        header('Content-Type: text/plain; charset=utf-8');
        echo 'Method not allowed.';
        return;
    }

    if (isset($crawlPaths[$requestedPath])) {
        if ($requestedPath === '/sitemap.xml' && !$config['indexable']) {
            http_response_code(404);
            header('Content-Type: text/plain; charset=utf-8');
            if ($method !== 'HEAD') {
                echo "The sitemap is available on the indexable production site.\n";
            }
            return;
        }

        header('Content-Type: ' . $crawlPaths[$requestedPath]);
        header('Cache-Control: public, max-age=300');
        if ($method !== 'HEAD') {
            echo $requestedPath === '/robots.txt'
                ? robotsFile($config['url'], $config['indexable'])
                : sitemapFile($config['url'], $pages);
        }
        return;
    }

    $destination = $config['production'] ? ($page['canonicalPath'] ?? $path) : $path;
    if ($page !== null && $requestedPath !== $destination) {
        $query = preg_replace('/[\x00-\x20\x7f]/', '', $query);
        header('Location: ' . $destination . ($query !== '' ? '?' . $query : ''), true, 308);
        return;
    }

    $page ??= [
        'view' => '404',
        'title' => 'Page Not Found',
        'description' => 'The page you requested could not be found. Explore Algoritha Security services or contact our team for help.',
    ];
    $data = compact('config', 'services', 'page', 'path');
    $data['indexable'] = $config['indexable'] && isset($pages[$path]) && ($page['indexable'] ?? true) && $method !== 'POST';
    header('Content-Type: text/html; charset=utf-8');

    if (!isset($pages[$path])) {
        http_response_code(404);
        header('X-Robots-Tag: noindex');
    } elseif ($hasEnquiry) {
        if ($method === 'POST') {
            header('X-Robots-Tag: noindex');
        }
        if ($method !== 'HEAD') {
            require __DIR__ . '/Contact.php';
            $slug = $page['slug'] ?? '';
            $enquiryServices = isset($page['service']) ? $services + [$slug => $page['service']] : $services;
            $scopingForm = isset($page['service']['editorial']['formCopy']);
            $domains = $path === '/' ? require $root . '/content/enquiry-domains.php' : [];
            $enquiry = contactPage($method, $config, $enquiryServices, $path, $slug, $scopingForm, $domains);
            if ($path === '/') {
                $data['enquiry'] = $enquiry + compact('domains');
            } else {
                $data += $enquiry;
            }
        }
    } else {
        header('Cache-Control: public, max-age=300');
    }

    if ($method !== 'HEAD') {
        $data['seo'] = pageMetadata($config, $page, $path);
        if ($data['indexable']) {
            $data['structuredData'] = json_encode(
                structuredData($config, $page, $data['seo']),
                JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_THROW_ON_ERROR
            );
            $hash = base64_encode(hash('sha256', $data['structuredData'], true));
            header("Content-Security-Policy: default-src 'self'; base-uri 'self'; form-action 'self'; frame-ancestors 'none'; object-src 'none'; script-src 'self' 'sha256-$hash'");
        }
        view('layout', $data);
    }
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
