<?php foreach ($navigation as $url => $label): ?>
    <?php if ($url === '/our-services/'): ?>
        <div class="site-nav-service-entry">
            <a class="site-nav-link" href="<?= e($url) ?>"<?= $path === $url ? ' aria-current="page"' : (str_starts_with($path, $url) || str_starts_with($path, '/services/') ? ' data-current' : '') ?>><?= e($label) ?></a>
            <details class="site-nav-services">
                <summary class="site-nav-link site-nav-services-toggle">
                    <span class="sr-only">Browse services</span>
                    <span class="site-nav-chevron" aria-hidden="true"></span>
                </summary>
                <?php view('components/nav-services', compact('services', 'path', 'mobile')); ?>
            </details>
        </div>
    <?php else: ?>
        <a class="site-nav-link" href="<?= e($url) ?>"<?= $path === $url ? ' aria-current="page"' : '' ?>><?= e($label) ?></a>
    <?php endif; ?>
<?php endforeach; ?>
