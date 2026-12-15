<?php
require_once __DIR__ . '/../includes/lead-form-handler.php';

handleLeadForm([
    'project'       => 'Signature Global Titanium',
    'city'          => 'Gurugram',
    'website'       => 'https://signatureglobaltitaniumm.in',
    'redirect'      => 'thankyou.php',
    'errorRedirect' => 'index.html',
    'requireEmail'  => false,
    'phonePattern'  => '/^[6-9][0-9]{9}$/',
    'phoneError'    => 'Please enter a valid 10-digit Indian mobile number.',
    'message'       => 'Thank you for your enquiry!',
]);
