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
$output = $root . '/dist';
$form = [
    'fields' => array_fill_keys(['name', 'email', 'organisation', 'service', 'message'], ''),
    'errors' => [],
    'success' => false,
];
$homeEnquiry = ['domains' => require $root . '/content/enquiry-domains.php'];

function writePreviewFile(string $path, string $content): void
{
    $directory = dirname($path);
    if ((!is_dir($directory) && !mkdir($directory, 0755, true)) || file_put_contents($path, $content) === false) {
        throw new RuntimeException('Could not write preview file ' . $path);
    }
}

foreach ($pages + ['/404.html' => $fallback] as $path => $page) {
    $data = compact('config', 'services', 'page', 'path') + ['indexable' => false, 'preview' => true, 'enquiry' => $homeEnquiry] + $form;
    ob_start();
    view('layout', $data);
    $filename = $path === '/404.html' ? $path : $path . 'index.html';
    writePreviewFile($output . $filename, ob_get_clean());
}

foreach (['assets', 'css', 'js'] as $directory) {
    $source = $root . '/public/' . $directory . '/';
    foreach (new RecursiveIteratorIterator(new RecursiveDirectoryIterator($source, FilesystemIterator::SKIP_DOTS)) as $file) {
        if ($file->isFile()) {
            $relative = substr($file->getPathname(), strlen($source));
            writePreviewFile($output . '/' . $directory . '/' . $relative, file_get_contents($file->getPathname()));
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

writePreviewFile($output . '/_redirects', implode("\n", $redirects) . "\n");
writePreviewFile($output . '/robots.txt', robotsFile($config['url'], false));
if (is_file($output . '/sitemap.xml') && !unlink($output . '/sitemap.xml')) {
    throw new RuntimeException('Could not remove the old preview sitemap.');
}
fwrite(STDOUT, 'Preview generated in ' . $output . "\n");
