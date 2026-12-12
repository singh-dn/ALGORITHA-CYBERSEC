<?php
$groups = [
    'Security and risk' => ['dpdp-compliance-data-privacy-audits', 'ai-governance-risk-assessment-audits', 'is-audit-regulatory-compliance', 'vapt-red-teaming', 'managed-soc-threat-intelligence', 'cyber-crisis-drills-tabletop-exercises'],
    'Forensics and investigations' => ['digital-forensics-incident-response', 'fraud-risk-management-investigations', 'digital-forensics-lab-setup'],
];
?>
<div class="site-nav-services-panel">
    <?php foreach ($groups as $heading => $slugs): ?>
        <div class="site-nav-group">
            <p><?= e($heading) ?></p>
            <ul>
                <?php foreach ($slugs as $slug): ?>
                    <?php $url = $services[$slug]['path']; ?>
                    <li><a href="<?= e($url) ?>"<?= $path === $url ? ' aria-current="page"' : '' ?>><?= e($services[$slug]['title']) ?></a></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endforeach; ?>

    <div class="site-nav-service-actions">
        <?php if ($mobile): ?>
            <a class="site-nav-service-index" href="/our-services/"<?= $path === '/our-services/' ? ' aria-current="page"' : '' ?>>Explore all services</a>
        <?php else: ?>
            <a class="site-nav-preview" href="/our-services/"<?= $path === '/our-services/' ? ' aria-current="page"' : '' ?>>
                <img src="<?= e(asset('forensics-mobile.webp')) ?>" alt="" loading="lazy">
                <span>Explore all services</span>
            </a>
        <?php endif; ?>
        <a class="site-nav-service-index" href="/our-services/#directory-other">Other Services</a>
    </div>
</div>
