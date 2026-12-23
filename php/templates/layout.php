<?php
if ($page['view'] === 'security-profile') {
    view('pages/security-profile', $data);
    return;
}

$seo = $seo ?? pageMetadata($config, $page, $path);
$socialImage = $seo['image'];
$home = $page['view'] === 'home';
$contact = $page['view'] === 'contact';
$about = $page['view'] === 'about';
$servicePage = $page['view'] === 'service';
$serviceTheme = $servicePage && isset($page['shareImage']) ? $page['slug'] : null;
$servicesDirectory = $page['view'] === 'services';
$useBlueFooter = $home || $contact || $about || $servicePage || $servicesDirectory;
?>
<!doctype html>
<html lang="en-IN">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($seo['title']) ?></title>
    <meta name="description" content="<?= e($seo['description']) ?>">
    <meta name="robots" content="<?= $indexable ? 'max-image-preview:large' : 'noindex, nofollow' ?>">
    <?php if ($indexable): ?>
        <link rel="canonical" href="<?= e($seo['url']) ?>">
    <?php endif; ?>
    <?php if ($page['view'] !== '404'): ?>
        <meta property="og:type" content="website">
        <meta property="og:locale" content="en_IN">
        <meta property="og:site_name" content="<?= e($config['name']) ?>">
        <meta property="og:title" content="<?= e($seo['title']) ?>">
        <meta property="og:description" content="<?= e($seo['description']) ?>">
        <meta property="og:url" content="<?= e($seo['url']) ?>">
        <meta property="og:image" content="<?= e($socialImage['url']) ?>">
        <meta property="og:image:alt" content="<?= e($socialImage['alt']) ?>">
        <meta property="og:image:width" content="<?= e($socialImage['width']) ?>">
        <meta property="og:image:height" content="<?= e($socialImage['height']) ?>">
        <meta name="twitter:card" content="summary_large_image">
        <meta name="twitter:title" content="<?= e($seo['title']) ?>">
        <meta name="twitter:description" content="<?= e($seo['description']) ?>">
        <meta name="twitter:image" content="<?= e($socialImage['url']) ?>">
        <meta name="twitter:image:alt" content="<?= e($socialImage['alt']) ?>">
    <?php endif; ?>
    <?php if (isset($structuredData)): ?>
        <script type="application/ld+json"><?= $structuredData ?></script>
    <?php endif; ?>
    <link rel="icon" href="<?= e(asset('algoritha-favicon.ico')) ?>">
    <link rel="preload" href="/assets/manrope-latin.woff2" as="font" type="font/woff2" crossorigin>
    <link rel="stylesheet" href="<?= e(asset('app.css')) ?>&amp;rev=3">
    <script src="<?= e(asset('app.js')) ?>" defer></script>
    <script type="module" src="<?= e(asset('page-scroll.js')) ?>"></script>
    <?php if ($home || $about): ?>
        <link rel="stylesheet" href="<?= e(asset('home-sections/sections.css')) ?>">
        <script type="module" src="<?= e(asset('home-sections/services/overview.js')) ?>"></script>
        <script type="module" src="<?= e(asset('home-sections/ai-discovery/globe.js')) ?>"></script>
    <?php endif; ?>
    <?php if ($about): ?>
        <script type="module" src="<?= e(asset('about-orbit.js')) ?>"></script>
        <script type="module" src="<?= e(asset('testimonials.js')) ?>"></script>
    <?php endif; ?>
    <?php if ($home): ?>
        <link rel="stylesheet" href="<?= e(asset('home-sections/hero-updates.css')) ?>&amp;rev=4">
        <script type="module" src="<?= e(asset('home-sections/hero-updates.js')) ?>"></script>
        <script type="module" src="<?= e(asset('home-hero.js')) ?>"></script>
        <script type="module" src="<?= e(asset('home-sections/domains/domains.js')) ?>"></script>
        <script type="module" src="<?= e(asset('home-sections/intro/ribbons.js')) ?>"></script>
        <script type="module" src="<?= e(asset('home-sections/services/carousel.js')) ?>"></script>
        <script type="module" src="<?= e(asset('home-sections/get-started/binary-motion.js')) ?>"></script>
        <script type="module" src="<?= e(asset('home-sections/assets/blue-wave.js')) ?>"></script>
    <?php endif; ?>
    <?php if ($servicePage): ?>
        <link rel="stylesheet" href="<?= e(asset('red-teaming/shared-sections.css')) ?>">
        <script src="<?= e(asset('red-teaming/assessment-brief.js')) ?>" defer></script>
        <link rel="stylesheet" href="<?= e(asset('red-teaming/editorial.css')) ?>&amp;rev=2">
        <script type="module" src="<?= e(asset('red-teaming/editorial-mesh.js')) ?>"></script>
    <?php endif; ?>
    <?php if ($servicesDirectory): ?>
        <link rel="stylesheet" href="<?= e(asset('services-directory.css')) ?>&amp;rev=2">
        <script type="module" src="<?= e(asset('services-directory.js')) ?>&amp;rev=3"></script>
    <?php endif; ?>
    <link rel="stylesheet" href="<?= e(asset('page-footer.css')) ?>">
    <script type="module" src="<?= e(asset('footer-matrix.js')) ?>"></script>
    <?php if ($home || $contact || $servicePage): ?>
        <script type="module" src="<?= e(asset(($preview ?? false) ? 'contact-preview.js' : 'enquiry.js')) ?>"></script>
    <?php endif; ?>
</head>
<body<?= $contact ? ' class="contact-page"' : '' ?><?php if ($serviceTheme !== null): ?> data-service="<?= e($serviceTheme) ?>"<?php endif; ?>>
    <a class="skip-link" href="<?= $home ? '#hero-content' : '#main' ?>">Skip to content</a>
    <?php view('components/header', compact('path', 'services')); ?>
    <main id="main" tabindex="-1"<?= $home || $about || $servicePage || $servicesDirectory ? '' : ' class="main-with-fixed-nav"' ?>>
        <?php view('pages/' . $page['view'], $data); ?>
    </main>
    <?php view($useBlueFooter ? 'components/home-footer' : 'components/footer', compact('config', 'home', 'services')); ?>
</body>
</html>
