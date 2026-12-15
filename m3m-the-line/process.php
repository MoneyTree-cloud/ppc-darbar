<?php
require_once __DIR__ . '/../includes/lead-form-handler.php';

handleLeadForm([
    'project'      => 'M3M The Line',
    'city'         => 'Noida',
    'website'      => 'https://m3m-the-line.in',
    'redirect'     => 'thankyou.php',
    'phonePattern' => '/^[6-9][0-9]{9}$/',
    'phoneError'   => 'Please enter a valid 10-digit Indian mobile number',
    'message'      => 'Thank you! We will get back to you shortly.',
]);
