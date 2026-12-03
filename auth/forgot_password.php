<?php
declare(strict_types=1);

use PHPMailer\PHPMailer\PHPMailer;

require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../config/mail.php';
require_once __DIR__ . '/../vendor/autoload.php';

$pageTitle = 'Password Recovery';

$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    verify_csrf();

    $email = trim($_POST['email'] ?? '');

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $error = 'Please enter a valid email address.';

    } else {

        // Generic message protects account privacy.
        $message = 'If an active student account exists with this email, a reset link will be sent.';

        try {

            // Find active student account.
            $stmt = $pdo->prepare(
                "SELECT id, email
                 FROM users
                 WHERE email = ?
                 AND role = 'student'
                 AND is_active = 1
                 LIMIT 1"
            );

            $stmt->execute([$email]);

            $user = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($user) {

                // Generate secure reset token.
                $token = bin2hex(random_bytes(32));

                $tokenHash = hash('sha256', $token);

                // Delete previous unused tokens.
                $delete = $pdo->prepare(
                    "DELETE FROM password_resets
                     WHERE user_id = ?
                     AND used_at IS NULL"
                );

                $delete->execute([(int)$user['id']]);

                // Save hashed token in database.
                $insert = $pdo->prepare(
                    "INSERT INTO password_resets
                     (user_id, token_hash, expires_at)
                     VALUES (?, ?, DATE_ADD(NOW(), INTERVAL 1 HOUR))"
                );

                $insert->execute([
                    (int)$user['id'],
                    $tokenHash
                ]);

                // Generate reset URL.
                $resetUrl = 'http://' . $_SERVER['HTTP_HOST']
                    . BASE_URL
                    . '/auth/reset_password.php?token='
                    . urlencode($token);

                try {

                    // Initialize PHPMailer.
                    $mail = new PHPMailer(true);

                    // SMTP configuration.
                    $mail->isSMTP();

                    $mail->Host = SMTP_HOST;
                    $mail->SMTPAuth = true;

                    $mail->Username = SMTP_USERNAME;
                    $mail->Password = SMTP_PASSWORD;

                    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
                    $mail->Port = SMTP_PORT;

                    $mail->CharSet = 'UTF-8';

                    // Sender.
                    $mail->setFrom(
                        MAIL_FROM_EMAIL,
                        MAIL_FROM_NAME
                    );

                    // Recipient.
                    $mail->addAddress($user['email']);

                    // Email format.
                    $mail->isHTML(true);

                    $mail->Subject = 'UCMS Password Reset';

                    $safeResetUrl = htmlspecialchars(
                        $resetUrl,
                        ENT_QUOTES | ENT_SUBSTITUTE,
                        'UTF-8'
                    );

                    $mail->Body = '
                        <h2>UCMS Password Recovery</h2>

                        <p>Hello,</p>

                        <p>
                            We received a request to reset
                            your UCMS account password.
                        </p>

                        <p>
                            Click the button below to create
                            a new password.
                        </p>

                        <p>
                            <a href="' . $safeResetUrl . '"
                               style="
                                   background-color:#2563eb;
                                   color:white;
                                   padding:12px 20px;
                                   text-decoration:none;
                                   border-radius:5px;
                                   display:inline-block;
                               ">
                                Reset My Password
                            </a>
                        </p>

                        <p>
                            This link expires in one hour
                            and can only be used once.
                        </p>

                        <p>
                            If you did not request this,
                            please ignore this email.
                        </p>

                        <p>Regards,<br>UCMS Support</p>
                    ';

                    // Plain-text alternative.
                    $mail->AltBody =
                        "We received a request to reset your UCMS password.\n\n"
                        . "Open this link to reset your password:\n"
                        . $resetUrl
                        . "\n\nThis link expires in one hour.";

                    // Send email.
                    $mail->send();

                } catch (Throwable $e) {

                    // Delete token if email delivery fails.
                    $delete = $pdo->prepare(
                        "DELETE FROM password_resets
                         WHERE user_id = ?
                         AND token_hash = ?"
                    );

                    $delete->execute([
                        (int)$user['id'],
                        $tokenHash
                    ]);

                    error_log(
                        'UCMS email error: ' . $e->getMessage()
                    );
                }
            }

        } catch (Throwable $e) {

            error_log(
                'UCMS password recovery error: ' . $e->getMessage()
            );
        }
    }
}

require __DIR__ . '/../includes/header.php';
?>

<div class="form-card narrow">

    <h1>Password Recovery</h1>

    <p>Enter your registered student email address.</p>

    <?php if ($error !== ''): ?>

        <div class="alert error">
            <?= e($error) ?>
        </div>

    <?php endif; ?>

    <?php if ($message !== ''): ?>

        <div class="alert success">
            <?= e($message) ?>
        </div>

    <?php endif; ?>

    <form method="POST" action="">

        <input
            type="hidden"
            name="csrf_token"
            value="<?= e(csrf_token()) ?>"
        >

        <label for="email">Registered Email</label>

        <input
            type="email"
            id="email"
            name="email"
            placeholder="Enter your registered email"
            required
        >

        <button type="submit" class="button">
            Send Reset Link
        </button>

    </form>

    <p>
        <a href="<?= BASE_URL ?>/auth/login.php">
            Back to Login
        </a>
    </p>

</div>

<?php require __DIR__ . '/../includes/footer.php'; ?>
