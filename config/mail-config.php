<?php
/**
 * RentGeniux — SMTP Mail Configuration (loaded from .env)
 */
require_once __DIR__ . '/env.php';

$recipientsRaw = (string)rg_env('LEAD_RECIPIENTS', 'bde@theinfinitechx.com,baskar@theinfinitechx.com');
$recipients = array_values(array_filter(array_map('trim', explode(',', $recipientsRaw))));

return [
    'smtp_host'       => (string)rg_env('SMTP_HOST', 'smtp.gmail.com'),
    'smtp_port'       => (int)rg_env('SMTP_PORT', 587),
    'smtp_encryption' => (string)rg_env('SMTP_ENCRYPTION', 'tls'),
    'smtp_username'   => (string)rg_env('SMTP_USERNAME', ''),
    'smtp_password'   => (string)rg_env('SMTP_PASSWORD', ''),
    'from_email'      => (string)rg_env('MAIL_FROM_EMAIL', 'no-reply@theinfinitechx.com'),
    'from_name'       => (string)rg_env('MAIL_FROM_NAME', 'RentGeniux'),
    'lead_recipients' => $recipients,
];
