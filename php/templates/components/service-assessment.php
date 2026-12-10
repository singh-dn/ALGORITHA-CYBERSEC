<?php $firstSample = reset($assessment['samples']); ?>
<section class="assessment-brief" id="assessment-brief" aria-labelledby="assessment-brief-title">
  <div class="assessment-brief__inner">
    <header class="assessment-brief__intro">
      <p class="assessment-brief__label"><?= e($serviceTitle) ?> Assessment</p>
      <h2 id="assessment-brief-title">What should your exercise <span>answer?</span></h2>
      <p class="assessment-brief__description"><?= e($assessment['description']) ?></p>
      <div class="assessment-brief__links">
        <a href="<?= e($processHref) ?>">See how it works</a>
        <a href="<?= e($consultationHref) ?>">Book a consultation <span aria-hidden="true">→</span></a>
      </div>
    </header>

    <div class="assessment-brief__stage">
      <div class="assessment-brief__markers" aria-hidden="true">
        <span>◎</span><span>◇</span><span>≋</span><span>✓</span><span>+</span><span>◈</span><span>⌁</span><span>#</span>
      </div>
      <form class="assessment-brief__card">
        <div class="assessment-brief__card-header">
          <span class="assessment-brief__mark" aria-hidden="true">A</span>
          <h3>Assessment search</h3>
          <span class="assessment-brief__status">Demo ready</span>
        </div>
        <div class="assessment-brief__composer">
          <div class="assessment-brief__entry">
            <textarea class="assessment-brief__input" aria-label="Assessment command" rows="2" maxlength="240" spellcheck="false" readonly><?= e($firstSample['query']) ?></textarea>
            <div class="assessment-brief__mirror" aria-hidden="true"><span class="assessment-brief__typed"></span></div>
          </div>
          <div class="assessment-brief__toolbar">
            <details class="assessment-brief__options" hidden>
              <summary aria-label="Show sample commands" title="Sample commands">+</summary>
              <div class="assessment-brief__topics" aria-label="Sample commands">
                <?php foreach ($assessment['samples'] as $command => $sample): ?>
                  <button type="button" data-command="<?= e($command) ?>" data-query="<?= e($sample['query']) ?>" data-response="<?= e($sample['response']) ?>"><code><?= e($command) ?></code> <?= e($sample['label']) ?></button>
                <?php endforeach; ?>
              </div>
            </details>
            <button class="assessment-brief__playback" type="button" hidden>Pause demo</button>
            <button class="assessment-brief__run" type="submit" aria-label="Run sample command" title="Run sample command" disabled><span aria-hidden="true"></span></button>
          </div>
        </div>
        <p class="assessment-brief__response" role="status" hidden></p>
      </form>
    </div>
  </div>
</section>
