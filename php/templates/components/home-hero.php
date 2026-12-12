<section class="algoritha-pill-hero" aria-labelledby="algoritha-pill-title">
  <div class="aph-page">
    <div class="aph-backdrop" aria-hidden="true">
      <canvas id="algoritha-hero-grid"></canvas>
    </div>

    <div class="aph-hero aph-layout">
      <div class="aph-hero-copy" id="hero-content" tabindex="-1">
        <h1 class="aph-title" id="algoritha-pill-title">Cybersecurity<br><span>From Audit to Response</span></h1>
        <p class="aph-intro">Algoritha Security helps organisations assess risk through VAPT, red teaming and information security audits, monitor threats through managed SOC services, and investigate incidents through digital forensics and incident response (DFIR).</p>
        <div class="aph-actions">
          <a class="aph-button aph-button-primary" href="/contact-us/">
            <span>BOOK YOUR AUDIT</span>
            <span class="aph-button-subtitle">CONSULT WITH OUR EXPERTS</span>
          </a>
          <a class="aph-button" href="/our-services/">Explore Services</a>
        </div>
      </div>

      <div class="aph-feature">
        <p class="aph-feature-label">OFFENSIVE SECURITY</p>
        <h2 class="aph-feature-title">
          <span class="sr-only">Red Teaming, Penetration Testing and Adversary Emulation</span>
          <span class="aph-typewriter" aria-hidden="true">Red Teaming</span>
        </h2>
        <p class="aph-feature-intro">Find security gaps and see how your defences hold up under realistic conditions.</p>
      </div>

      <div class="aph-hero-aside">
        <div class="alg-certin-widget">
          <div class="alg-certin-stage aph-reference-wrap">
            <span class="aph-orbit" aria-hidden="true"></span>
            <span class="alg-certin-halo" aria-hidden="true"></span>
            <span class="alg-certin-tick" aria-hidden="true">
              <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3">
                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
              </svg>
            </span>
            <a class="alg-certin-card" href="https://www.cert-in.org.in/s2cMainServlet?pageid=CERTEMPANEL" target="_blank" rel="noopener">
              <span class="alg-certin-eyebrow">Official Empanelment</span>
              <span class="alg-certin-logo-wrap">
                <img class="alg-certin-logo-img" src="<?= e(asset('cert-in.png')) ?>" alt="CERT-In" width="507" height="124">
                <span class="alg-certin-agency">Indian Computer Emergency Response Team</span>
              </span>
              <span class="alg-certin-copy">
                <span class="alg-certin-headline">CERT-In Empanelled Company</span>
                <span class="alg-certin-subtext">Algoritha Security is officially empanelled with CERT-In</span>
              </span>
            </a>
          </div>
          <button type="button" class="alg-certin-ticker" aria-label="Pause CERT-In empanelment ticker" aria-pressed="false">
            <span class="alg-certin-ticker-mask">
              <span class="alg-certin-ticker-track" aria-hidden="true">
                <?php for ($copy = 0; $copy < 2; $copy++): ?>
                  <span class="alg-certin-ticker-item">
                    <span class="alg-certin-dot"></span>
                    CERT-In Empanelled Company • Ministry of Electronics &amp; Information Technology (MeitY), Government of India • Authorised Information Security Auditor •
                  </span>
                <?php endfor; ?>
              </span>
            </span>
          </button>
        </div>
      </div>

      <nav class="aph-service-links" aria-label="Explore Algoritha services">
        <a class="aph-button" href="/our-services/cybersecurity/">Cybersecurity</a>
        <a class="aph-button" href="/services/digital-forensics-incident-response/">Digital Forensics</a>
        <a class="aph-button" href="/services/managed-soc-threat-intelligence/">Threat Intelligence</a>
      </nav>
    </div>
  </div>
</section>
