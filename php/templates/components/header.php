<?php
$navigation = [
    '/' => 'Home',
    '/our-services/' => 'Our Services',
    '/about-us/' => 'About',
];
$desktopNavigation = array_diff_key($navigation, ['/about-us/' => true]);
?>
<header class="site-nav" data-site-nav>
    <nav class="site-nav-bar" aria-label="Main navigation">
        <div class="site-nav-main">
            <a class="site-nav-brand" href="/" aria-label="Algoritha Security home">
                <img src="<?= e(asset('algoritha.png')) ?>" alt="Algoritha" width="600" height="104">
            </a>
            <div class="site-nav-desktop">
                <?php view('components/nav-links', ['navigation' => $desktopNavigation, 'mobile' => false] + compact('path', 'services')); ?>
            </div>
        </div>

        <div class="site-nav-actions">
            <a class="site-nav-link" href="/about-us/"<?= $path === '/about-us/' ? ' aria-current="page"' : '' ?>>About us</a>
            <a class="site-nav-contact" href="/contact-us/"<?= $path === '/contact-us/' ? ' aria-current="page"' : '' ?>>Contact us</a>
        </div>
        <details class="site-nav-drawer">
            <summary class="site-nav-toggle">
                <span class="sr-only">Navigation menu</span>
                <span class="site-nav-toggle-icon" aria-hidden="true"></span>
            </summary>
            <div class="site-nav-mobile">
                <?php view('components/nav-links', compact('navigation', 'path', 'services') + ['mobile' => true]); ?>
                <a class="site-nav-contact" href="/contact-us/"<?= $path === '/contact-us/' ? ' aria-current="page"' : '' ?>>Contact us</a>
            </div>
        </details>
    </nav>
</header>
