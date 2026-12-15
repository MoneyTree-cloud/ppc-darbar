<?php
require_once __DIR__ . '/../includes/lead-form-handler.php';

handleLeadForm([
    'project'       => 'Paras Meerut Plots',
    'city'          => 'Meerut',
    'website'       => 'https://parasmeerutplots.com',
    'redirect'      => 'thank-you.php',
    'errorRedirect' => 'index.php#contact',
]);
