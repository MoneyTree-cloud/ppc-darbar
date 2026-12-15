<?php
require_once __DIR__ . '/../includes/lead-form-handler.php';

handleLeadForm([
    'project'      => 'M3M The Cullinan',
    'city'         => 'Noida',
    'website'      => 'https://m3m-the-cullinan.in',
    'redirect'     => 'thank-you.php',
    'apiUrl'       => 'https://moneytreerealty.com/api/post-lead',
    'phoneField'   => 'number',
    'extraPayload' => [
        'employee_code' => '2046',
        'project_name'  => 'M3M The Cullinan',
    ],
]);
