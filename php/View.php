<?php

declare(strict_types=1);

function e(string|int $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function view(string $name, array $data = []): void
{
    extract($data, EXTR_SKIP);
    require dirname(__DIR__) . '/html/' . $name . '.php';
}

function asset(string $filename): string
{
    $directory = match (pathinfo($filename, PATHINFO_EXTENSION)) {
        'css' => 'css',
        'js' => 'js',
        default => 'assets',
    };
    $path = '/' . $directory . '/' . $filename;
    static $urls = [];

    return $urls[$path] ??= $path . '?v=' . substr(hash_file('sha256', dirname(__DIR__) . '/public' . $path), 0, 16);
}
