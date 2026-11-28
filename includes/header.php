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

    <a class="brand"
       href="<?= BASE_URL ?>/index.php">

        UCMS

    </a>

    <nav>

        <?php if ($user): ?>

            <span>
                Hello, <?= e($user['full_name']) ?>
            </span>

            <a href="<?= BASE_URL ?>/logout.php">
                Logout
            </a>

        <?php else: ?>

            <a href="<?= BASE_URL ?>/login.php">
                Login
            </a>

            <a href="<?= BASE_URL ?>/register.php">
                Register
            </a>

        <?php endif; ?>

    </nav>

</header>

<main class="container">

<?php show_flash(); ?>
