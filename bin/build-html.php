<?php

declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    exit(1);
}

$root = dirname(__DIR__);
require $root . '/php/View.php';
require $root . '/php/Seo.php';
$config = require $root . '/config/app.php';
$services = require $root . '/content/services.php';
$pages = require $root . '/php/routes.php';
$fallback = [
    'view' => '404',
    'title' => 'Page Not Found',
    'description' => 'The page you requested could not be found. Explore Algoritha Security services or contact our team for help.',
];
$preview = $preview ?? false;
$output = $root . ($preview ? '/dist' : '/html');
if (!$preview) {
    $config['url'] = 'https://algoritha.in';
}

function writeHtmlFile(string $path, string $content): void
{
    $directory = dirname($path);
    if ((!is_dir($directory) && !mkdir($directory, 0755, true)) || file_put_contents($path, $content) === false) {
        throw new RuntimeException('Could not write HTML file ' . $path);
    }
}

foreach ($pages + ['/404.html' => $fallback] as $path => $page) {
    $indexable = !$preview && isset($pages[$path]) && ($page['indexable'] ?? true)
        && ($page['canonicalPath'] ?? $path) === $path;
    $data = compact('config', 'services', 'page', 'path', 'indexable', 'preview');
    if ($indexable) {
        $data['structuredData'] = json_encode(
            structuredData($config, $page, pageMetadata($config, $page, $path)),
            JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_THROW_ON_ERROR
        );
    }
    ob_start();
    view('layout', $data);
    $filename = $path === '/404.html' ? $path : $path . 'index.html';
    writeHtmlFile($output . $filename, preg_replace('/^[ \t]+$/m', '', ob_get_clean()));
}

if (!$preview) {
    fwrite(STDOUT, 'HTML pages generated in ' . $output . "\n");
    return;
}

foreach (['assets', 'css', 'js'] as $directory) {
    $source = $root . '/public/' . $directory . '/';
    foreach (new RecursiveIteratorIterator(new RecursiveDirectoryIterator($source, FilesystemIterator::SKIP_DOTS)) as $file) {
        if ($file->isFile()) {
            $relative = substr($file->getPathname(), strlen($source));
            writeHtmlFile($output . '/' . $directory . '/' . $relative, file_get_contents($file->getPathname()));
        }
    }
}

$redirects = ['/home / 301', '/home/ / 301', '/index / 301', '/index/ / 301'];
foreach (array_keys($pages) as $path) {
    if ($path !== '/') {
        $redirects[] = rtrim($path, '/') . ' ' . $path . ' 301';
    }
    foreach (['html', 'php'] as $extension) {
        $redirects[] = $path . 'index.' . $extension . ' ' . $path . ' 301';
        $legacy = $path === '/' ? '/home' : rtrim($path, '/');
        $redirects[] = $legacy . '.' . $extension . ' ' . $path . ' 301';
    }
}

writeHtmlFile($output . '/_redirects', implode("\n", $redirects) . "\n");
writeHtmlFile($output . '/robots.txt', robotsFile($config['url'], false));
if (is_file($output . '/sitemap.xml') && !unlink($output . '/sitemap.xml')) {
    throw new RuntimeException('Could not remove the old preview sitemap.');
}
fwrite(STDOUT, 'Preview generated in ' . $output . "\n");
