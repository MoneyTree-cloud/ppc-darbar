<?php
require_once __DIR__ . '/../includes/lead-form-handler.php';

handleLeadForm([
    'project'       => 'M3M Jacob Co Residences',
    'city'          => 'Noida',
    'website'       => 'https://jewelcrestnoida.com',
    'redirect'      => 'thankyou.php',
    'errorRedirect' => 'index.php#contact',
    'message'       => 'Thank you for your interest in M3M Jacob & Co Residences. Our private client team will reach out shortly.',
]);
