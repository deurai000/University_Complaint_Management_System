<?php

require_once __DIR__ . '/../includes/auth.php';

echo '<h2>Admin Session Diagnostic</h2>';

echo '<pre>';

print_r($_SESSION['user'] ?? 'No user session found');

echo '</pre>';

echo '<p>Current role: ' .
    htmlspecialchars($_SESSION['user']['role'] ?? 'NOT SET') .
    '</p>';