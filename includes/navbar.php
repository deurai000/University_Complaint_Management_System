<nav class="subnav">

<?php if (($user['role'] ?? '') === 'admin'): ?>

    <a href="<?= BASE_URL ?>/admin/dashboard.php">
        Dashboard
    </a>

    <a href="<?= BASE_URL ?>/admin/view_complaints.php">
        Complaints
    </a>

    <a href="<?= BASE_URL ?>/admin/manage_users.php">
        Manage Users
    </a>

    <a href="<?= BASE_URL ?>/admin/admin_profile.php">
        Profile
    </a>

<?php elseif (($user['role'] ?? '') === 'student'): ?>

    <a href="<?= BASE_URL ?>/student/dashboard.php">
        Dashboard
    </a>

    <a href="<?= BASE_URL ?>/student/submit_complaint.php">
        Submit Complaint
    </a>

    <a href="<?= BASE_URL ?>/student/my_complaints.php">
        My Complaints
    </a>

    <a href="<?= BASE_URL ?>/student/student_profile.php">
        Profile
    </a>

<?php endif; ?>

</nav>
