<?php view('components/home-hero'); ?>
<?php view('components/home-sections', compact('config', 'services') + [
    'enquiry' => $enquiry ?? [],
    'preview' => $preview ?? false,
]); ?>
