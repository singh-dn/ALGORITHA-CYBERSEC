<section class="cyber-enquiry" id="cybersecurity-enquiry" aria-labelledby="cyber-enquiry-title">
  <div class="contact-panel cyber-enquiry__panel">
    <header>
      <p class="contact-kicker">Project enquiry</p>
      <h2 id="cyber-enquiry-title">Tell us what<br> you need.</h2>
      <p class="contact-form-intro">Share a brief overview and the best email address to reach you.</p>
    </header>

    <?php view('components/enquiry-form', [
        'homeEnquiry' => true,
        'formAction' => $formAction ?? '/#cybersecurity-enquiry',
        'fields' => $fields ?? [],
        'errors' => $errors ?? [],
        'success' => $success ?? false,
        'csrf' => $csrf ?? '',
    ] + compact('config', 'preview', 'domains')); ?>
  </div>

  <dialog class="cyber-enquiry__review" aria-labelledby="cyber-enquiry-review-title">
    <h3 id="cyber-enquiry-review-title">Review your enquiry</h3>
    <dl></dl>
    <form method="dialog" class="cyber-enquiry__review-actions">
      <button class="button" autofocus>Edit enquiry</button>
      <?php if ($preview): ?>
        <a class="button" data-enquiry-draft>Open email draft</a>
      <?php else: ?>
        <button type="button" class="button" data-enquiry-send>Send enquiry</button>
      <?php endif; ?>
    </form>
  </dialog>
</section>
