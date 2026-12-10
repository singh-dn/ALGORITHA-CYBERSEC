<?php $cyberServices = require dirname(__DIR__, 3) . '/content/home-cyber-services.php'; ?>
<section class="cyber-solutions" id="cybersecurity-solutions" aria-labelledby="cyber-solutions-title">
  <div class="blue-wave cyber-solutions__wave" aria-hidden="true"><canvas width="73" height="768"></canvas></div>

  <div class="cyber-solutions__inner">
    <header class="cyber-solutions__intro">
      <h2 id="cyber-solutions-title">Built to stop real threats,<br> not just <em>pass audits.</em></h2>
      <p>Eight independent cybersecurity disciplines—each scoped cleanly with senior engineering execution.</p>
    </header>

    <div class="cyber-solutions__ledger">
      <?php foreach ($cyberServices as $index => $service): ?>
        <details class="cyber-solutions__row" name="cyber-services"<?= $index === 0 ? ' open' : '' ?>>
          <summary class="cyber-solutions__trigger">
            <span class="cyber-solutions__index" aria-hidden="true"><?= e(sprintf('%02d', $index + 1)) ?></span>
            <h3><?= e($service['title']) ?></h3>
            <span class="cyber-solutions__toggle" aria-hidden="true"></span>
          </summary>
          <div class="cyber-solutions__body">
            <div class="cyber-solutions__details">
              <p><?= e($service['brief']) ?></p>
              <ul class="cyber-solutions__highlights" role="list">
                <?php foreach ($service['highlights'] as $highlight): ?>
                  <li><?= e($highlight) ?></li>
                <?php endforeach; ?>
              </ul>
            </div>
            <a class="cyber-solutions__link" href="<?= e($service['href']) ?>"><?= e($service['cta']) ?></a>
          </div>
        </details>
      <?php endforeach; ?>
    </div>
  </div>
</section>
