<?php

require_once __DIR__ . '/../includes/admin_auth.php';

$adminId = (int)current_user()['id'];

$stmt = $pdo->prepare(
    "SELECT
        full_name,
        email,
        created_at
     FROM users
     WHERE id = ? AND role = 'admin'"
);

$stmt->execute([$adminId]);

$admin = $stmt->fetch();

if (!$admin) {

    http_response_code(404);

    exit('Administrator profile not found.');

}

$pageTitle = 'Administrator Profile';

require __DIR__ . '/../includes/header.php';

require __DIR__ . '/../includes/navbar.php';

?>

<div class="form-card">

    <h1>Administrator Profile</h1>

    <p>
        <strong>Name:</strong>
        <?= e($admin['full_name']) ?>
    </p>

    <p>
        <strong>Email:</strong>
        <?= e($admin['email']) ?>
    </p>

    <p>
        <strong>Account Created:</strong>
        <?= e($admin['created_at']) ?>
    </p>

</div>

<?php

require __DIR__ . '/../includes/footer.php';

?>
