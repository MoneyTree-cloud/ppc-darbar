<?php
require_once __DIR__ . '/../includes/lead-form-handler.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

handleLeadForm([
    'project'       => 'SVG ARWANA',
    'city'          => 'Yamuna Expressway',
    'website'       => 'https://svgarwana.com',
    'redirect'      => 'index.php#enquiry',
    'nameMaxLength' => 80,
    'phonePattern'  => '/^[6-9][0-9]{9}$/',
    'phoneError'    => 'Please enter a valid 10-digit mobile number.',
    'message'       => 'Thank you. Your enquiry for SVG ARWANA has been submitted. Our team will contact you shortly.',
]);
