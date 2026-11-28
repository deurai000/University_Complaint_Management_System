<?php

require_once __DIR__ . '/../includes/student_auth.php';

$user = current_user();

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    verify_csrf();

    $name = trim($_POST['full_name'] ?? '');

    if ($name === '' || strlen($name) > 120) {

        $error = 'Please enter a valid name.';

    } else {

        $stmt = $pdo->prepare(
            "UPDATE users
             SET full_name = ?
             WHERE id = ? AND role = 'student'"
        );

        $stmt->execute([
            $name,
            (int)$user['id']
        ]);

        $_SESSION['user']['full_name'] = $name;

        flash(
            'success',
            'Your profile has been updated.'
        );

        redirect('student_profile.php');

    }

}

$pageTitle = 'Edit Profile';

require __DIR__ . '/../includes/header.php';

require __DIR__ . '/../includes/navbar.php';

?>

<div class="form-card narrow">

    <h1>Edit Profile</h1>

    <?php if ($error): ?>

        <div class="alert error">
            <?= e($error) ?>
        </div>

    <?php endif; ?>

    <form method="POST">

        <input
            type="hidden"
            name="csrf_token"
            value="<?= e(csrf_token()) ?>"
        >

        <label>Full Name</label>

        <input
            type="text"
            name="full_name"
            value="<?= e($user['full_name']) ?>"
            maxlength="120"
            required
        >

        <button type="submit" class="button">
            Save Changes
        </button>

    </form>

</div>

<?php

require __DIR__ . '/../includes/footer.php';

?>
