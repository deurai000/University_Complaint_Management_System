
<?php

require_once __DIR__ . '/../includes/student_auth.php';

$user = current_user();

$error = '';
$passwordError = '';

// ======================================
// 1. UPDATE STUDENT PROFILE
// ======================================

if (
    $_SERVER['REQUEST_METHOD'] === 'POST'
    && isset($_POST['update_profile'])
) {

    verify_csrf();

    $submittedName = $_POST['full_name'] ?? '';
    $name = is_string($submittedName) ? trim($submittedName) : '';

    if (!valid_full_name($name)) {

        $error = 'Please enter a valid name.';

    } else {

        try {

            $stmt = $pdo->prepare(
                "UPDATE users
                 SET full_name = ?
                 WHERE id = ? AND role = 'student'"
            );

            $stmt->execute([
                $name,
                (int)$user['id']
            ]);

            // Update session information
            $_SESSION['user']['full_name'] = $name;

            flash(
                'success',
                'Your profile has been updated successfully.'
            );

            redirect('student/student_profile.php');

        } catch (PDOException $e) {

            error_log($e->getMessage());

            $error = 'Unable to update your profile. Please try again.';

        }
    }
}


// ======================================
// 2. CHANGE STUDENT PASSWORD
// ======================================

if (
    $_SERVER['REQUEST_METHOD'] === 'POST'
    && isset($_POST['change_password'])
) {

    verify_csrf();

    $currentPassword = $_POST['current_password'] ?? '';
    $newPassword = $_POST['new_password'] ?? '';
    $confirmPassword = $_POST['confirm_password'] ?? '';

    if (
        !is_string($currentPassword) || $currentPassword === '' ||
        !is_string($newPassword) || $newPassword === '' ||
        !is_string($confirmPassword) || $confirmPassword === ''
    ) {

        $passwordError = 'Please complete all password fields.';

    } elseif (strlen($newPassword) > 72) {

        $passwordError = 'Your new password is too long.';

    } elseif (!valid_new_password($newPassword)) {

        $passwordError = PASSWORD_REQUIREMENTS;

    } elseif ($newPassword !== $confirmPassword) {

        $passwordError = 'New password and confirmation do not match.';

    } else {

        try {

            // Get the student's current password hash
            $stmt = $pdo->prepare(
                "SELECT password_hash
                 FROM users
                 WHERE id = ? AND role = 'student'"
            );

            $stmt->execute([
                (int)$user['id']
            ]);

            $account = $stmt->fetch(PDO::FETCH_ASSOC);

            // Verify current password
            if (
                !$account ||
                !password_verify(
                    $currentPassword,
                    $account['password_hash']
                )
            ) {

                $passwordError = 'Your current password is incorrect.';

            } else {

                // Hash the new password
                $newPasswordHash = password_hash(
                    $newPassword,
                    PASSWORD_DEFAULT
                );

                // Update password in database
                $update = $pdo->prepare(
                    "UPDATE users
                     SET password_hash = ?
                     WHERE id = ? AND role = 'student'"
                );

                $update->execute([
                    $newPasswordHash,
                    (int)$user['id']
                ]);

                // Regenerate session ID
                session_regenerate_id(true);

                flash(
                    'success',
                    'Your password has been changed successfully.'
                );

                redirect('student/edit_profile.php');

            }

        } catch (PDOException $e) {

            error_log($e->getMessage());

            $passwordError = 'Unable to change your password. Please try again.';

        }
    }
}

$pageTitle = 'Edit Profile';

require __DIR__ . '/../includes/header.php';

?>

<div class="form-card narrow">

    <h1>Edit Profile</h1>

    <?php show_flash(); ?>

    <?php if ($error): ?>

        <div class="alert error">
            <?= e($error) ?>
        </div>

    <?php endif; ?>

    <!-- PROFILE UPDATE FORM -->

    <h2>Personal Information</h2>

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
            value="<?= e($name ?? $user['full_name']) ?>"
            maxlength="120"
            required
        >

        <button
            type="submit"
            name="update_profile"
            value="1"
            class="button"
        >
            Save Changes
        </button>

    </form>


    <!-- PASSWORD CHANGE FORM -->

    <hr>

    <h2>Change Password</h2>

    <p>Enter your current password to create a new password.</p>

    <?php if ($passwordError): ?>

        <div class="alert error">
            <?= e($passwordError) ?>
        </div>

    <?php endif; ?>

    <form method="POST">

        <input
            type="hidden"
            name="csrf_token"
            value="<?= e(csrf_token()) ?>"
        >

        <label>Current Password</label>

        <input
            type="password"
            name="current_password"
            autocomplete="current-password"
            required
        >

        <label>New Password</label>

        <input
            type="password"
            name="new_password"
            minlength="8"
            maxlength="72"
            autocomplete="new-password"
            required
        >

        <label>Confirm New Password</label>

        <input
            type="password"
            name="confirm_password"
            minlength="8"
            maxlength="72"
            autocomplete="new-password"
            required
        >

        <button
            type="submit"
            name="change_password"
            value="1"
            class="button"
        >
            Change Password
        </button>

    </form>

</div>

<?php require __DIR__ . '/../includes/footer.php'; ?>
