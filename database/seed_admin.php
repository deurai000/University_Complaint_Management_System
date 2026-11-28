<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/db.php';

// Admin login credentials
$email = 'admin@ucms.local';
$password = 'Admin@123';

// Generate a secure password hash
$passwordHash = password_hash($password, PASSWORD_DEFAULT);

// Check whether the administrator already exists
$stmt = $pdo->prepare(
    "SELECT id FROM users WHERE email = ? AND role = 'admin' LIMIT 1"
);
$stmt->execute([$email]);

$admin = $stmt->fetch(PDO::FETCH_ASSOC);

if ($admin) {

    // Reset existing administrator password
    $stmt = $pdo->prepare(
        "UPDATE users
         SET password_hash = ?, is_active = 1
         WHERE id = ?"
    );

    $stmt->execute([$passwordHash, $admin['id']]);

    $message = "Administrator password updated successfully!";

} else {

    // Create a new administrator account
    $stmt = $pdo->prepare(
        "INSERT INTO users
        (full_name, email, student_number, password_hash, role, is_active)
        VALUES (?, ?, NULL, ?, 'admin', 1)"
    );

    $stmt->execute([
        'UCMS Administrator',
        $email,
        $passwordHash
    ]);

    $message = "Administrator account created successfully!";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>UCMS Admin Setup</title>
</head>
<body>

    <h2><?php echo htmlspecialchars($message); ?></h2>

    <h3>Administrator Login Details</h3>

    <p><strong>Email / ID:</strong> admin@ucms.local</p>
    <p><strong>Password:</strong> Admin@123</p>

    <p>You can now log in to the UCMS Admin Panel.</p>

</body>
</html>
