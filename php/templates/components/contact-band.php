<section class="contact-band">
    <div class="shell flex flex-wrap items-center justify-between gap-7">
        <h2><?= e($heading ?? 'How can we help?') ?></h2>
        <a class="button button-dark" href="/contact-us/<?= isset($slug) ? '?service=' . e($slug) . '#enquiry' : '' ?>">
            Contact Algoritha
        </a>
    </div>
</section>
