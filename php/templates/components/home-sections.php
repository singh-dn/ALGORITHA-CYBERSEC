<div class="home-sections">
  <section class="opening" id="opening" aria-labelledby="opening-title">
    <div class="blue-wave opening__wave" aria-hidden="true">
      <canvas width="73" height="768"></canvas>
    </div>

    <div class="opening__inner">
      <div class="opening__copy">
        <h2 id="opening-title">Test your defences.<br>Prepare to respond.</h2>
        <p>Find gaps in your controls with security audits and red teaming. Our managed SOC monitors for threats, while crisis drills prepare your team to respond. If an incident occurs, digital forensics helps establish what happened.</p>
        <a class="opening__link" href="#services">Explore our services</a>
      </div>

      <div class="opening__collage" aria-hidden="true">
        <div class="opening__photos">
          <img src="<?= e(asset('home-sections/intro/it-control-review.webp')) ?>" alt="" width="640" height="640" decoding="async" loading="lazy">
          <img src="<?= e(asset('home-sections/intro/digital-evidence-analysis.webp')) ?>" alt="" width="640" height="640" decoding="async" loading="lazy">
        </div>
        <div class="opening__photos">
          <img src="<?= e(asset('home-sections/intro/managed-soc-monitoring.webp')) ?>" alt="" width="640" height="640" decoding="async" loading="lazy">
          <img src="<?= e(asset('home-sections/intro/cyber-crisis-exercise.webp')) ?>" alt="" width="640" height="640" decoding="async" loading="lazy">
        </div>
      </div>
    </div>

    <div class="opening__ribbons" aria-hidden="true">
      <div class="opening__ribbon opening__ribbon--back">
        <div class="opening__ribbon-track">
          <div class="opening__ribbon-group">
            <span>DPDP Compliance &amp; Data Privacy Audits</span>
            <span>IS Audit &amp; Compliance</span>
            <span>Managed SOC &amp; Threat Intelligence</span>
            <span>Digital Forensics Lab Setup</span>
          </div>
        </div>
      </div>
      <div class="opening__ribbon opening__ribbon--front">
        <div class="opening__ribbon-track">
          <div class="opening__ribbon-group">
            <span>AI Governance, Risk Assessment &amp; Audits</span>
            <span>VAPT &amp; Red Teaming</span>
            <span>Digital Forensics &amp; Incident Response</span>
            <span>Cyber Crisis Drills &amp; Tabletop Exercises</span>
            <span>Fraud Risk &amp; Investigations</span>
          </div>
        </div>
      </div>
    </div>
  </section>
  <?php view('components/commitment', ['homeCopy' => true]); ?>
  <section id="services" class="services" aria-labelledby="services-title">
    <h2 id="services-title">Strategy, technology<br>and practical expertise</h2>

    <div class="carousel" role="region" aria-label="Services carousel">
      <div class="carousel__track" id="service-cards" role="group" aria-label="Service cards" tabindex="0">
        <?php foreach ($services as $slug => $service): ?>
          <article class="offering-card" id="service-<?= e($slug) ?>" aria-labelledby="service-<?= e($slug) ?>-title">
            <img src="<?= e(asset('home-sections/services/images/' . $slug . '.webp')) ?>" alt="" draggable="false" width="1440" height="810" loading="lazy" decoding="async">
            <div class="offering-card__copy">
              <h3 id="service-<?= e($slug) ?>-title"><?= e($service['title']) ?></h3>
              <p><?= e($service['description']) ?></p>
              <a class="offering-card__link" href="<?= e($service['path']) ?>" aria-label="Explore service: <?= e($service['title']) ?>" draggable="false">Explore service</a>
            </div>
          </article>
        <?php endforeach; ?>
      </div>

      <nav class="carousel__controls" aria-label="Browse services" hidden>
        <button class="carousel__arrow carousel__arrow--prev" type="button" aria-label="Previous service" aria-controls="service-cards"><span aria-hidden="true"></span></button>
        <div class="carousel__pages" role="group" aria-label="Choose a service"></div>
        <button class="carousel__arrow carousel__arrow--next" type="button" aria-label="Next service" aria-controls="service-cards"><span aria-hidden="true"></span></button>
        <button class="carousel__playback" type="button" aria-label="Pause automatic service scrolling" aria-controls="service-cards"><span aria-hidden="true"></span></button>
        <p class="sr-only" aria-live="polite" aria-atomic="true"></p>
      </nav>
    </div>
  </section>
  <section class="overview" id="overview" aria-labelledby="overview-title">
    <div class="blue-wave overview__wave" aria-hidden="true">
      <canvas width="73" height="768"></canvas>
    </div>

    <div class="overview__panel">
      <h2 class="overview__headline" id="overview-title">We test how your defences hold up,
        <img class="overview__photo" src="/assets/home-sections/services/images/research.webp" alt="" width="60" height="32" loading="lazy" decoding="async">
        monitor for threats, and help your team
        <img class="overview__photo" src="/assets/home-sections/services/images/training.webp" alt="" width="60" height="32" loading="lazy" decoding="async">
        investigate and contain incidents.</h2>

      <div class="overview__metrics">
        <article class="overview__metric">
          <p class="overview__value">Test</p>
          <h3 class="overview__metric-title">Validate your defences</h3>
          <p class="overview__detail">Identify vulnerabilities through VAPT and use red teaming to see how your controls hold up.</p>
        </article>

        <article class="overview__metric">
          <p class="overview__value">Detect</p>
          <h3 class="overview__metric-title">Monitor for threats</h3>
          <p class="overview__detail">Use managed SOC services to investigate alerts and escalate threats.</p>
        </article>

        <article class="overview__metric">
          <p class="overview__value">Respond</p>
          <h3 class="overview__metric-title">Investigate and contain</h3>
          <p class="overview__detail">Preserve digital evidence, establish what happened and guide recovery.</p>
        </article>
      </div>
    </div>
  </section>
  <?php view('components/home-why-algoritha', compact('services')); ?>
  <?php view('components/home-cyber-services'); ?>
  <?php view('components/home-cyber-risk'); ?>
  <section class="get-started" id="get-started" aria-labelledby="get-started-title">
    <div class="get-started__frame">
      <div class="get-started__panel">
        <div class="get-started__pattern" aria-hidden="true"></div>
        <div class="get-started__content">
          <p class="get-started__label">Get Started</p>
          <h2 id="get-started-title">Let’s talk about your<br class="get-started__break">
            <em>next security priority.</em>
          </h2>
          <p class="get-started__description">Tell us what you’re working on, whether it’s an upcoming audit, a security assessment or a gap in monitoring. We’ll help you scope the work.</p>
          <div class="get-started__actions">
            <a class="get-started__button get-started__button--secondary" href="/our-services/">
              Explore Services
              <span class="get-started__avatars" aria-hidden="true"><i></i><i></i><i></i></span>
            </a>
            <a class="get-started__button get-started__button--primary" href="/contact-us/">Talk to Our Team</a>
          </div>
        </div>
      </div>
    </div>
  </section>
  <?php view('components/cybersecurity-faq'); ?>
  <?php view('components/home-enquiry', compact('config', 'services', 'preview', 'path')); ?>
</div>
