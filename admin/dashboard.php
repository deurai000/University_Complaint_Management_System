<?php

require_once __DIR__ . '/../includes/admin_auth.php';

$stmt = $pdo->query(
    "SELECT
        COUNT(*) AS total,
        SUM(status = 'Pending') AS pending,
        SUM(status = 'In Progress') AS in_progress,
        SUM(status = 'Resolved') AS resolved,
        SUM(status = 'Rejected') AS rejected
     FROM complaints"
);

$stats = $stmt->fetch();

$pageTitle = 'Admin Dashboard';

require __DIR__ . '/../includes/header.php';

require __DIR__ . '/../includes/navbar.php';

?>

<h1>Administrator Dashboard</h1>

<p>
    Welcome,
    <strong><?= e(current_user()['full_name']) ?></strong>
</p>

<div class="stats">

    <div class="stat">
        <strong><?= (int)$stats['total'] ?></strong>
        <span>Total Complaints</span>
    </div>

    <div class="stat">
        <strong><?= (int)$stats['pending'] ?></strong>
        <span>Pending</span>
    </div>

    <div class="stat">
        <strong><?= (int)$stats['in_progress'] ?></strong>
        <span>In Progress</span>
    </div>

    <div class="stat">
        <strong><?= (int)$stats['resolved'] ?></strong>
        <span>Resolved</span>
    </div>

    <div class="stat">
        <strong><?= (int)$stats['rejected'] ?></strong>
        <span>Rejected</span>
    </div>

</div>

<div class="actions">

    <a href="view_complaints.php" class="button">
        Manage Complaints
    </a>

    <a href="manage_users.php"
       class="button secondary">

        Manage Students

    </a>

</div>

<h2>Recent Complaints</h2>

<?php

$recent = $pdo->query(
    "SELECT
        c.id,
        c.title,
        c.status,
        c.created_at,
        u.full_name
     FROM complaints c
     JOIN users u ON c.student_id = u.id
     ORDER BY c.created_at DESC
     LIMIT 5"
)->fetchAll();

?>

<div class="table-wrap">

<table>

    <thead>
        <tr>
            <th>ID</th>
            <th>Student</th>
            <th>Complaint</th>
            <th>Status</th>
            <th>Action</th>
        </tr>
    </thead>

    <tbody>

    <?php foreach ($recent as $row): ?>

        <tr>

            <td>#<?= (int)$row['id'] ?></td>

            <td><?= e($row['full_name']) ?></td>

            <td><?= e($row['title']) ?></td>

            <td><?= e($row['status']) ?></td>

            <td>
                <a href="complaint_details.php?id=<?= (int)$row['id'] ?>">
                    Review
                </a>
            </td>

        </tr>

    <?php endforeach; ?>

    <?php if (!$recent): ?>

        <tr>
            <td colspan="5">No complaints submitted yet.</td>
        </tr>

    <?php endif; ?>

    </tbody>

</table>

</div>

<?php

require __DIR__ . '/../includes/footer.php';

?>
