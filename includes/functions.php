<?php

declare(strict_types=1);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Securely display text
function post_text(string $key): string {
    $value = $_POST[$key] ?? '';
    return is_string($value) ? $value : '';
}

function e(?string $value): string {

    return htmlspecialchars(
        $value ?? '',
        ENT_QUOTES | ENT_SUBSTITUTE,
        'UTF-8'
    );

}

function valid_full_name(string $name): bool {
    return preg_match('/\A(?=.{1,120}\z)\p{L}[\p{L}\p{M}]*(?:[ ’\x27-]+\p{L}[\p{L}\p{M}]*)*\z/u', $name) === 1;
}

const PASSWORD_REQUIREMENTS = 'Use at least 8 characters, including an uppercase letter, a number, and a symbol.';

function valid_new_password(string $password): bool {
    return strlen($password) <= 72
        && preg_match('/\A(?=.*\p{Lu})(?=.*[0-9])(?=.*[\p{P}\p{S}])[^\x00]{8,}\z/us', $password) === 1;
}

// Redirect users
function redirect(string $path): never {

    header(
        'Location: ' . BASE_URL . '/' . ltrim($path, '/')
    );

    exit;
}

// Generate CSRF token
function csrf_token(): string {

    if (empty($_SESSION['csrf_token'])) {

        $_SESSION['csrf_token'] =
            bin2hex(random_bytes(32));

    }

    return $_SESSION['csrf_token'];
}

// Verify CSRF token
function verify_csrf(): void {

    $token = $_POST['csrf_token'] ?? '';

    if (
        !is_string($token) ||
        !hash_equals(csrf_token(), $token)
    ) {

        http_response_code(419);

        exit('Invalid form token.');

    }
}

// Flash messages
function flash(string $type, string $message): void {

    $_SESSION['flash'] = [
        'type' => $type,
        'message' => $message
    ];

}

// Display flash messages
function show_flash(): void {

    if (!empty($_SESSION['flash'])) {

        $f = $_SESSION['flash'];

        echo '<div class="alert ' .
            e($f['type']) . '">' .
            e($f['message']) .
            '</div>';

        unset($_SESSION['flash']);

    }

}

// Check login
function require_login(): void {

    if (empty($_SESSION['user'])) {

        flash('error', 'Please log in first.');

        redirect('auth/login.php');

    }

}

// Check user role
function require_role(PDO $pdo, string $role): void {

    require_login();

    if (
        ($_SESSION['user']['role'] ?? '') !== $role
    ) {

        http_response_code(403);

        exit('Access denied.');

    }

    $stmt = $pdo->prepare('SELECT is_active FROM users WHERE id = ? AND role = ?');
    $stmt->execute([(int)($_SESSION['user']['id'] ?? 0), $role]);

    if ((int)$stmt->fetchColumn() !== 1) {
        unset($_SESSION['user'], $_SESSION['csrf_token']);
        flash('error', 'Your account is no longer active.');
        redirect('auth/login.php');
    }

}

// Get current user
function current_user(): array {

    return $_SESSION['user'] ?? [];

}

// Record administrator activity
function log_admin_action(
    PDO $pdo,
    int $adminId,
    string $action
): void {

    $stmt = $pdo->prepare(
        'INSERT INTO admin_logs (admin_id, action)
         VALUES (?, ?)'
    );

    $stmt->execute([$adminId, $action]);

}

function authenticate_user(
    PDO $pdo,
    string $email,
    string $password,
    bool $adminOnly = false
): bool {
    $sql = "SELECT id, full_name, email, password_hash, role
            FROM users
            WHERE email = ? AND is_active = 1";

    if ($adminOnly) {
        $sql .= " AND role = 'admin' LIMIT 1";
    }

    $stmt = $pdo->prepare($sql);
    $stmt->execute([$email]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$user || !password_verify($password, $user['password_hash'])) {
        return false;
    }

    session_regenerate_id(true);
    unset($user['password_hash']);

    if ($adminOnly) {
        $user['id'] = (int)$user['id'];
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }

    $_SESSION['user'] = $user;

    return true;
}
