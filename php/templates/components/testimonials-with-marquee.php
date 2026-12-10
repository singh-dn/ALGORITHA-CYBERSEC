<section class="testimonials" aria-labelledby="testimonials-title" data-testimonials>
    <div class="testimonials-inner">
        <h2 id="testimonials-title">Client testimonials</h2>
        <?php if ($showSamples): ?>
            <p class="testimonials-note">Sample quotes for the design preview</p>
        <?php endif; ?>
        <div class="testimonials-viewport" id="testimonials-viewport">
            <div class="testimonials-track">
                <div class="testimonials-group">
                    <?php foreach ($testimonials as $testimonial): ?>
                        <figure class="testimonials-card">
                            <figcaption>
                                <span class="testimonials-avatar" aria-hidden="true"><?= e($testimonial['initials']) ?></span>
                                <span><?= e($testimonial['name']) ?></span>
                            </figcaption>
                            <blockquote><p>“<?= e($testimonial['text']) ?>”</p></blockquote>
                        </figure>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
        <button class="testimonials-toggle" type="button" aria-controls="testimonials-viewport" hidden>
            Pause animation
        </button>
    </div>
</section>
