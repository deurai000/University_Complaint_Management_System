<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/auth.php';

$pageTitle = 'Reset Password';

$error = '';
$validToken = false;

$token = $_POST['token'] ?? $_GET['token'] ?? '';

if (
    !is_string($token) ||
    !preg_match('/^[a-f0-9]{64}$/', $token)
) {
    $token = '';
}

$tokenHash = $token !== ''
    ? hash('sha256', $token)
    : '';

if ($tokenHash !== '') {

    $stmt = $pdo->prepare(
        "SELECT pr.id, pr.user_id
         FROM password_resets pr
         INNER JOIN users u ON u.id = pr.user_id
         WHERE pr.token_hash = ?
         AND pr.used_at IS NULL
         AND pr.expires_at > NOW()
         AND u.role = 'student'
         AND u.is_active = 1
         LIMIT 1"
    );

    $stmt->execute([$tokenHash]);

    $reset = $stmt->fetch(PDO::FETCH_ASSOC);

    $validToken = (bool)$reset;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    verify_csrf();

    if (!$validToken) {

        $error = 'This password-reset link is invalid or has expired.';

    } else {

        $newPassword = $_POST['new_password'] ?? '';
        $confirmPassword = $_POST['confirm_password'] ?? '';

        if (
            !is_string($newPassword) || $newPassword === '' ||
            !is_string($confirmPassword) || $confirmPassword === ''
        ) {

            $error = 'Please complete both password fields.';

        } elseif (strlen($newPassword) > 72) {

            $error = 'Your new password is too long.';

        } elseif (!valid_new_password($newPassword)) {

            $error = PASSWORD_REQUIREMENTS;

        } elseif ($newPassword !== $confirmPassword) {

            $error = 'The passwords do not match.';

        } else {

            try {

                $newHash = password_hash(
                    $newPassword,
                    PASSWORD_DEFAULT
                );

                $pdo->beginTransaction();

                // Serialize password changes for this account and recheck the token.
                $account = $pdo->prepare("SELECT id FROM users WHERE id = ? AND role = 'student' AND is_active = 1 FOR UPDATE");
                $account->execute([(int)$reset['user_id']]);
                if (!$account->fetchColumn()) {
                    throw new DomainException('Reset no longer valid.');
                }

                $claim = $pdo->prepare(
                    "UPDATE password_resets SET used_at = NOW()
                     WHERE id = ? AND token_hash = ? AND used_at IS NULL AND expires_at > NOW()"
                );
                $claim->execute([(int)$reset['id'], $tokenHash]);
                if ($claim->rowCount() !== 1) {
                    throw new DomainException('Reset no longer valid.');
                }

                $update = $pdo->prepare(
                    "UPDATE users
                     SET password_hash = ?
                     WHERE id = ? AND role = 'student'"
                );

                $update->execute([
                    $newHash,
                    (int)$reset['user_id']
                ]);

                $deleteOthers = $pdo->prepare(
                    "DELETE FROM password_resets
                     WHERE user_id = ?
                     AND used_at IS NULL"
                );

                $deleteOthers->execute([
                    (int)$reset['user_id']
                ]);

                $pdo->commit();
                unset($_SESSION['user']);
                session_regenerate_id(true);

                flash(
                    'success',
                    'Your password has been reset successfully. Please log in.'
                );

                redirect('auth/login.php');

            } catch (DomainException $e) {
                if ($pdo->inTransaction()) {
                    $pdo->rollBack();
                }
                $validToken = false;
                $error = 'This password-reset link is invalid or has expired.';
            } catch (Throwable $e) {

                if ($pdo->inTransaction()) {
                    $pdo->rollBack();
                }

                error_log($e->getMessage());

                $error = 'Unable to reset your password. Please try again.';
            }
        }
    }
}

require __DIR__ . '/../includes/header.php';
?>

<div class="form-card narrow">

    <h1>Reset Password</h1>

    <?php if ($error !== ''): ?>

        <div class="alert error">
            <?= e($error) ?>
        </div>

    <?php endif; ?>

    <?php if ($validToken): ?>

        <p>Enter your new password below.</p>

        <form method="POST" action="">

            <input
                type="hidden"
                name="csrf_token"
                value="<?= e(csrf_token()) ?>"
            >

            <input
                type="hidden"
                name="token"
                value="<?= e($token) ?>"
            >

            <label for="new_password">
                New Password
            </label>

            <input
                type="password"
                id="new_password"
                name="new_password"
                minlength="8"
                maxlength="72"
                autocomplete="new-password"
                required
            >

            <label for="confirm_password">
                Confirm New Password
            </label>

            <input
                type="password"
                id="confirm_password"
                name="confirm_password"
                minlength="8"
                maxlength="72"
                autocomplete="new-password"
                required
            >

            <button type="submit" class="button">
                Reset Password
            </button>

        </form>

    <?php else: ?>

        <p>
            This reset link is invalid, expired, or has already been used.
        </p>

        <a href="<?= BASE_URL ?>/auth/forgot_password.php">
            Request Another Reset Link
        </a>

    <?php endif; ?>

</div>

<?php require __DIR__ . '/../includes/footer.php'; ?>
