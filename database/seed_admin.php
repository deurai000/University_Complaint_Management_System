<?php
declare(strict_types=1);

// A website visitor must never be able to reset the administrator account.
if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit('Administrator setup is available from the command line only.');
}
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/functions.php';

$email = getenv('UCMS_ADMIN_EMAIL') ?: 'admin@ucms.local';
$password = getenv('UCMS_ADMIN_PASSWORD') ?: '';
if (!filter_var($email, FILTER_VALIDATE_EMAIL) || !valid_new_password($password)) {
    fwrite(STDERR, "Set UCMS_ADMIN_EMAIL (optional) and UCMS_ADMIN_PASSWORD before running setup.\n" . PASSWORD_REQUIREMENTS . "\n");
    exit(1);
}
$stmt = $pdo->prepare("SELECT id FROM users WHERE email = ? AND role = 'admin' LIMIT 1");
$stmt->execute([$email]);
$id = $stmt->fetchColumn();
$hash = password_hash($password, PASSWORD_DEFAULT);
if ($id) {
    $stmt = $pdo->prepare("UPDATE users SET password_hash = ?, is_active = 1 WHERE id = ? AND role = 'admin'");
    $stmt->execute([$hash, $id]);
    echo "Administrator password updated.\n";
} else {
    $stmt = $pdo->prepare("INSERT INTO users (full_name, email, student_number, password_hash, role, is_active) VALUES (?, ?, NULL, ?, 'admin', 1)");
    $stmt->execute(['UCMS Administrator', $email, $hash]);
    echo "Administrator account created.\n";
}
