<footer class="page-footer" id="footer">
  <div class="page-footer__wordmark" aria-hidden="true">Algoritha</div>

  <div class="page-footer__panel">
    <div class="page-footer__inner">
      <div class="page-footer__brand">
        <div>
          <a href="/" class="page-footer__home">
            <img src="<?= e(asset('algoritha.png')) ?>" alt="Algoritha" width="600" height="104" loading="lazy" decoding="async">
          </a>
          <p class="page-footer__tagline">Strategy, design,<br>and digital delivery.</p>
        </div>
        <p class="page-footer__copyright">© <?= e(gmdate('Y')) ?> <?= e($config['legal_name']) ?></p>
      </div>

      <nav class="page-footer__navigation" aria-label="Footer">
        <div class="page-footer__group">
          <h2>Services</h2>
          <ul role="list">
            <?php foreach ($services as $service): ?>
              <li><a href="<?= e($service['path']) ?>"><?= e($service['title']) ?></a></li>
            <?php endforeach; ?>
          </ul>
        </div>
        <div class="page-footer__group">
          <h2>Explore</h2>
          <ul role="list">
            <li><a href="/#overview">How we work</a></li>
            <li><a href="/#cybersecurity-solutions">Cybersecurity solutions</a></li>
            <li><a href="/#cybersecurity-enquiry">Cybersecurity enquiry</a></li>
            <?php if ($home ?? false): ?>
              <li><a href="/#ai-discovery">Cyber Risk in India</a></li>
            <?php else: ?>
              <li><a href="/about-us/#ai-discovery">Our approach</a></li>
            <?php endif; ?>
            <li><a href="/our-services/">All services</a></li>
            <li><a href="/about-us/">About Algoritha</a></li>
            <li><a href="/centre-for-police-technology/">Police Technology</a></li>
            <li><a href="/contact-us/">Contact us</a></li>
            <li><a href="/privacy/">Enquiry privacy</a></li>
          </ul>
        </div>
      </nav>
    </div>
    <?php view('components/footer-matrix'); ?>
  </div>
</footer>
