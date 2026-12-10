<section class="about-hero" aria-labelledby="about-title">
    <div class="about-hero-inner">
        <h1 id="about-title">
            Understand the threat.
            <span class="about-hero-mark" aria-hidden="true"><img src="<?= e(asset('favicon.ico')) ?>" alt="" width="48" height="47"></span>
            <br>Act on <em>the evidence.</em>
        </h1>
        <p class="about-hero-description">Algoritha Security helps teams assess cyber risks, examine digital evidence and investigate suspected fraud.</p>
        <div class="about-hero-actions">
            <a class="button about-hero-secondary" href="/our-services/">Explore services</a>
            <a class="button about-hero-primary" href="/contact-us/">Talk to our team</a>
        </div>
        <p class="about-hero-founding">Founded in 2004</p>
    </div>
</section>
<div class="home-sections">
    <?php view('components/commitment'); ?>
    <?php view('components/ai-discovery'); ?>
</div>
<?php view('components/about-orbit', compact('services')); ?>
<section class="section section-light">
    <div class="shell split items-start">
        <h2>What we do</h2>
        <div class="body-copy">
            <p>Algoritha Security Private Limited helps organisations examine digital incidents, investigate suspected fraud and assess cyber risks. Our services cover digital evidence, threat intelligence, financial investigations, brand protection and compliance.</p>
            <p>We work with teams that need to understand an incident, assess a concern or choose technology for a particular security requirement.</p>
            <a class="text-link" href="/our-services/">Explore our services</a>
        </div>
    </div>
</section>

<?php
$testimonialContent = require dirname(__DIR__, 2) . '/content/testimonials.php';
$showSamples = ($preview ?? false) && $testimonialContent['approved'] === [];
$testimonials = $showSamples ? $testimonialContent['samples'] : $testimonialContent['approved'];
if ($testimonials !== []) {
    view('components/testimonials-with-marquee', compact('testimonials', 'showSamples'));
}
?>
