<footer class="site-footer">
    <div class="shell footer-content">
        <div>
            <a class="brand" href="/" aria-label="Algoritha Security home">
                <img src="<?= e(asset('algoritha.png')) ?>" alt="Algoritha" width="600" height="104" loading="lazy">
            </a>
            <p class="mt-5 text-sm text-muted"><?= e($config['legal_name']) ?></p>
        </div>
        <nav aria-label="Footer navigation" class="footer-links">
            <a href="/our-services/">Services</a>
            <a href="/about-us/">About</a>
            <a href="/centre-for-police-technology/">Police Technology</a>
            <a href="/privacy/">Enquiry privacy</a>
        </nav>
        <div class="footer-links">
            <a href="mailto:<?= e($config['email']) ?>"><?= e($config['email']) ?></a>
            <a href="tel:<?= e($config['phone_link']) ?>"><?= e($config['phone']) ?></a>
        </div>
    </div>
    <div class="shell footer-base">
        <small>© <?= e(gmdate('Y')) ?> <?= e($config['name']) ?></small>
    </div>
    <?php view('components/footer-matrix'); ?>
</footer>
