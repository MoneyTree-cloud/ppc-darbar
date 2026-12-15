<?php
require_once __DIR__ . '/../includes/lead-form-handler.php';

handleLeadForm([
    'project'       => 'M3M Jewel Crest Avenue',
    'city'          => 'Noida',
    'website'       => 'https://jewelcrestavenue.com',
    'redirect'      => 'thankyou.php',
    'errorRedirect' => 'index.php#contact',
]);
