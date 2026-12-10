<section class="about-orbit" id="about-orbit" data-about-orbit aria-labelledby="about-orbit-title">
    <div class="about-orbit-art" aria-hidden="true">
        <svg class="about-orbit-rings" viewBox="0 0 1200 360" fill="none">
            <path pathLength="1" d="M 155 360 A 470 470 0 0 1 1045 360"/>
            <path pathLength="1" d="M 267 360 A 365 365 0 0 1 933 360"/>
        </svg>
        <span class="about-orbit-item about-orbit-item-threats">Threat intelligence</span>
        <span class="about-orbit-item about-orbit-item-cyber">Cybersecurity</span>
        <span class="about-orbit-item about-orbit-item-forensics">Digital forensics</span>
        <span class="about-orbit-item about-orbit-item-risk">Risk &amp; compliance</span>
        <span class="about-orbit-item about-orbit-item-fraud">Fraud investigation</span>
        <span class="about-orbit-item about-orbit-item-mark"><img src="<?= e(asset('favicon.ico')) ?>" alt="" width="48" height="47" loading="lazy"></span>
    </div>
    <dl class="about-orbit-stats">
        <div><dt>Year founded</dt><dd><span data-orbit-count aria-hidden="true">2004</span><span class="sr-only">2004</span></dd></div>
        <div><dt>Service areas</dt><dd><span data-orbit-count aria-hidden="true"><?= e(count($services)) ?></span><span class="sr-only"><?= e(count($services)) ?></span></dd></div>
        <div><dt>Core disciplines</dt><dd><span data-orbit-count aria-hidden="true">3</span><span class="sr-only">3</span></dd></div>
    </dl>
    <h2 id="about-orbit-title">Security and investigations, working together.</h2>
    <div class="about-orbit-links">
        <a href="/our-services/cybersecurity/">Cybersecurity</a>
        <a href="/services/digital-forensics-incident-response/">Digital forensics</a>
        <a href="/services/fraud-risk-management-investigations/">Fraud investigation</a>
    </div>
</section>
