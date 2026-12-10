<?php

declare(strict_types=1);

const ASSET_VERSION = '1.2.1';

function e(string|int $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function view(string $name, array $data = []): void
{
    extract($data, EXTR_SKIP);
    require __DIR__ . '/templates/' . $name . '.php';
}

function asset(string $filename): string
{
    $directory = match (pathinfo($filename, PATHINFO_EXTENSION)) {
        'css' => 'css',
        'js' => 'js',
        default => 'assets',
    };
    $path = '/' . $directory . '/' . $filename;
    if ($directory === 'css' || $directory === 'js') {
        return $path . '?v=' . ASSET_VERSION;
    }

    static $urls = [];

    return $urls[$path] ??= $path . '?v=' . substr(hash_file('sha256', dirname(__DIR__) . '/public' . $path), 0, 16);
}
