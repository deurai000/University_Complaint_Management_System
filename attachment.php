<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/auth.php';
require_login();
$user = current_user();
if (!in_array($user['role'] ?? '', ['student', 'admin'], true)) {
    http_response_code(403);
    exit('Access denied.');
}
require_role($pdo, $user['role']);

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$sql = 'SELECT attachment FROM complaints WHERE id = ?';
$params = [$id ?: 0];
if ($user['role'] === 'student') {
    $sql .= ' AND student_id = ?';
    $params[] = (int)$user['id'];
}
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$file = $stmt->fetchColumn();
$types = ['pdf' => 'application/pdf', 'png' => 'image/png', 'jpg' => 'image/jpeg', 'jpeg' => 'image/jpeg'];
$extension = is_string($file) ? strtolower(pathinfo($file, PATHINFO_EXTENSION)) : '';
$directory = realpath(UPLOAD_DIR);
$path = is_string($file) && $file !== '' && basename($file) === $file
    ? realpath(UPLOAD_DIR . $file) : false;
if (!$directory || !$path || dirname($path) !== $directory || !is_file($path) || !isset($types[$extension])) {
    http_response_code(404);
    exit('Attachment not found.');
}

header('Content-Type: ' . $types[$extension]);
header('Content-Length: ' . filesize($path));
header('Content-Disposition: inline; filename="complaint-' . (int)$id . '.' . $extension . '"');
header('X-Content-Type-Options: nosniff');
header('Cache-Control: private, no-store');
header("Content-Security-Policy: sandbox");
session_write_close();
readfile($path);
