<?php

require_once __DIR__ . '/auth.php';

$pageTitle = $pageTitle ?? APP_NAME;

$user = current_user();

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>
        <?= e($pageTitle) ?> | UCMS
    </title>

    <link rel="stylesheet"
          href="<?= BASE_URL ?>/assets/css/style.css">

    <script defer
            src="<?= BASE_URL ?>/assets/js/script.js">
    </script>

</head>

<body>

<header class="topbar">

    <span class="brand">

        UCMS

    </span>

    <div class="topbar-controls">

        <?php if ($user): ?>

            <span class="welcome">
                Hello, <?= e($user['full_name']) ?>
            </span>

            <a class="topbar-action topbar-logout" href="<?= BASE_URL ?>/auth/logout.php">
                Logout
            </a>

            <?php require __DIR__ . '/navbar.php'; ?>

        <?php else: ?>

            <a class="topbar-action topbar-login" href="<?= BASE_URL ?>/auth/login.php">
                Login
            </a>

            <a class="topbar-action topbar-register" href="<?= BASE_URL ?>/auth/register.php">
                Register
            </a>

        <?php endif; ?>

    </div>

</header>

<main class="container">

<?php show_flash(); ?>
