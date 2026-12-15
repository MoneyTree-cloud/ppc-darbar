<?php
require_once __DIR__ . '/../includes/lead-form-handler.php';

$_POST['phone'] = $_POST['phone'] ?? $_POST['number'] ?? '';

handleLeadForm([
    'project'      => 'Signature Global Dakshin',
    'city'         => 'Gurugram',
    'website'      => 'https://signatureglobaldakshin.in',
    'redirect'     => 'thankyou.php',
    'phonePattern' => '/^[6-9][0-9]{9}$/',
    'phoneError'   => 'Please enter a valid 10-digit Indian mobile number',
]);
