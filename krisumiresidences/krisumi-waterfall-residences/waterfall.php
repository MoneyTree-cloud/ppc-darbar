<?php
require_once __DIR__ . '/../../includes/lead-form-handler.php';

handleLeadForm([
    'project'       => 'Krisumi Waterfall Residences',
    'city'          => 'Gurugram',
    'website'       => 'https://krisumiresidences.in',
    'redirect'      => 'thankyou.php',
    'errorRedirect' => 'index.html',
    'requireEmail'  => false,
    'message'       => 'Thank you for your enquiry!',
]);
