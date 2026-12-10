<?php

declare(strict_types=1);

function robotsFile(string $origin, bool $indexable): string
{
    $robots = "User-agent: *\nAllow: /\n";
    return $indexable ? $robots . "Sitemap: {$origin}/sitemap.xml\n" : $robots;
}

function sitemapFile(string $origin, array $pages): string
{
    $xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
    $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";

    foreach ($pages as $path => $page) {
        if (($page['indexable'] ?? true) && ($page['canonicalPath'] ?? $path) === $path) {
            $url = htmlspecialchars($origin . $path, ENT_QUOTES | ENT_XML1, 'UTF-8');
            $xml .= '  <url><loc>' . $url . "</loc></url>\n";
        }
    }

    return $xml . "</urlset>\n";
}

function pageMetadata(array $config, array $page, string $path): array
{
    $image = $page['shareImage'] ?? [
        'path' => 'forensics-wide.webp',
        'alt' => 'Server racks in a data centre',
        'width' => 1400,
        'height' => 875,
    ];

    return [
        'title' => $page['browserTitle'] ?? ($page['title'] . ' | ' . $config['name']),
        'description' => $page['description'],
        'url' => $config['url'] . ($page['canonicalPath'] ?? $path),
        'image' => ['url' => $config['url'] . '/assets/' . $image['path']] + $image,
    ];
}

function structuredData(array $config, array $page, array $seo): array
{
    $origin = $config['url'];
    $organisationId = $origin . '/#organization';
    $websiteId = $origin . '/#website';
    $organisation = [
        '@type' => 'Organization',
        '@id' => $organisationId,
        'name' => $config['name'],
        'legalName' => $config['legal_name'],
        'url' => $origin . '/',
        'email' => $config['email'],
        'telephone' => $config['phone_link'],
    ];
    $website = [
        '@type' => 'WebSite',
        '@id' => $websiteId,
        'url' => $origin . '/',
        'name' => $config['name'],
        'alternateName' => 'Algoritha',
        'inLanguage' => 'en-IN',
        'publisher' => ['@id' => $organisationId],
    ];

    if ($page['view'] === 'home') {
        return ['@context' => 'https://schema.org', '@graph' => [$organisation, $website]];
    }

    $url = $seo['url'];
    $webpage = [
        '@type' => match ($page['view']) {
            'about' => 'AboutPage',
            'contact' => 'ContactPage',
            'services' => 'CollectionPage',
            default => 'WebPage',
        },
        '@id' => $url . '#webpage',
        'url' => $url,
        'name' => $seo['title'],
        'description' => $seo['description'],
        'inLanguage' => 'en-IN',
        'isPartOf' => ['@id' => $websiteId],
    ];
    $graph = [$webpage];

    if ($page['view'] === 'service') {
        $serviceId = $url . '#service';
        $breadcrumbId = $url . '#breadcrumb';
        $graph[0]['mainEntity'] = ['@id' => $serviceId];
        $graph[0]['breadcrumb'] = ['@id' => $breadcrumbId];
        $graph[] = [
            '@type' => 'Service',
            '@id' => $serviceId,
            'name' => $page['title'],
            'description' => $seo['description'],
            'url' => $url,
            'image' => $seo['image']['url'],
            'provider' => $organisation,
        ];
        $graph[] = [
            '@type' => 'BreadcrumbList',
            '@id' => $breadcrumbId,
            'itemListElement' => [
                ['@type' => 'ListItem', 'position' => 1, 'name' => 'Our Services', 'item' => $origin . '/our-services/'],
                ['@type' => 'ListItem', 'position' => 2, 'name' => $page['title'], 'item' => $url],
            ],
        ];
    }

    return ['@context' => 'https://schema.org', '@graph' => $graph];
}
