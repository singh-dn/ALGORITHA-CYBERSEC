<!doctype html>
<html lang="en-IN">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex,nofollow,noarchive">
<meta name="referrer" content="no-referrer">
<title><?= e($page['browserTitle']) ?></title>
<meta name="description" content="<?= e($page['description']) ?>">
<meta property="og:title" content="<?= e($page['title']) ?>">
<meta property="og:description" content="<?= e($page['description']) ?>">
<meta property="og:type" content="website">
<meta property="og:url" content="<?= e($config['url'] . $path) ?>">
<meta property="og:image" content="<?= e($config['url'] . asset('security-profile/banner.png')) ?>">
<link rel="icon" href="<?= e(asset('algoritha-favicon.ico')) ?>">
<link rel="stylesheet" href="<?= e(asset('security-profile.css')) ?>">
<link rel="stylesheet" href="<?= e(asset('page-footer.css')) ?>">
<script defer src="<?= e(asset('security-profile.js')) ?>"></script>
<script type="module" src="<?= e(asset('footer-matrix.js')) ?>"></script>
<script type="module" src="<?= e(asset($preview ? 'contact-preview.js' : 'enquiry.js')) ?>"></script>
</head>
<body>
<main id="main" class="profile">
  <header class="wrap mast">
    <img src="<?= e(asset('security-profile/brand.png')) ?>" alt="Algoritha">
    <div class="credentials">
      <span><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 2c2 0 2.5 1.7 4.4 1.7a4 4 0 0 1 3.9 3.9c0 1.9 1.7 2.4 1.7 4.4s-1.7 2.5-1.7 4.4a4 4 0 0 1-3.9 3.9c-1.9 0-2.4 1.7-4.4 1.7s-2.5-1.7-4.4-1.7a4 4 0 0 1-3.9-3.9C3.7 14.5 2 14 2 12s1.7-2.5 1.7-4.4a4 4 0 0 1 3.9-3.9C9.5 3.7 10 2 12 2Z"/><path d="m8 12 3 3 5-6"/></svg> CERT-In-Empanelled Auditor</span>
      <a class="touch" href="#contact">Get in touch <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14m-6-6 6 6-6 6"/></svg></a>
    </div>
  </header>
  <section class="hero" aria-labelledby="headline">
    <img class="art" src="<?= e(asset('security-profile/banner.png')) ?>" fetchpriority="high" alt="">
    <div class="wrap">
      <p class="eyebrow">India's Trusted Partner for</p>
      <h1 id="headline">Cyber Audit, Defence,<br> Compliance and<br> <span>Digital Resilience</span></h1>
      <div class="actions">
        <a class="button primary" href="#services">Explore services <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14m-6-6 6 6-6 6"/></svg></a>
        <a class="button secondary" href="#platforms"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="3" width="7" height="7" rx="1.5"/><rect x="3" y="14" width="7" height="7" rx="1.5"/><rect x="14" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="14" width="7" height="7" rx="1.5"/></svg> Our platforms</a>
      </div>
    </div>
  </section>
  <section id="platforms" class="section platforms" aria-labelledby="product-title">
    <div class="wrap">
      <div class="row">
        <div>
          <h2 id="product-title">Our Product <span>Platforms</span></h2>
          <p class="tagline">AI-Powered. Integrated. India-Ready.</p>
        </div>
        <div class="slide-controls controls">
          <button class="expand" aria-expanded="false" aria-controls="product-list">View all 9</button>
          <button class="round prev" aria-label="Previous platforms"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14m-6-6 6 6-6 6"/></svg></button>
          <button class="round next" aria-label="Next platforms"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14m-6-6 6 6-6 6"/></svg></button>
        </div>
      </div>
      <ul id="product-list" class="product-list" aria-label="Platforms">
          <li class="product">
            <img src="<?= e(asset('security-profile/product-1.png')) ?>" alt="">
            <h3>AlgoCISO<sup>TM</sup></h3>
            <p>AI-Powered CISO Copilot</p>
          </li>
          <li class="product">
            <img src="<?= e(asset('security-profile/product-2.png')) ?>" alt="">
            <h3>AlgoPrivacy<sup>TM</sup></h3>
            <p>Data Privacy &amp; Consent Management (DPDP Compliance)</p>
          </li>
          <li class="product">
            <img src="<?= e(asset('security-profile/product-3.png')) ?>" alt="">
            <h3>AlgoAudit<sup>TM</sup></h3>
            <p>Cyber Audit &amp; Continuous Compliance</p>
          </li>
          <li class="product">
            <img src="<?= e(asset('security-profile/product-4.png')) ?>" alt="">
            <h3>AlgoSOC<sup>TM</sup></h3>
            <p>Security Operations &amp; Threat Management</p>
          </li>
          <li class="product">
            <img src="<?= e(asset('security-profile/product-5.png')) ?>" alt="">
            <h3>AlgoLab<sup>TM</sup></h3>
            <p>Digital Forensics, Malware Analysis &amp; Cyber Investigation</p>
          </li>
          <li class="product">
            <img src="<?= e(asset('security-profile/product-6.png')) ?>" alt="">
            <h3>AlgoCops<sup>TM</sup></h3>
            <p>Cybercrime Investigation &amp; Policing Platform</p>
          </li>
          <li class="product">
            <img src="<?= e(asset('security-profile/product-7.png')) ?>" alt="">
            <h3>Algo<span>CQ</span><sup>TM</sup></h3>
            <p>Cyber Quotient Platform – Assess, Benchmark &amp; Improve Cyber Maturity</p>
          </li>
          <li class="product">
            <img src="<?= e(asset('security-profile/product-8.png')) ?>" alt="">
            <h3>AlgoRange<sup>TM</sup></h3>
            <p>Red Team | Blue Team Attack Simulation, Defence &amp; Training &amp; Capacity Building</p>
          </li>
          <li class="product">
            <img src="<?= e(asset('security-profile/product-9.png')) ?>" alt="">
            <h3>AlgoSkill<sup>TM</sup></h3>
            <p>Cyber Training &amp; Capacity Building</p>
          </li>
      </ul>
      <div class="pagination controls"></div>
      <p class="visually-hidden" aria-live="polite" id="visible-products"></p>
    </div>
  </section>
  <section class="section company wrap" id="company">
    <div class="about">
      <h2>Company <span>Profile</span></h2>
      <p>Algoritha Security Pvt. Ltd. (established in Lucknow in 2004) is a CERT-In-empanelled information security auditing organisation offering end-to-end cybersecurity, audit, compliance, digital resilience, fraud investigation, digital forensics and eDiscovery solutions.</p>
          <p>We help enterprises, financial institutions, government organisations, police and other law enforcement agencies (LEAs) prevent and detect cyber threats, investigate cybercrime and fraud, and respond to and recover from cyber incidents while meeting Indian regulatory and global compliance requirements.</p>
    </div>
    <div class="facts">
      <h3>Key Highlights</h3>
      <ul>
        <li><img src="<?= e(asset('security-profile/key-1.png')) ?>" alt="" loading="lazy"><span>Established 2004</span></li>
        <li><img src="<?= e(asset('security-profile/key-2.png')) ?>" alt="" loading="lazy"><span>CERT-In Empanelled Auditor</span></li>
        <li><img src="<?= e(asset('security-profile/key-3.png')) ?>" alt="" loading="lazy"><span>20+ Years of Domain Expertise</span></li>
        <li><img src="<?= e(asset('security-profile/key-4.png')) ?>" alt="" loading="lazy"><span>End-to-End Cyber &amp; Audit Capabilities</span></li>
        <li><img src="<?= e(asset('security-profile/key-5.png')) ?>" alt="" loading="lazy"><span>Experienced Multidisciplinary Team</span></li>
        <li><img src="<?= e(asset('security-profile/key-6.png')) ?>" alt="" loading="lazy"><span>Serving BFSI, Government, CII &amp; Enterprises</span></li>
      </ul>
    </div>
  </section>
  <section class="section band">
    <div class="wrap twin">
      <div><h2>Our Expertise</h2><ul><li>Cybersecurity advisory and managed services</li><li>Regulatory and technology audits (RBI, SEBI, IRDAI, PFRDAI, CERT-In &amp; others)</li><li>Threat detection, incident response and forensics</li><li>AI, cloud, data privacy (DPDP Act) and quantum readiness</li><li>Cyber crisis simulation and cyber resilience programmes</li></ul></div>
      <div><h2>Key Differentiators</h2><ul><li>CERT-In-Empanelled audit expertise and regulatory alignment</li><li>Integrated audit, SOC, forensics and compliance capabilities</li><li>India-specific threat intelligence and real-world experience</li><li>AI-enabled, tool-agnostic and outcome-driven approach</li><li>Proven experience across BFSI, CII, government and large enterprises</li></ul></div>
    </div>
  </section>
  <section class="section wrap services" id="services" aria-labelledby="service-title">
    <div class="row">
      <div>
        <h2 id="service-title">Our 24 <span>Service Categories</span></h2>
        <p class="tagline">Comprehensive. Compliant. India-Focused.</p>
      </div>
      <label class="search controls"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="10.5" cy="10.5" r="7"/><path d="m16 16 5 5"/></svg><input type="search" placeholder="Search services" aria-label="Search services"></label>
    </div>
    <p class="results" aria-live="polite"></p>
    <ul class="service-list">
          <li><img src="<?= e(asset('security-profile/service-01.png')) ?>" alt="" loading="lazy"><div><h3>Regulatory &amp; Statutory Audits</h3><p>(CERT-In, RBI, IRDAI, SEBI)</p></div></li>
          <li><img src="<?= e(asset('security-profile/service-02.png')) ?>" alt="" loading="lazy"><div><h3>Vulnerability Assessment &amp; Penetration Testing</h3><p>(VAPT)</p></div></li>
          <li><img src="<?= e(asset('security-profile/service-03.png')) ?>" alt="" loading="lazy"><div><h3>Managed Security &amp; SOC Services</h3><p>(MDR, XDR, MITRE ATT&amp;CK, Bot Protection)</p></div></li>
          <li><img src="<?= e(asset('security-profile/service-04.png')) ?>" alt="" loading="lazy"><div><h3>Digital Forensics, Incident Response (DFIR) &amp; eDiscovery</h3><p>(Malware Forensics, Email Forensics, Damaged Media Forensics, Ransomware Investigation &amp; Recovery)</p></div></li>
          <li><img src="<?= e(asset('security-profile/service-05.png')) ?>" alt="" loading="lazy"><div><h3>AI Governance, Risk &amp; Assurance</h3></div></li>
          <li><img src="<?= e(asset('security-profile/service-06.png')) ?>" alt="" loading="lazy"><div><h3>Data Privacy &amp; Protection</h3><p>(DPDP Compliance)</p></div></li>
          <li><img src="<?= e(asset('security-profile/service-07.png')) ?>" alt="" loading="lazy"><div><h3>Cloud, Network &amp; Infrastructure Security</h3></div></li>
          <li><img src="<?= e(asset('security-profile/service-08.png')) ?>" alt="" loading="lazy"><div><h3>Application, API &amp; Mobile Security</h3><p>(DevSecOps, CI/CD Security)</p></div></li>
          <li><img src="<?= e(asset('security-profile/service-09.png')) ?>" alt="" loading="lazy"><div><h3>Identity Security, Biometrics &amp; Zero Trust</h3><p>(Device Intelligence, Behavioural Biometrics)</p></div></li>
          <li><img src="<?= e(asset('security-profile/service-10.png')) ?>" alt="" loading="lazy"><div><h3>Information Security Governance &amp; Compliance</h3><p>(ISO/IEC 27001, NIST, PCI DSS)</p></div></li>
          <li><img src="<?= e(asset('security-profile/service-11.png')) ?>" alt="" loading="lazy"><div><h3>Third-Party &amp; Supply Chain Security</h3></div></li>
          <li><img src="<?= e(asset('security-profile/service-12.png')) ?>" alt="" loading="lazy"><div><h3>Cyber Crisis Management &amp; Resilience</h3><p>(Cyber Crisis Drills, TTEx, CCMP, BCP &amp; DR)</p></div></li>
          <li><img src="<?= e(asset('security-profile/service-13.png')) ?>" alt="" loading="lazy"><div><h3>Physical Security &amp; Surveillance</h3><p>(CCTV Surveillance, Fire Detection, Access Control)</p></div></li>
          <li><img src="<?= e(asset('security-profile/service-14.png')) ?>" alt="" loading="lazy"><div><h3>Technical Surveillance Countermeasures</h3><p>(TSCM)</p></div></li>
          <li><img src="<?= e(asset('security-profile/service-15.png')) ?>" alt="" loading="lazy"><div><h3>OT, IoT, ICS, SCADA &amp; Critical Infrastructure Security</h3></div></li>
          <li><img src="<?= e(asset('security-profile/service-16.png')) ?>" alt="" loading="lazy"><div><h3>Cyber Threat Intelligence &amp; Digital Risk Protection</h3><p>(OSINT, Dark Web Monitoring, Disinformation Threat Mitigation)</p></div></li>
          <li><img src="<?= e(asset('security-profile/service-17.png')) ?>" alt="" loading="lazy"><div><h3>Financial Crime &amp; Regulatory Risk Compliance</h3><p>(AML, CTF, KYC, EWS)</p></div></li>
          <li><img src="<?= e(asset('security-profile/service-18.png')) ?>" alt="" loading="lazy"><div><h3>AI-Powered Fraud Risk &amp; Forensic Audits</h3><p>(Blockchain Analytics, Cryptocurrency Forensics)</p></div></li>
          <li><img src="<?= e(asset('security-profile/service-19.png')) ?>" alt="" loading="lazy"><div><h3>Post-Quantum Cryptography &amp; Crypto-Agility</h3><p>(PQC &amp; CBOM)</p></div></li>
          <li><img src="<?= e(asset('security-profile/service-20.png')) ?>" alt="" loading="lazy"><div><h3>Generative &amp; Agentic AI Security</h3><p>(LLM, MCP, RAG)</p></div></li>
          <li><img src="<?= e(asset('security-profile/service-21.png')) ?>" alt="" loading="lazy"><div><h3>Advanced Adversary Simulation &amp; Cyber Deception</h3><p>(Red Teaming, TLPT, BAS)</p></div></li>
          <li><img src="<?= e(asset('security-profile/service-22.png')) ?>" alt="" loading="lazy"><div><h3>Cyber Risk Quantification &amp; Cyber Insurance</h3></div></li>
          <li><img src="<?= e(asset('security-profile/service-23.png')) ?>" alt="" loading="lazy"><div><h3>Digital Trust &amp; Synthetic Media Forensics</h3><p>(Facial Forensics, Deepfake Detection, CSAM Detection)</p></div></li>
          <li><img src="<?= e(asset('security-profile/service-24.png')) ?>" alt="" loading="lazy"><div><h3>Continuous Security &amp; Compliance Assurance</h3><p>(CTEM, CCM)</p></div></li>
    </ul>
    <div class="defence">
      <h3>Defence &amp; National Security</h3>
      <ul class="service-list">
          <li><img src="<?= e(asset('security-profile/service-25.png')) ?>" alt="" loading="lazy"><div><h3>Defence, Aerospace &amp; Counter-UAS Security</h3><p>(Drones, UAVs, Anti-Drone Systems, Air Defence Radar &amp; Airspace Security)</p></div></li>
          <li><img src="<?= e(asset('security-profile/service-26.png')) ?>" alt="" loading="lazy"><div><h3>National Security, Intelligence &amp; Information Warfare</h3></div></li>
          <li><img src="<?= e(asset('security-profile/service-27.png')) ?>" alt="" loading="lazy"><div><h3>Naval, Maritime &amp; Undersea Infrastructure Security</h3></div></li>
      </ul>
    </div>
  </section>
  <section class="section industries">
    <div class="wrap">
      <h2>Industry <span>Focus</span></h2>
      <ul>
        <li><img src="<?= e(asset('security-profile/industry-1.png')) ?>" alt="" loading="lazy"><span>BFSI (Banks, NBFCs, Insurers)</span></li>
        <li><img src="<?= e(asset('security-profile/industry-2.png')) ?>" alt="" loading="lazy"><span>Critical Information Infrastructure (CII)</span></li>
        <li><img src="<?= e(asset('security-profile/industry-3.png')) ?>" alt="" loading="lazy"><span>Government &amp; Law Enforcement</span></li>
        <li><img src="<?= e(asset('security-profile/industry-4.png')) ?>" alt="" loading="lazy"><span>Telecom &amp; Digital Services</span></li>
        <li><img src="<?= e(asset('security-profile/industry-5.png')) ?>" alt="" loading="lazy"><span>Healthcare &amp; Life Sciences</span></li>
        <li><img src="<?= e(asset('security-profile/industry-6.png')) ?>" alt="" loading="lazy"><span>Manufacturing &amp; Energy</span></li>
        <li><img src="<?= e(asset('security-profile/industry-7.png')) ?>" alt="" loading="lazy"><span>E-commerce &amp; Fintech</span></li>
        <li><img src="<?= e(asset('security-profile/industry-8.png')) ?>" alt="" loading="lazy"><span>Large Enterprises &amp; MSMEs</span></li>
      </ul>
    </div>
  </section>
  <section class="cyber-enquiry" id="contact" aria-labelledby="cyber-enquiry-title">
  <div class="contact-panel cyber-enquiry__panel">
    <header class="enquiry-heading">
      <div>
      <p class="contact-kicker">Project enquiry</p>
      <h2 id="cyber-enquiry-title">Tell us what <span>you need.</span></h2>
      <p class="contact-form-intro">Share a brief overview and the best email address to reach you.</p>
      </div>
      <div class="direct-actions">
        <a href="mailto:triveni@algoritha.in" aria-label="Email Algoritha" title="Email Algoritha">
          <span><svg viewBox="0 0 24 24" aria-hidden="true"><rect x="2.4" y="4.4" width="19.2" height="15.2" rx="3"/><path d="m3 6 7.6 6a2.3 2.3 0 0 0 2.8 0L21 6"/></svg></span>Email
        </a>
        <a href="tel:+919305100100" aria-label="Call Algoritha now" title="Call Algoritha now">
          <span><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.13.96.36 1.9.69 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.9 12.9 0 0 0 2.81.69A2 2 0 0 1 22 16.92Z"/></svg></span>Call now
        </a>
      </div>
    </header>

    <?php view('components/enquiry-form', ['homeEnquiry' => true] + $data); ?>
  </div>
</section>
</main>
<?php view('components/home-footer', compact('config', 'services') + ['home' => false]); ?>
</body>
</html>
