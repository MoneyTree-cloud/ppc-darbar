<?php
require_once __DIR__ . '/../includes/lead-form-handler.php';

// Build source — include the chosen sub-project (Waterfall/Waterside) if present.
$project = trim((string)($_POST['project'] ?? ''));
$source  = 'Krisumi Residences | https://krisumiresidences.in';
if ($project !== '') {
    $source = $project . ' | Krisumi Residences | https://krisumiresidences.in';
}

handleLeadForm([
    'project'        => 'Krisumi Residences',
    'city'           => 'Gurugram',
    'website'        => 'https://krisumiresidences.in',
    'redirect'       => 'thankyou.php',
    'errorRedirect'  => 'index.html',
    'requireEmail'   => false,
    'sourceOverride' => $source,
    'message'        => 'Thank you for your enquiry!',
]);
