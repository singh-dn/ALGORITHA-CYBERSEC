<?php
$filters = [
    'all' => 'All services',
    'audit-advisory' => 'Audit & advisory',
    'testing-readiness' => 'Testing & readiness',
    'monitoring-response' => 'Monitoring & response',
    'forensics-investigations' => 'Forensics & investigations',
];
$groups = [
    'dpdp-compliance-data-privacy-audits' => 'audit-advisory',
    'ai-governance-risk-assessment-audits' => 'audit-advisory',
    'is-audit-regulatory-compliance' => 'audit-advisory',
    'vapt-red-teaming' => 'testing-readiness',
    'managed-soc-threat-intelligence' => 'monitoring-response',
    'digital-forensics-incident-response' => 'monitoring-response forensics-investigations',
    'cyber-crisis-drills-tabletop-exercises' => 'testing-readiness',
    'fraud-risk-management-investigations' => 'forensics-investigations',
    'digital-forensics-lab-setup' => 'forensics-investigations',
];
?>
<section class="directory-hero" aria-labelledby="directory-title">
    <div class="directory-shell directory-hero__inner">
        <div class="directory-hero__copy">
            <p class="directory-hero__label">Our services</p>
            <h1 id="directory-title">Cybersecurity, forensics and investigations</h1>
            <p>Assess your controls, monitor threats, respond to incidents and investigate suspected fraud with Algoritha Security.</p>
            <div class="directory-actions">
                <a class="directory-button directory-button--light" href="#service-directory">Browse services</a>
                <a class="directory-button directory-button--outline" href="/contact-us/#enquiry">Talk to our team</a>
            </div>
        </div>
        <figure class="directory-hero__media">
            <img src="<?= e(asset('home-sections/services/images/directory-hero.webp')) ?>" alt="" width="1440" height="810" fetchpriority="high" decoding="async">
        </figure>
    </div>
</section>
<section class="directory-catalog" id="service-directory" aria-labelledby="directory-catalog-title">
    <div class="directory-shell">
        <header class="directory-catalog__heading">
            <h2 id="directory-catalog-title">Find the right security support</h2>
            <p>Browse the full directory or narrow it down by what you need help with.</p>
        </header>
        <div class="directory-tools" data-directory-tools hidden>
            <div class="directory-filters" role="group" aria-label="Filter by service area">
                <?php foreach ($filters as $filter => $label): ?>
                    <button type="button" data-directory-filter="<?= e($filter) ?>" aria-pressed="<?= $filter === 'all' ? 'true' : 'false' ?>" aria-controls="directory-results"><?= e($label) ?></button>
                <?php endforeach; ?>
            </div>
            <p class="directory-count" data-directory-count role="status"><?= e(count($services)) ?> services</p>
        </div>
        <?php view('components/service-list', ['items' => $services, 'groups' => $groups]); ?>
    </div>
</section>
<section class="directory-contact" aria-labelledby="directory-contact-title">
    <div class="directory-shell directory-contact__panel">
        <div>
            <h2 id="directory-contact-title">Need help choosing a service?</h2>
            <p>Tell us what you need to secure, investigate or prepare for. We’ll help you scope the work.</p>
        </div>
        <a class="directory-button directory-button--dark" href="/contact-us/#enquiry">Discuss your requirements</a>
    </div>
</section>
