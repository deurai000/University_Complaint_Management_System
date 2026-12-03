<?php

require_once __DIR__ . '/../includes/auth.php';

if (!empty($_SESSION['user'])) {

    redirect(
        $_SESSION['user']['role'] === 'admin'
        ? 'admin/dashboard.php'
        : 'student/dashboard.php'
    );

}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    verify_csrf();

    $email = trim($_POST['email'] ?? '');

    $password = $_POST['password'] ?? '';

    $stmt = $pdo->prepare(
        'SELECT id, full_name, email,
                password_hash, role
         FROM users
         WHERE email = ? AND is_active = 1'
    );

    $stmt->execute([$email]);

    $user = $stmt->fetch();

    if (
        $user &&
        password_verify(
            $password,
            $user['password_hash']
        )
    ) {

        session_regenerate_id(true);

        unset($user['password_hash']);

        $_SESSION['user'] = $user;

        redirect(
            $user['role'] === 'admin'
            ? 'admin/dashboard.php'
            : 'student/dashboard.php'
        );

    } else {

        $error = 'Invalid email or password.';

    }

}

$pageTitle = 'Login';

require __DIR__ . '/../includes/header.php';

?>

<div class="form-card narrow">

    <h1>Login</h1>

    <?php if ($error): ?>

        <div class="alert error">
            <?= e($error) ?>
        </div>

    <?php endif; ?>

    <form method="POST">

        <input type="hidden"
               name="csrf_token"
               value="<?= e(csrf_token()) ?>">

        <label>Email Address</label>

        <input type="email"
               name="email"
               required>

        <label>Password</label>

        <input type="password"
               name="password"
               required>

        <button type="submit" class="button">
            Login
        </button>

    </form>

    <!-- NEW: Forgot Password Link -->
    <p>
        <a href="<?= BASE_URL ?>/auth/forgot_password.php">
            Forgot Password?
        </a>
    </p>

    <p>
        Don't have an account?

        <a href="<?= BASE_URL ?>/auth/register.php">
            Register here
        </a>
    </p>

</div>

<?php require __DIR__ . '/../includes/footer.php'; ?>
