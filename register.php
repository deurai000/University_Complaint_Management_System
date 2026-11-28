<?php

require_once __DIR__ . '/includes/auth.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    verify_csrf();

    $name = trim($_POST['full_name'] ?? '');

    $email = strtolower(trim($_POST['email'] ?? ''));

    $studentNo = trim($_POST['student_number'] ?? '');

    $password = $_POST['password'] ?? '';

    if (
        $name === '' ||
        !filter_var($email, FILTER_VALIDATE_EMAIL) ||
        $studentNo === '' ||
        strlen($password) < 8
    ) {

        $error = 'Please enter valid information. Password must contain at least 8 characters.';

    } else {

        try {

            $stmt = $pdo->prepare(
                "INSERT INTO users
                (full_name, email, student_number,
                 password_hash, role)
                VALUES (?, ?, ?, ?, 'student')"
            );

            $stmt->execute([
                $name,
                $email,
                $studentNo,
                password_hash(
                    $password,
                    PASSWORD_DEFAULT
                )
            ]);

            flash(
                'success',
                'Registration successful. Please log in.'
            );

            redirect('login.php');

        } catch (PDOException $e) {

            $error =
                'Email or student number already exists.';

        }

    }

}

$pageTitle = 'Student Registration';

require __DIR__ . '/includes/header.php';

?>

<div class="form-card narrow">

    <h1>Student Registration</h1>

    <?php if ($error): ?>

        <div class="alert error">
            <?= e($error) ?>
        </div>

    <?php endif; ?>

    <form method="POST">

        <input type="hidden"
               name="csrf_token"
               value="<?= e(csrf_token()) ?>">

        <label>Full Name</label>

        <input type="text"
               name="full_name"
               required>

        <label>Student Number</label>

        <input type="text"
               name="student_number"
               required>

        <label>Email</label>

        <input type="email"
               name="email"
               required>

        <label>Password</label>

        <input type="password"
               name="password"
               minlength="8"
               required>

        <button type="submit" class="button">
            Register
        </button>

    </form>

</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
