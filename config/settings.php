<?php
declare(strict_types=1);

define('APP_NAME', 'University Complaint Management System');
define('BASE_URL', '/SEE_project/University_Complaint_Management_System');

define(
    'UPLOAD_DIR',
    dirname(__DIR__) . '/uploads/complaints/'
);

define('MAX_UPLOAD_BYTES', 5 * 1024 * 1024);

date_default_timezone_set('Asia/Seoul');

