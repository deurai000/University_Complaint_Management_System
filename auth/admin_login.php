<?php

declare(strict_types=1);

require_once __DIR__ . '/../includes/auth.php';

if (($_SESSION['user']['role'] ?? '') === 'admin') {
    redirect('admin/dashboard.php');
}

$errors = [];
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();

    $email = trim(post_text('email'));
    $password = post_text('password');

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Please enter a valid email address.';
    }

    if ($password === '') {
        $errors[] = 'Please enter your password.';
    }

    if (!$errors) {
        try {
            if (authenticate_user($pdo, $email, $password, true)) {
                redirect('admin/dashboard.php');
            }

            $errors[] = 'Incorrect email or password.';
        } catch (PDOException $e) {
            error_log($e->getMessage());
            $errors[] = 'A database error occurred. Please try again.';
        }
    }
}

$pageTitle = 'Administrator Login';

require __DIR__ . '/../includes/header.php';

?>

<div class="form-card narrow">

    <h1>Administrator Login</h1>

    <p class="muted">
        Sign in to access the UCMS administration panel.
    </p>

    <?php if (!empty($errors)): ?>

        <div class="alert error">

            <?php foreach ($errors as $error): ?>

                <p><?= e($error) ?></p>

            <?php endforeach; ?>

        </div>

    <?php endif; ?>

    <form method="POST" action="">

        <input
            type="hidden"
            name="csrf_token"
            value="<?= e(csrf_token()) ?>"
        >

        <label for="email">
            Administrator Email
        </label>

        <input
            type="email"
            id="email"
            name="email"
            value="<?= e($email) ?>"
            placeholder="Enter administrator email"
            required
        >

        <label for="password">
            Password
        </label>

        <input
            type="password"
            id="password"
            name="password"
            placeholder="Enter password"
            required
        >

        <button type="submit" class="button">
            Login
        </button>

    </form>

</div>

<?php

require __DIR__ . '/../includes/footer.php';

?>
