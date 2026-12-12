<ul class="directory-grid" id="directory-results" data-directory-collection role="list">
    <?php foreach ($items as $slug => $service): ?>
        <?php $cardTitle = 'directory-title-' . $slug; ?>
        <li data-directory-card="<?= e($groups[$slug] ?? '') ?>">
            <a class="directory-card" href="<?= e($service['path']) ?>" aria-labelledby="<?= e($cardTitle) ?>">
                <div class="directory-card__media">
                    <img src="<?= e(asset('home-sections/services/images/' . $slug . '.webp')) ?>" alt="" width="1440" height="810" loading="lazy" decoding="async">
                </div>
                <div class="directory-card__body">
                    <h3 id="<?= e($cardTitle) ?>"><?= e($service['title']) ?></h3>
                    <p><?= e($service['description']) ?></p>
                    <span class="directory-card__link" aria-hidden="true">View service</span>
                </div>
            </a>
        </li>
    <?php endforeach; ?>
</ul>
