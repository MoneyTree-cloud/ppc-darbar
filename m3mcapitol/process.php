<?php
require_once __DIR__ . '/../includes/lead-form-handler.php';

handleLeadForm([
    'project'      => 'M3M Capitol',
    'city'         => 'Gurugram',
    'website'      => 'https://m3mcapitol.in/',
    'redirect'     => 'thankyou.php',
    'extraPayload' => ['project' => 'M3M Capitol'],
]);
