<?php
$filters = [
    'all' => 'All services',
    'audit-advisory' => 'Audit & advisory',
    'testing-readiness' => 'Testing & readiness',
    'monitoring-response' => 'Monitoring & response',
    'forensics-investigations' => 'Forensics & investigations',
    'other' => 'Other',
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
$otherServices = [
    'Surveillance Technology' => 'Assess and address unauthorised surveillance with technical surveillance countermeasures (TSCM) and bug sweeps.',
    'Threat Intelligence' => 'Gather open-source and dark web intelligence to identify threats relevant to your organisation.',
    'Cybersecurity' => 'Protect your organisation with round-the-clock threat monitoring and security measures tailored to your environment.',
    'Banking Fraud Investigation' => 'Examine suspected banking fraud through transaction reviews and analysis of financial and digital evidence.',
    'Insurance Fraud Investigation' => 'Review suspected insurance fraud for businesses, law firms and public agencies.',
    'Forensic Due Diligence' => 'Identify, collect and analyse digital records to support due diligence and document material findings.',
    'Litigation Support' => 'Organise and analyse evidence to help legal teams prepare and manage cases.',
    'Background Screening' => 'Verify claims and review relevant records about individuals and organisations within the agreed scope.',
    'Asset Tracing' => 'Trace assets and financial flows to support investigations and recovery efforts.',
    'Forensic Audit' => 'Examine financial records for irregularities and document the evidence behind your findings.',
    'Internal Investigation' => 'Investigate suspected misconduct or fraud by reviewing records, transactions and digital evidence.',
    'Brand Protection & IPR' => 'Identify suspected misuse of your brand and gather evidence to support intellectual property protection.',
    'GRC & eDiscovery' => 'Support governance, risk and compliance work and identify, preserve and review electronically stored information.',
    'Anti-Money Laundering & Counter-Terrorism Financing' => 'Examine suspicious financial activity, trace the movement of funds and document links between transactions.',
    'Digital Forensics Services' => 'Collect, preserve and analyse digital evidence to establish what happened and trace signs of compromise.',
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
                    <button type="button" data-directory-filter="<?= e($filter) ?>" aria-pressed="<?= $filter === 'all' ? 'true' : 'false' ?>" aria-controls="directory-results directory-other"><?= e($label) ?></button>
                <?php endforeach; ?>
            </div>
            <p class="directory-count" data-directory-count role="status"><?= e(count($services) + count($otherServices)) ?> services</p>
        </div>
        <?php view('components/service-list', ['items' => $services, 'groups' => $groups]); ?>
        <section class="directory-other" id="directory-other" data-directory-collection aria-labelledby="directory-other-title">
            <h3 id="directory-other-title">Other services</h3>
            <ul class="directory-grid" role="list">
                <?php foreach ($otherServices as $title => $description): ?>
                    <li data-directory-card="other">
                        <a class="directory-card" href="/contact-us/#enquiry">
                            <div class="directory-card__body">
                                <h4><?= e($title) ?></h4>
                                <p><?= e($description) ?></p>
                                <span class="directory-card__link">Contact us</span>
                            </div>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>
        </section>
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
