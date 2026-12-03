<?php

require_once __DIR__ . '/includes/auth.php';

if (!empty($_SESSION['user'])) {

    if ($_SESSION['user']['role'] === 'admin') {

        redirect('admin/dashboard.php');

    } else {

        redirect('student/dashboard.php');

    }

}

$pageTitle = 'Welcome';

require __DIR__ . '/includes/header.php';

?>

<section class="hero">

    <h1>
        University Complaint Management System
    </h1>

    <p>
        A centralized platform for university students
        to submit complaints and track their progress.
    </p>

    <div class="actions">

    <a class="button"
       href="<?= BASE_URL ?>/auth/login.php">
        Student Login
    </a>

    <a class="button secondary"
       href="<?= BASE_URL ?>/auth/admin_login.php">
        Administrator Login
    </a>

    <a class="button secondary"
       href="<?= BASE_URL ?>/auth/register.php">
        Student Registration
    </a>

</div>

    <p class="muted">
        Students must log in before submitting complaints.
        Anonymous complaints are not accepted.
    </p>

</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
