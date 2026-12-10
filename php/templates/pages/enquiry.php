<section class="contact-section" aria-labelledby="enquiry-title">
    <div class="contact-shell">
        <div class="contact-panel" id="enquiry">
            <h1 id="enquiry-title">Project enquiry</h1>
            <?php if ($success): ?>
                <p class="form-status success" role="status">Your enquiry was received. Thank you for contacting Algoritha.</p>
                <p><a class="button" href="<?= e($path) ?>">Back to the website</a></p>
            <?php else: ?>
                <?php view('components/enquiry-form', $data); ?>
            <?php endif; ?>
        </div>
    </div>
</section>
