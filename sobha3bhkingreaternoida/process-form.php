<?php
require_once __DIR__ . '/../includes/lead-form-handler.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

header('X-Content-Type-Options: nosniff');
header('Referrer-Policy: strict-origin-when-cross-origin');

// Reject obviously-fake repeated-digit numbers (e.g. 9999999999) before the
// generic 10-15 digit check in handleLeadForm.
$phoneDigits = preg_replace('/\D+/', '', $_POST['phone'] ?? $_POST['mobile'] ?? '');
if ($phoneDigits !== '' && preg_match('/^(\d)\1{9,}$/', $phoneDigits)) {
    lead_form_finish(false, 'Please enter a real mobile number.', 'index.php#final-cta', 422);
}

// CRM always wants a usable email; site has historically allowed leads with no email.
if (empty($_POST['email'])) {
    $_POST['email'] = 'lead@sobha3bhkingreaternoida.in';
}

$formSource   = trim((string)($_POST['form_source'] ?? 'hero_form'));
$interestedIn = trim((string)($_POST['interested_in'] ?? ''));
$source       = 'Sobha 3 BHK Greater Noida | https://sobha3bhkingreaternoida.in'
    . ' · ' . $formSource
    . ($interestedIn !== '' ? ' · ' . $interestedIn : '');

handleLeadForm([
    'project'        => 'Sobha 3 BHK Greater Noida',
    'city'           => 'Noida',
    'website'        => 'https://sobha3bhkingreaternoida.in',
    'redirect'       => 'thank-you.php',
    'errorRedirect'  => 'index.php#final-cta',
    'nameMaxLength'  => 100,
    'requireEmail'   => false,
    'apiUrl'         => env('API_URL', 'https://moneytreerealty.com/api/ppc-organic'),
    'sourceOverride' => $source,
    'message'        => 'Thank you! Our SOBHA advisor will call you within 24 hours.',
]);
