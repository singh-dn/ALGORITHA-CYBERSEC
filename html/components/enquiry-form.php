<?php
$preview = $preview ?? false;
$homeEnquiry = $homeEnquiry ?? false;
$formCopy = $formCopy ?? null;
$fields = ($fields ?? []) + ['name' => '', 'email' => '', 'organisation' => '', 'service' => '', 'message' => '', 'domain' => ''];
$errors = $errors ?? [];
$success = $success ?? false;
$fieldAttributes = static function (string $field) use ($errors): string {
    return isset($errors[$field]) ? 'aria-invalid="true" aria-describedby="' . $field . '-error"' : '';
};
$showError = static function (string $field) use ($errors): void {
    if (isset($errors[$field])) {
        echo '<p class="field-error" id="' . e($field) . '-error">' . e($errors[$field]) . '</p>';
    }
};
?>
<?php if ($success && $formCopy): ?>
    <div class="form-status success" tabindex="-1" data-focus role="status">
        <p><strong><?= e($formCopy['successLabel']) ?></strong></p>
        <h3><?= e(str_replace('{name}', $successName, $formCopy['successHeading'])) ?></h3>
        <p><?= e($formCopy['successMessage']) ?></p>
        <a href="#rt-editorial-title"><?= e($formCopy['returnLabel']) ?></a>
    </div>
    <?php return; ?>
<?php elseif ($success): ?>
    <p class="form-status success" tabindex="-1" data-focus role="status">Your enquiry was received. Thank you for contacting Algoritha.</p>
<?php elseif ($errors !== []): ?>
    <div class="form-status error" tabindex="-1" data-focus role="alert">
        <?php if (isset($errors['form'])): ?>
            <?= e($errors['form']) ?>
        <?php else: ?>
            <p>Please check the following fields.</p>
            <ul>
                <?php foreach ($errors as $field => $message): ?>
                    <li><a href="#<?= e($field) ?>"><?= e($message) ?></a></li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
    </div>
<?php endif; ?>
<form class="enquiry-form<?= $homeEnquiry ? ' cyber-enquiry__form' : '' ?>" action="<?= e($formAction ?? '/contact-us/#enquiry') ?>" method="post"
    aria-describedby="<?= $preview ? 'form-note preview-note' : 'form-note' ?>"
    <?php if ($homeEnquiry): ?>aria-labelledby="cyber-enquiry-title"<?php endif; ?>
    <?php if ($preview): ?><?= $homeEnquiry ? 'data-draft-recipient' : 'data-contact-preview' ?>="<?= e($config['email']) ?>"<?php endif; ?>
    <?php if ($preview && isset($fixedService)): ?>data-service-title="<?= e($fixedService) ?>"<?php endif; ?>>
    <?php if ($preview): ?>
        <fieldset class="contact-preview-fields" disabled>
    <?php else: ?>
        <input type="hidden" name="csrf_token" value="<?= e($csrf) ?>">
        <div hidden><label for="company-website">Company website</label><input id="company-website" name="company_website" tabindex="-1" autocomplete="off"></div>
    <?php endif; ?>
    <div class="form-grid">
        <div>
            <label for="name"><?= e($formCopy['nameLabel'] ?? 'Full name') ?></label>
            <input id="name" name="name" maxlength="120" autocomplete="name" placeholder="<?= e($formCopy['namePlaceholder'] ?? 'Full name') ?>" required value="<?= e($fields['name']) ?>" <?= $fieldAttributes('name') ?>>
            <?php $showError('name'); ?>
        </div>
        <div>
            <label for="email"><?= e($formCopy['emailLabel'] ?? 'Email address') ?></label>
            <input id="email" name="email" type="email" maxlength="254" autocomplete="email" placeholder="<?= e($formCopy['emailPlaceholder'] ?? 'name@company.com') ?>" required value="<?= e($fields['email']) ?>" <?= $fieldAttributes('email') ?>>
            <?php $showError('email'); ?>
        </div>
        <?php if (!$formCopy): ?>
            <div>
                <label for="organisation">Organisation <span>(optional)</span></label>
                <input id="organisation" name="organisation" maxlength="160" autocomplete="organization" placeholder="Company name" value="<?= e($fields['organisation']) ?>" <?= $fieldAttributes('organisation') ?>>
                <?php $showError('organisation'); ?>
            </div>
            <?php if ($homeEnquiry): ?>
                <div>
                    <label for="domain">Security domain</label>
                    <select id="domain" name="domain" required <?= $fieldAttributes('domain') ?>>
                        <option value="">Choose a security domain</option>
                        <?php foreach ($domains as $domain): ?>
                            <option value="<?= e($domain) ?>" <?= $fields['domain'] === $domain ? 'selected' : '' ?>><?= e($domain) ?></option>
                        <?php endforeach; ?>
                    </select>
                    <?php $showError('domain'); ?>
                </div>
            <?php else: ?>
                <div>
                    <label for="service">Service</label>
                    <select id="service" name="service" required <?= $fieldAttributes('service') ?>>
                        <option value="">Choose a service</option>
                        <option value="general" <?= $fields['service'] === 'general' ? 'selected' : '' ?>>General enquiry</option>
                        <?php foreach ($services as $slug => $service): ?>
                            <option value="<?= e($slug) ?>" <?= $fields['service'] === $slug ? 'selected' : '' ?>><?= e($service['title']) ?></option>
                        <?php endforeach; ?>
                    </select>
                    <?php $showError('service'); ?>
                </div>
            <?php endif; ?>
        <?php endif; ?>
        <div class="form-wide">
            <label for="message"><?= e($formCopy['objectiveLabel'] ?? 'How can we help?') ?></label>
            <textarea id="message" name="message" <?= $formCopy ? '' : 'minlength="10" required' ?> maxlength="2500" rows="4" placeholder="<?= e($formCopy['objectivePlaceholder'] ?? 'Briefly describe the support you’re looking for.') ?>" <?= $fieldAttributes('message') ?>><?= e($fields['message']) ?></textarea>
            <?php $showError('message'); ?>
        </div>
    </div>
    <div class="contact-form-actions">
        <div<?= $homeEnquiry ? ' class="cyber-enquiry__note"' : '' ?>>
            <p id="form-note">
                <?= e($formCopy['privacyLine'] ?? 'Please keep confidential evidence and sensitive data out of this form.') ?>
                See our <a href="/privacy/">enquiry privacy notice</a>.
            </p>
            <?php if ($preview): ?>
                <p id="preview-note"><?= $homeEnquiry ? 'Review your details before opening an email draft.' : 'Open a prefilled draft in your email app to review and send.' ?></p>
            <?php endif; ?>
        </div>
        <button type="submit" class="button contact-submit"><?= e(($preview && !$homeEnquiry) ? 'Open email draft' : ($formCopy['submitLabel'] ?? 'Submit enquiry')) ?></button>
    </div>
    <?php if ($preview): ?>
        </fieldset>
        <noscript><p>Send your enquiry by <a href="mailto:<?= e($config['email']) ?>">email</a>.</p></noscript>
    <?php endif; ?>
</form>
