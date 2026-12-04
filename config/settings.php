<?php
declare(strict_types=1);

// Keep unexpected failures out of browser responses (FR-10).
ini_set('display_errors', '0');
ini_set('log_errors', '1');
set_exception_handler(function (Throwable $error): void {
    error_log('UCMS: ' . $error->getMessage());
    http_response_code(500);
    exit('Unable to complete this request. Please try again later.');
});

define('APP_NAME', 'University Complaint Management System');
define('BASE_URL', rtrim(getenv('UCMS_BASE_URL') !== false ? getenv('UCMS_BASE_URL') : '/University_Complaint_Management_System', '/'));
define('APP_URL', rtrim(getenv('UCMS_APP_URL') ?: 'http://localhost' . BASE_URL, '/'));

define(
    'UPLOAD_DIR',
    rtrim(getenv('UCMS_UPLOAD_DIR') ?: dirname(__DIR__) . '/uploads/complaints', '/\\') . DIRECTORY_SEPARATOR
);

define('MAX_UPLOAD_BYTES', 5 * 1024 * 1024);

date_default_timezone_set('Asia/Seoul');

