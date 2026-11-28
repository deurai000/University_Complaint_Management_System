<?php
declare(strict_types=1);

// Gmail SMTP configuration
define('SMTP_HOST', 'smtp.gmail.com');
define('SMTP_PORT', 587);
define('SMTP_ENCRYPTION', 'tls');

// Gmail account used to send UCMS emails
define('SMTP_USERNAME', 'streetsboy11@gmail.com');

// Google App Password (remove spaces when entering it)
define('SMTP_PASSWORD', 'mxaq rcmy bkfo bahm');

// Email sender details
define('MAIL_FROM_EMAIL', SMTP_USERNAME);
define('MAIL_FROM_NAME', 'University Complaint Management System');
