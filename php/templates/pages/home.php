<?php view('components/home-hero'); ?>
<?php view('components/home-sections', compact('config', 'services', 'path') + [
    'preview' => $preview ?? false,
]); ?>
