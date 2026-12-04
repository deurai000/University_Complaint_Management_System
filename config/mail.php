<?php
declare(strict_types=1);

// Local credentials are intentionally excluded from Git.
$localMail = __DIR__ . '/mail.local.php';
if (is_file($localMail)) {
    require_once $localMail;
}
$defaults = [
    'SMTP_HOST' => getenv('UCMS_SMTP_HOST') ?: 'smtp.gmail.com',
    'SMTP_PORT' => (int)(getenv('UCMS_SMTP_PORT') ?: 587),
    'SMTP_ENCRYPTION' => 'tls',
    'SMTP_USERNAME' => getenv('UCMS_SMTP_USERNAME') ?: '',
    'SMTP_PASSWORD' => getenv('UCMS_SMTP_PASSWORD') ?: '',
    'MAIL_FROM_EMAIL' => getenv('UCMS_MAIL_FROM_EMAIL') ?: (getenv('UCMS_SMTP_USERNAME') ?: ''),
    'MAIL_FROM_NAME' => 'UCMS Support',
];
foreach ($defaults as $name => $value) {
    if (!defined($name)) {
        define($name, $value);
    }
}
