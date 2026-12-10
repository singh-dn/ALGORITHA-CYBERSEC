<?php foreach ($navigation as $url => $label): ?>
    <?php if ($url === '/our-services/'): ?>
        <details class="site-nav-services">
            <summary class="site-nav-link"<?= (str_starts_with($path, $url) || str_starts_with($path, '/services/')) ? ' data-current' : '' ?>>
                <?= e($label) ?>
                <span class="site-nav-chevron" aria-hidden="true"></span>
            </summary>
            <?php view('components/nav-services', compact('services', 'path', 'mobile')); ?>
        </details>
    <?php else: ?>
        <a class="site-nav-link" href="<?= e($url) ?>"<?= $path === $url ? ' aria-current="page"' : '' ?>><?= e($label) ?></a>
    <?php endif; ?>
<?php endforeach; ?>
