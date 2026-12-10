<section class="cyber-enquiry" id="cybersecurity-enquiry" aria-labelledby="cyber-enquiry-title">
  <div class="contact-panel cyber-enquiry__panel">
    <header>
      <p class="contact-kicker">Project enquiry</p>
      <h2 id="cyber-enquiry-title">Tell us what<br> you need.</h2>
      <p class="contact-form-intro">Share a brief overview and the best email address to reach you.</p>
    </header>

    <?php view('components/enquiry-form', [
        'homeEnquiry' => true,
    ] + compact('config', 'services', 'preview', 'path')); ?>
  </div>
</section>
