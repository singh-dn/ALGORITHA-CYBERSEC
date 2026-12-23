<?php

declare(strict_types=1);

$pages = [
    '/' => [
        'view' => 'home',
        'title' => 'Cybersecurity & Digital Forensics',
        'description' => 'Algoritha Security helps organisations assess cyber risk, monitor threats and respond to incidents with security audits, managed SOC and digital forensics.',
    ],
    '/our-services/' => [
        'view' => 'services',
        'title' => 'Cybersecurity & Investigation Services',
        'description' => 'Explore DPDP compliance audits, AI governance, IS audits, security testing, managed SOC, digital forensics and more from Algoritha Security.',
        'shareImage' => [
            'path' => 'home-sections/services/images/directory-hero.webp',
            'alt' => 'Analysts working in a digital forensics laboratory',
            'width' => 1440,
            'height' => 810,
        ],
    ],
    '/about-us/' => [
        'view' => 'about',
        'title' => 'About Algoritha',
        'browserTitle' => 'About Algoritha Security | Cybersecurity & Forensics',
        'description' => 'Founded in 2004, Algoritha Security helps organisations in India assess cyber risks, examine digital evidence and investigate suspected fraud.',
    ],
    '/centre-for-police-technology/' => [
        'view' => 'centre',
        'title' => 'Centre for Police Technology',
        'description' => 'Learn how Algoritha Security’s Centre for Police Technology connects law enforcement with technology providers through assessments, demonstrations and training.',
    ],
    '/contact-us/' => [
        'view' => 'contact',
        'title' => 'Contact Us',
        'description' => 'Contact Algoritha Security to scope a security audit, VAPT, managed SOC, digital forensics or fraud investigation. Share your enquiry with our team.',
    ],
    '/algoritha-security-profile/' => [
        'view' => 'security-profile',
        'title' => 'Algoritha Security Profile',
        'browserTitle' => 'Algoritha | CERT-In Empanelled Cybersecurity Company Overview',
        'description' => 'Explore a comprehensive overview of Algoritha Security, a CERT-In empanelled organisation offering cybersecurity, audit, digital forensics and compliance services.',
        'indexable' => false,
        'hasEnquiry' => true,
    ],
    '/privacy/' => [
        'view' => 'privacy',
        'title' => 'Enquiry Privacy Notice',
        'description' => 'See what Algoritha Security collects when you submit a website enquiry, how we use those details and where to send questions about your information.',
    ],
];

foreach ($services as $slug => $service) {
    $pages[$service['path']] = [
        'view' => 'service',
        'title' => $service['title'],
        'browserTitle' => $service['browserTitle'],
        'description' => $service['seoDescription'] ?? $service['description'],
        'shareImage' => [
            'path' => 'home-sections/services/images/' . $slug . '.webp',
            'alt' => $service['shareImageAlt'] ?? $service['title'],
            'width' => 1440,
            'height' => 810,
        ],
        'service' => $service,
        'slug' => $slug,
    ];
}

$serviceAliases = [
    '/services/data-privacy-security-advisory/' => 'dpdp-compliance-data-privacy-audits',
    '/our-services/digital-forensics/' => 'digital-forensics-incident-response',
    '/our-services/red-teaming/' => 'vapt-red-teaming',
    '/our-services/threat-intelligence/' => 'managed-soc-threat-intelligence',
    '/our-services/fraud-investigation/' => 'fraud-risk-management-investigations',
    '/our-services/brand-protection/' => 'managed-soc-threat-intelligence',
    '/our-services/governance-risk-compliance/' => 'is-audit-regulatory-compliance',
];
foreach ($serviceAliases as $path => $slug) {
    $canonicalPath = $services[$slug]['path'];
    $pages[$path] = $pages[$canonicalPath] + compact('canonicalPath');
}

$pages['/our-services/red-teaming/editorial/'] = [
    'browserTitle' => 'Red Teaming Service Preview | Algoritha Security',
    'description' => 'View the editorial preview of Algoritha Security’s VAPT and red teaming service, including scoping, assessment outcomes and consultation options.',
    'indexable' => false,
] + $pages[$services['vapt-red-teaming']['path']];

// Keep earlier pages reachable where the new catalogue has no direct equivalent.
$legacyServices = require dirname(__DIR__) . '/content/legacy-services.php';
foreach (['cybersecurity', 'surveillance-technology'] as $slug) {
    $service = $legacyServices[$slug];
    $pages['/our-services/' . $slug . '/'] = [
        'view' => 'service',
        'title' => $service['title'],
        'browserTitle' => $service['browserTitle'],
        'description' => $service['seoDescription'],
        'service' => $service,
        'slug' => $slug,
        'indexable' => false,
    ];
}

return $pages;
