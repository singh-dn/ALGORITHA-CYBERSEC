<?php
$service = $page['service'];
$slug = $page['slug'];
$redTeaming = $slug === 'vapt-red-teaming';
$content = ($service['editorial'] ?? []) + (require dirname(__DIR__, 2) . '/content/service-editorial-defaults.php');
$formCopy = $content['formCopy'] ?? null;
$consultationHref = '#enquiry';
$heroPhoto = $page['shareImage'] ?? null;
?>

<div class="rt-editorial">
    <section class="rt-editorial__hero" aria-labelledby="rt-editorial-title">
        <canvas class="rt-editorial__mesh" aria-hidden="true"></canvas>
        <div class="rt-editorial__wrap rt-editorial__hero-grid">
            <div class="rt-editorial__intro">
                <?php if (isset($content['breadcrumb'])): ?>
                    <nav class="rt-editorial__breadcrumb" aria-label="Breadcrumb">
                        <a href="/our-services/"><?= e($content['breadcrumb'][0]) ?></a>
                        <span aria-hidden="true">/</span>
                        <span aria-current="page"><?= e($content['breadcrumb'][1]) ?></span>
                    </nav>
                <?php endif; ?>
                <p class="rt-editorial__label"<?= $redTeaming ? ' id="red-team-title"' : '' ?>><?= e($content['eyebrow']) ?></p>
                <h1 id="rt-editorial-title"><?= e($content['headline']) ?><?php if ($content['headlineAccent'] !== ''): ?> <span><?= e($content['headlineAccent']) ?></span><?php endif; ?></h1>
                <p class="rt-editorial__lede"><?= e($content['heroDescription']) ?></p>
                <div class="rt-editorial__actions">
                    <a class="rt-editorial__button" href="<?= e($consultationHref) ?>"><?= e($content['consultationLabel'] ?? 'Book a consultation') ?></a>
                    <a class="rt-editorial__link" href="#rt-editorial-process">How it works</a>
                </div>
            </div>

            <div class="rt-editorial__sidebar">
                <?php if ($heroPhoto): ?>
                    <img class="rt-editorial__hero-photo" src="<?= e(asset($heroPhoto['path'])) ?>" alt="<?= e($heroPhoto['alt']) ?>" width="<?= e($heroPhoto['width']) ?>" height="<?= e($heroPhoto['height']) ?>" decoding="async">
                <?php endif; ?>
                <div class="rt-editorial__focus">
                    <h2 class="rt-editorial__label"><?= e($content['focusHeading']) ?></h2>
                    <?php if (isset($content['heroFacts'])): ?>
                        <dl class="rt-editorial__facts">
                            <?php foreach ($content['heroFacts'] as $label => $value): ?>
                                <div>
                                    <dt><?= e($label) ?></dt>
                                    <dd><?= e($value) ?></dd>
                                </div>
                            <?php endforeach; ?>
                        </dl>
                    <?php else: ?>
                        <ul>
                            <?php foreach ($content['focus'] as $area): ?>
                                <li><?= e($area) ?></li>
                            <?php endforeach; ?>
                        </ul>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </section>

    <?php view('components/service-text', compact('service', 'content', 'redTeaming')); ?>

    <?php view('components/service-assessment', [
        'processHref' => '#rt-editorial-process',
        'serviceTitle' => $service['title'],
        'assessment' => $redTeaming ? (require dirname(__DIR__, 2) . '/content/red-teaming.php')['assessment'] : $content['assessment'],
    ] + compact('consultationHref')); ?>

    <?php view('components/cybersecurity-faq', [
        'solutionsHref' => '/#cybersecurity-solutions',
        'redTeamingQuestions' => $redTeaming,
        'faqIntro' => $redTeaming ? null : $content['faqIntro'],
        'questions' => $redTeaming ? null : $content['questions'],
    ] + compact('consultationHref')); ?>

    <section id="enquiry" class="rt-editorial__enquiry" aria-labelledby="rt-editorial-enquiry-title">
        <div class="rt-editorial__wrap rt-editorial__enquiry-grid">
            <div class="rt-editorial__enquiry-intro">
                <h2 id="rt-editorial-enquiry-title"><?= e($content['enquiryHeading']) ?></h2>
                <p><?= e($content['enquiryIntro']) ?></p>
                <p><a href="mailto:<?= e($config['email']) ?>"><?= e($config['email']) ?></a></p>
            </div>

            <div class="contact-panel rt-editorial__enquiry-panel">
                <?php if ($formCopy): ?>
                    <p class="contact-kicker"><?= e($formCopy['brand']) ?></p>
                    <h3><?= e($formCopy['title']) ?></h3>
                <?php else: ?>
                    <h3><?= e($service['title']) ?> enquiry</h3>
                    <p class="contact-form-intro">Share a brief overview and the best email address to reach you.</p>
                <?php endif; ?>
                <?php view('components/enquiry-form', [
                    'preview' => $preview ?? false,
                    'fields' => ($preview ?? false) ? ['service' => $slug] : $fields,
                    'errors' => $errors ?? [],
                    'success' => $success ?? false,
                    'successName' => $successName ?? '',
                    'fixedService' => $formCopy ? $service['title'] : null,
                    'formCopy' => $formCopy,
                    'csrf' => $csrf ?? '',
                    'formAction' => $formAction ?? $path . '#enquiry',
                    'services' => $services + [$slug => $service],
                ] + compact('config')); ?>
            </div>
        </div>
    </section>
    <?php if (isset($content['footerNav'])): ?>
        <nav class="rt-editorial__wrap rt-editorial__service-footer" aria-label="Service navigation">
            <a href="/our-services/"><?= e($content['footerNav']['Link']) ?></a>
            <span><?= e($content['footerNav']['Practice text']) ?></span>
        </nav>
    <?php endif; ?>
</div>
