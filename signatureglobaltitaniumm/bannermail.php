<?php
require_once __DIR__ . '/../includes/lead-form-handler.php';

// This banner form has no email field — synthesize one so the CRM's
// required-email validation passes, matching the original behavior.
$phoneDigits = preg_replace('/\D/', '', $_POST['mobile'] ?? $_POST['phone'] ?? '');
if (empty($_POST['email']) && $phoneDigits !== '') {
    $_POST['email'] = 'lead+' . $phoneDigits . '@signatureglobaltitaniumm.in';
}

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
