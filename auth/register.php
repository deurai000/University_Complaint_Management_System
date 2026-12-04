<?php

require_once __DIR__ . '/../includes/auth.php';

$error = '';
$name = '';
$studentNo = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    verify_csrf();

    $submittedName = $_POST['full_name'] ?? '';
    $name = is_string($submittedName) ? trim($submittedName) : '';

    $submittedEmail = $_POST['email'] ?? '';
    $email = is_string($submittedEmail) ? strtolower(trim($submittedEmail)) : '';

    $submittedStudentNo = $_POST['student_number'] ?? '';
    $studentNo = is_string($submittedStudentNo) ? $submittedStudentNo : '';

    $password = $_POST['password'] ?? '';

    if (!valid_full_name($name)) {

        $error = 'Please enter a valid name.';

    } elseif (preg_match('/\A[0-9]{1,8}\z/', $studentNo) !== 1) {

        $error = 'Student number must contain 1 to 8 digits.';

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $error = 'Please enter a valid email address.';

    } elseif (!is_string($password) || !valid_new_password($password)) {

        $error = is_string($password) && strlen($password) > 72
            ? 'Your password is too long.'
            : PASSWORD_REQUIREMENTS;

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

            redirect('auth/login.php');

        } catch (PDOException $e) {

            error_log('UCMS registration: ' . $e->getMessage());
            $error = ($e->errorInfo[1] ?? null) === 1062
                ? 'Email or student number already exists.'
                : 'Unable to register your account. Please try again.';

        }

    }

}

$pageTitle = 'Student Registration';

require __DIR__ . '/../includes/header.php';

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
               value="<?= e($name) ?>"
               maxlength="120"
               required>

        <label>Student Number</label>

        <input type="text"
               name="student_number"
               value="<?= e($studentNo) ?>"
               inputmode="numeric"
               pattern="[0-9]{1,8}"
               maxlength="8"
               required>

        <label>Email</label>

        <input type="email"
               name="email"
               value="<?= e($email) ?>"
               required>

        <label>Password</label>

        <input type="password"
               name="password"
               minlength="8"
               maxlength="72"
               autocomplete="new-password"
               required>

        <button type="submit" class="button">
            Register
        </button>

    </form>

</div>

<?php require __DIR__ . '/../includes/footer.php'; ?>
