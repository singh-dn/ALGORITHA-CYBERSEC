<?php
$preview = $preview ?? false;
$homeEnquiry = $homeEnquiry ?? false;
$fields = ($fields ?? []) + ['name' => '', 'email' => '', 'organisation' => '', 'service' => '', 'message' => ''];
$errors = $errors ?? [];
$csrf = $csrf ?? '';
?>
<?php if ($errors !== []): ?>
    <div class="form-status error" role="alert">
        <?php foreach ($errors as $message): ?>
            <p><?= e($message) ?></p>
        <?php endforeach; ?>
    </div>
<?php endif; ?>
<form class="enquiry-form<?= $homeEnquiry ? ' cyber-enquiry__form' : '' ?>" action="/enquiry/" method="post"
    aria-describedby="form-note" <?= $preview ? 'data-contact-preview="' . e($config['email']) . '"' : 'data-enquiry-form' ?>>
    <?php if ($preview): ?>
        <fieldset class="contact-preview-fields" disabled>
    <?php else: ?>
        <input type="hidden" name="source_path" value="<?= e($path) ?>">
        <input type="hidden" name="csrf_token" value="<?= e($csrf) ?>">
        <div hidden><label for="company-website">Company website</label><input id="company-website" name="company_website" tabindex="-1" autocomplete="off"></div>
    <?php endif; ?>
    <p class="form-status" data-enquiry-status role="status" tabindex="-1" hidden></p>
    <div class="form-grid">
        <div>
            <label for="name">Full name</label>
            <input id="name" name="name" maxlength="120" autocomplete="name" placeholder="Full name" required value="<?= e($fields['name']) ?>">
        </div>
        <div>
            <label for="email">Email address</label>
            <input id="email" name="email" type="email" maxlength="254" autocomplete="email" placeholder="name@company.com" required value="<?= e($fields['email']) ?>">
        </div>
        <div>
            <label for="organisation">Organisation <span>(optional)</span></label>
            <input id="organisation" name="organisation" maxlength="160" autocomplete="organization" placeholder="Company name" value="<?= e($fields['organisation']) ?>">
        </div>
        <div>
            <label for="service">Service</label>
            <select id="service" name="service" required>
                <option value="">Choose a service</option>
                <option value="general" <?= $fields['service'] === 'general' ? 'selected' : '' ?>>General enquiry</option>
                <?php foreach ($services as $slug => $service): ?>
                    <option value="<?= e($slug) ?>" <?= $fields['service'] === $slug ? 'selected' : '' ?>><?= e($service['title']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="form-wide">
            <label for="message">How can we help?</label>
            <textarea id="message" name="message" minlength="10" maxlength="2500" rows="4" required placeholder="Briefly describe the support you’re looking for."><?= e($fields['message']) ?></textarea>
        </div>
    </div>
    <div class="contact-form-actions">
        <div<?= $homeEnquiry ? ' class="cyber-enquiry__note"' : '' ?>>
            <p id="form-note">
                Please keep confidential evidence and sensitive data out of this form.
                See our <a href="/privacy/">enquiry privacy notice</a>.
            </p>
        </div>
        <button type="submit" class="button contact-submit"><?= $preview ? 'Open email draft' : 'Submit enquiry' ?></button>
    </div>
    <?php if ($preview): ?>
        </fieldset>
        <noscript><p>Send your enquiry by <a href="mailto:<?= e($config['email']) ?>">email</a>.</p></noscript>
    <?php endif; ?>
</form>
<?php if (!$preview && $csrf === ''): ?>
    <noscript><p><a href="/enquiry/?source_path=<?= e(rawurlencode($path)) ?>">Open the enquiry form</a></p></noscript>
<?php endif; ?>
