<?php view('components/home-hero'); ?>
<?php view('components/home-sections', compact('config', 'services', 'path') + [
    'preview' => $preview ?? false,
]); ?>

<a class="alg-tab" href="#cybersecurity-enquiry" aria-label="Book an audit. Talk to our team.">
  <span class="alg-tab-spin" aria-hidden="true"></span>
  <span class="alg-tab-inner">
    <span class="alg-logo-tile" aria-hidden="true">
      <svg class="alg-st1" viewBox="0 0 100 100" fill="none" stroke="#fff" stroke-width="15.5" stroke-linecap="round">
        <path class="p-chev" d="M16 16 L33 33 L16 50" stroke-linejoin="round"/>
        <path class="p-main" d="M16 84 L84 16"/>
        <path class="p-sub" d="M49 84 L84 49"/>
        <path class="p-dot" d="M79 84 L84 79" stroke="#22d3ee"/>
      </svg>
    </span>
    <span class="alg-tab-copy">
      <span class="alg-tab-title">BOOK AN AUDIT</span>
      <span class="alg-tab-sub">TALK TO OUR TEAM</span>
    </span>
  </span>
</a>
