<?php

declare(strict_types=1);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Securely display text
function e(?string $value): string {

    return htmlspecialchars(
        $value ?? '',
        ENT_QUOTES | ENT_SUBSTITUTE,
        'UTF-8'
    );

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

        redirect('login.php');

    }

}

// Check user role
function require_role(string $role): void {

    require_login();

    if (
        ($_SESSION['user']['role'] ?? '') !== $role
    ) {

        http_response_code(403);

        exit('Access denied.');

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
