<?php
require_once __DIR__ . '/../includes/lead-form-handler.php';

handleLeadForm([
    'project'       => 'M3M Jacob & Co',
    'city'          => 'Noida',
    'website'       => 'https://m3mjacobnoida.in',
    'redirect'      => 'thankyou.php',
    'errorRedirect' => 'index.html',
    'requireEmail'  => false,
    'message'       => 'Thank you for your enquiry!',
]);
