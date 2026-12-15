<?php
require_once __DIR__ . '/../includes/lead-form-handler.php';

$sslVerify = env('SSL_VERIFY', 'true') === 'true';
$sslOpts   = [
    CURLOPT_SSL_VERIFYPEER => $sslVerify,
    CURLOPT_SSL_VERIFYHOST => $sslVerify ? 2 : 0,
];

// reCAPTCHA v3 — a missing token always fails; a verify-call failure (network
// error) skips the check so the form still works, matching prior behavior.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $recaptchaToken = $_POST['recaptcha_token'] ?? '';

    if (empty($recaptchaToken)) {
        lead_form_finish(false, 'reCAPTCHA token missing', 'index.php', 422);
    }

    $ch = curl_init('https://www.google.com/recaptcha/api/siteverify');
    curl_setopt_array($ch, $sslOpts + [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POST           => true,
        CURLOPT_POSTFIELDS     => http_build_query([
            'secret'   => '6Lf-j8kqAAAAAMOzDUGjGA-e1ydJKU6jjKeNyJqq',
            'response' => $recaptchaToken,
        ]),
        CURLOPT_TIMEOUT        => 10,
    ]);
    $verifyResponse = curl_exec($ch);
    $captchaError   = curl_error($ch);
    curl_close($ch);

    if ($verifyResponse === false) {
        error_log('sobha2bhkgreaternoida [recaptcha] curl error: ' . $captchaError);
        // Skip captcha on network failure so the form still works.
    } else {
        $recaptcha = json_decode($verifyResponse, true);
        if (empty($recaptcha['success'])) {
            error_log('sobha2bhkgreaternoida [recaptcha] failed: ' . $verifyResponse);
            lead_form_finish(false, 'reCAPTCHA verification failed', 'index.php', 422);
        }
    }
}

handleLeadForm([
    'project'      => 'Sobha Greater Noida',
    'city'         => 'Noida',
    'website'      => 'https://sobha2bhkgreaternoida.in/',
    'redirect'     => 'thank-you.php',
    'phonePattern' => '/^[6-9][0-9]{9}$/',
    'phoneError'   => 'Please enter a valid 10-digit Indian mobile number',
    'message'      => 'Lead processed successfully.',
]);
