<?php

declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    exit(1);
}

$port = filter_var($argv[1] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1024, 'max_range' => 65535]]);
if ($port === false || $port === null) {
    fwrite(STDERR, "Usage: php bin/legacy-bridge.php LOOPBACK_PORT\n");
    exit(1);
}

$root = dirname(__DIR__);
$services = require $root . '/content/services.php';
$pages = require $root . '/php/routes.php';
$upstream = "http://127.0.0.1:{$port}";

$publicPaths = ['enquiry'];
foreach (array_keys($pages) as $path) {
    if ($path !== '/') {
        $publicPaths[] = preg_quote(trim($path, '/'), '~');
    }
}
$pagesPattern = implode('|', $publicPaths);

$publicAssets = [];
$documentRoot = $root . '/public/';
foreach (['assets', 'css', 'js'] as $directory) {
    $files = new RecursiveIteratorIterator(
        new RecursiveDirectoryIterator($documentRoot . $directory, FilesystemIterator::SKIP_DOTS)
    );
    foreach ($files as $file) {
        if ($file->isFile() && preg_match('/\.(?:css|js|webp|ico|png|woff2|mp4)$/D', $file->getFilename())) {
            $publicAssets[] = substr($file->getPathname(), strlen($documentRoot));
        }
    }
}
sort($publicAssets, SORT_STRING);
$assetPaths = implode('|', array_map(static fn (string $path): string => preg_quote($path, '~'), $publicAssets));

// Match only paths implemented by this release. Existing unrelated paths
// continue through the original virtual host and application.
echo "# Include in the existing HTTPS virtual host before any catch-all proxy.\n";
echo "ProxyPreserveHost On\n";
echo "ProxyPassMatch \"^(/(?:(?:index|home)(?:[.](?:html|php))?/?)?)$\" \"{$upstream}\$1\"\n";
echo "ProxyPassMatch \"^(/(?:{$pagesPattern})(?:/index[.](?:html|php)|[.](?:html|php))?/?)$\" \"{$upstream}\$1\"\n";
echo "ProxyPassMatch \"^(/(?:robots[.]txt|sitemap[.]xml))$\" \"{$upstream}\$1\"\n";
echo "ProxyPassMatch \"^(/(?:{$assetPaths}))$\" \"{$upstream}\$1\"\n";
echo "ProxyPassReverse / \"{$upstream}/\"\n";
