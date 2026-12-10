<section class="contact-section" aria-labelledby="contact-title">
    <div class="contact-watermark" aria-hidden="true">CONTACT</div>
    <div class="contact-shell">
        <div class="contact-copy">
            <p class="contact-kicker">Contact us</p>
            <h1 id="contact-title">Let’s talk<br><em>security.</em></h1>
            <p class="contact-intro">Tell us what you’re dealing with. We’ll help you find the right support for cybersecurity, digital forensics or an investigation.</p>

            <a class="button contact-jump" href="#enquiry">Share your requirements</a>
            <div class="contact-channels">
                <a class="contact-channel" href="mailto:<?= e($config['email']) ?>">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                        <rect x="3" y="5" width="18" height="14" rx="2"/>
                        <path d="m4 7 8 6 8-6"/>
                    </svg>
                    <span><span class="contact-channel-label">Email us</span><?= e($config['email']) ?></span>
                </a>
                <a class="contact-channel" href="tel:<?= e($config['phone_link']) ?>">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M8 3H5a2 2 0 0 0-2 2c0 8.8 7.2 16 16 16a2 2 0 0 0 2-2v-3l-5-2-2 2a11 11 0 0 1-6-6l2-2-2-5Z"/>
                    </svg>
                    <span><span class="contact-channel-label">Call us</span><?= e($config['phone']) ?></span>
                </a>
            </div>
        </div>

        <div id="enquiry" class="contact-panel" tabindex="-1">
            <p class="contact-kicker">Project enquiry</p>
            <h2>Tell us what<br class="contact-form-break"> you need.</h2>
            <p class="contact-form-intro">Share a brief overview and the best email address to reach you.</p>
            <?php view('components/enquiry-form', compact('config', 'services', 'fields', 'errors', 'success') + [
                'preview' => $preview ?? false,
                'csrf' => $csrf ?? '',
            ]); ?>
        </div>
    </div>
</section>
<section class="contact-overview" aria-labelledby="contact-overview-title">
    <div class="contact-shell contact-overview-shell">
        <h2 id="contact-overview-title">Security support for the decisions ahead.</h2>

        <div class="contact-overview-intro">
            <h3>Our mission is to make complex security and investigation work easier to act on.</h3>
            <div class="contact-overview-copy">
                <p>Algoritha helps organisations assess cyber risks, examine digital evidence and investigate suspected fraud. We work with security, legal and investigation teams to understand the issue and identify what needs attention first.</p>
                <p>If you’re strengthening controls, responding to an incident or reviewing records for an investigation, tell us what prompted the enquiry and what you need to decide. That gives us a starting point for discussing the scope of the work.</p>
            </div>
        </div>

        <div class="contact-overview-cards">
            <div class="contact-overview-card contact-overview-card-feature">
                <strong class="contact-overview-number"><?= e(count($services)) ?></strong>
                <h3>Service areas</h3>
                <p>From cybersecurity and digital forensics to fraud investigation, brand protection and compliance.</p>
            </div>
            <div class="contact-overview-card contact-overview-card-brief">
                <h3>Start with a brief</h3>
                <p>Tell us the issue, the outcome you need and any key dates.</p>
            </div>
            <div class="contact-overview-card contact-overview-card-founded">
                <strong class="contact-overview-number">2004</strong>
                <p>Year founded</p>
            </div>
            <div class="contact-overview-card contact-overview-card-services">
                <h3>Find the right expertise</h3>
                <p>See what each service covers before you get in touch.</p>
                <a href="/our-services/">Explore services</a>
            </div>
        </div>
    </div>
</section>
<section class="contact-commitment" aria-labelledby="contact-commitment-title">
    <div class="contact-shell contact-commitment-shell">
        <h2 id="contact-commitment-title">Our Commitment to Excellence</h2>
        <div class="contact-commitment-cards">
            <div class="contact-overview-card contact-commitment-card">
                <h3>Clear priorities</h3>
                <p>We start with the decision your team needs to make and define the work around it.</p>
                <p class="contact-commitment-keyword" aria-hidden="true">Scope.</p>
            </div>
            <div class="contact-overview-card contact-commitment-card contact-commitment-card-feature">
                <p class="contact-commitment-keyword" aria-hidden="true">Evidence.</p>
                <h3>Evidence-led analysis</h3>
                <p>We explain what the available evidence supports, where gaps remain and what may need further review.</p>
            </div>
            <div class="contact-overview-card contact-commitment-card">
                <h3>Practical recommendations</h3>
                <p>We set out next steps your team can prioritise and put into practice.</p>
                <p class="contact-commitment-keyword" aria-hidden="true">Action.</p>
            </div>
        </div>
    </div>
</section>
