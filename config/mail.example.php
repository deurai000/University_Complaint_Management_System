<?php
// Copy to mail.local.php and supply your own SMTP account. Never commit that file.
define('SMTP_HOST', 'smtp.gmail.com');
define('SMTP_PORT', 587);
define('SMTP_ENCRYPTION', 'tls');
define('SMTP_USERNAME', 'your-address@example.com');
define('SMTP_PASSWORD', 'your-provider-app-password');
define('MAIL_FROM_EMAIL', SMTP_USERNAME);
define('MAIL_FROM_NAME', 'UCMS Support');
