<?php if (in_array($user['role'] ?? '', ['admin', 'student'], true)): ?>
<details class="site-menu">
    <summary class="topbar-action menu-toggle" aria-label="Navigation menu">
        <span class="menu-bars" aria-hidden="true"></span>
    </summary>
    <nav class="subnav" aria-label="Page navigation">

<?php if (($user['role'] ?? '') === 'admin'): ?>

    <a href="<?= BASE_URL ?>/admin/dashboard.php">
        Dashboard
    </a>

    <a href="<?= BASE_URL ?>/admin/view_complaint.php">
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

    <a href="<?= BASE_URL ?>/student/my_complaint.php">
        My Complaints
    </a>

    <a href="<?= BASE_URL ?>/student/student_profile.php">
        Profile
    </a>

<?php endif; ?>

    </nav>
</details>
<?php endif; ?>
