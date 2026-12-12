<div class="rt-editorial__wrap rt-editorial__reading">
    <nav class="rt-editorial__contents" aria-label="On this page">
        <p>On this page</p>
        <ul>
            <?php
            $jumpTargets = ['overview', 'rt-editorial-benefits', 'rt-editorial-process', 'rt-editorial-outcomes'];
            $desktopNav = $content['desktopNav'] ?? ['Overview', 'Areas of support', 'How it works', 'What you receive'];
            $mobileNav = $content['mobileNav'] ?? $desktopNav;
            ?>
            <?php foreach ($jumpTargets as $index => $target): ?>
                <li>
                    <a href="#<?= e($target) ?>">
                        <?php if ($desktopNav[$index] === $mobileNav[$index]): ?>
                            <?= e($desktopNav[$index]) ?>
                        <?php else: ?>
                            <span class="rt-editorial__jump-desktop"><?= e($desktopNav[$index]) ?></span>
                            <span class="rt-editorial__jump-mobile"><?= e($mobileNav[$index]) ?></span>
                        <?php endif; ?>
                    </a>
                </li>
            <?php endforeach; ?>
            <li><a href="#assessment-brief">Assessment</a></li>
            <li><a href="#faq">Frequently Asked Questions</a></li>
        </ul>
        <?php if (isset($content['sidebarPrompt'])): ?>
            <div class="rt-editorial__contents-contact">
                <p><?= e($content['sidebarPrompt']) ?></p>
                <a href="#enquiry"><?= e($content['sidebarButton']) ?></a>
            </div>
        <?php endif; ?>
    </nav>

    <div class="rt-editorial__prose">
        <section id="overview" aria-labelledby="rt-editorial-overview">
            <h2 id="rt-editorial-overview"><?= e($content['overviewHeading']) ?></h2>
            <?php foreach ($content['overview'] as $paragraph): ?>
                <p><?= e($paragraph) ?></p>
            <?php endforeach; ?>
            <?php if (isset($content['overviewQuote'])): ?>
                <blockquote><p><?= e($content['overviewQuote']) ?></p></blockquote>
            <?php endif; ?>
        </section>

        <section<?= $redTeaming ? ' id="why-red-teaming"' : '' ?> aria-labelledby="rt-editorial-benefits">
            <?php if ($redTeaming): ?><span id="algoritha-services" class="rt-editorial__anchor" aria-hidden="true"></span><?php endif; ?>
            <h2 id="rt-editorial-benefits"><?= e($content['scopeHeading']) ?></h2>
            <?php if (isset($content['scopeCopy'])): ?>
                <?php foreach ($content['scopeCopy'] as $paragraph): ?>
                    <p><?= e($paragraph) ?></p>
                <?php endforeach; ?>
            <?php else: ?>
                <dl>
                    <?php foreach ($service['capabilities'] as $heading => $description): ?>
                        <div>
                            <dt><?= e($heading) ?></dt>
                            <dd><?= e($description) ?></dd>
                        </div>
                    <?php endforeach; ?>
                </dl>
            <?php endif; ?>
            <?php if (isset($content['referenceLinks'])): ?>
                <p>Official references</p>
                <ul>
                    <?php foreach ($content['referenceLinks'] as $label => $url): ?>
                        <li><a class="rt-editorial__link" href="<?= e($url) ?>"><?= e($label) ?></a></li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>
        </section>

        <section id="how-it-works" aria-labelledby="rt-editorial-process">
            <?php if ($redTeaming): ?><span id="red-teaming-process" class="rt-editorial__anchor" aria-hidden="true"></span><?php endif; ?>
            <h2 id="rt-editorial-process"><?= e($content['processHeading']) ?></h2>
            <?php if ($content['processIntro'] !== ''): ?><p><?= e($content['processIntro']) ?></p><?php endif; ?>
            <ol class="rt-editorial__stages">
                <?php foreach ($content['steps'] as $heading => $description): ?>
                    <li>
                        <h3><?= e($heading) ?></h3>
                        <p><?= e($description) ?></p>
                    </li>
                <?php endforeach; ?>
            </ol>
        </section>

        <section id="deliverables" aria-labelledby="rt-editorial-outcomes">
            <?php if ($redTeaming): ?><span id="red-teaming-insights" class="rt-editorial__anchor" aria-hidden="true"></span><?php endif; ?>
            <h2 id="rt-editorial-outcomes"><?= e($content['outcomesHeading']) ?></h2>
            <?php if ($content['outcomesIntro'] !== ''): ?><p><?= e($content['outcomesIntro']) ?></p><?php endif; ?>
            <dl>
                <?php foreach ($content['deliverables'] as $heading => $description): ?>
                    <div>
                        <dt><?= e($heading) ?></dt>
                        <dd><?= e($description) ?></dd>
                    </div>
                <?php endforeach; ?>
            </dl>
        </section>
    </div>
</div>
