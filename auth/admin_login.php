<?php

declare(strict_types=1);

require_once __DIR__ . '/../includes/auth.php';

// Redirect already logged-in administrators
if (
    !empty($_SESSION['user']) &&
    ($_SESSION['user']['role'] ?? '') === 'admin'
) {
    redirect('admin/dashboard.php');
}

$errors = [];
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    verify_csrf();

    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    // Validate email
    if (
        $email === '' ||
        !filter_var($email, FILTER_VALIDATE_EMAIL)
    ) {
        $errors[] = 'Please enter a valid email address.';
    }

    // Validate password
    if ($password === '') {
        $errors[] = 'Please enter your password.';
    }

    if (empty($errors)) {

        try {

            // Find administrator account
            $stmt = $pdo->prepare(
                "SELECT
                    id,
                    full_name,
                    email,
                    password_hash,
                    role,
                    is_active
                 FROM users
                 WHERE email = ?
                 AND role = 'admin'
                 LIMIT 1"
            );

            $stmt->execute([$email]);

            $user = $stmt->fetch(PDO::FETCH_ASSOC);

            // Verify credentials and account status
            if (
                $user &&
                (int)$user['is_active'] === 1 &&
                password_verify(
                    $password,
                    $user['password_hash']
                )
            ) {

                // Prevent session fixation
                session_regenerate_id(true);

                // Store authenticated user
                $_SESSION['user'] = [
                    'id' => (int)$user['id'],
                    'full_name' => $user['full_name'],
                    'email' => $user['email'],
                    'role' => $user['role']
                ];

                // Generate a fresh CSRF token
                $_SESSION['csrf_token'] =
                    bin2hex(random_bytes(32));

                // Redirect to administrator dashboard
                redirect('admin/dashboard.php');

            } else {

                $errors[] =
                    'Incorrect email or password.';

            }

        } catch (PDOException $e) {

            error_log($e->getMessage());

            $errors[] =
                'A database error occurred. Please try again.';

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
