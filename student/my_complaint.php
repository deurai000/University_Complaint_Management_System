<?php

require_once __DIR__ . '/../includes/student_auth.php';

$studentId = (int) current_user()['id'];

$stmt = $pdo->prepare(
    "SELECT
        id,
        title,
        category,
        status,
        created_at
     FROM complaints
     WHERE student_id = ?
     ORDER BY created_at DESC"
);

$stmt->execute([$studentId]);

$complaints = $stmt->fetchAll();

$pageTitle = 'My Complaints';

require __DIR__ . '/../includes/header.php';

require __DIR__ . '/../includes/navbar.php';

?>

<h1>My Complaints</h1>

<p class="muted">
    View your submitted complaints and their current status.
</p>

<div class="table-wrap">

<table>

    <thead>

        <tr>
            <th>ID</th>
            <th>Title</th>
            <th>Category</th>
            <th>Status</th>
            <th>Date Submitted</th>
            <th>Action</th>
        </tr>

    </thead>

    <tbody>

    <?php foreach ($complaints as $complaint): ?>

        <tr>

            <td>
                #<?= (int)$complaint['id'] ?>
            </td>

            <td>
                <?= e($complaint['title']) ?>
            </td>

            <td>
                <?= e($complaint['category']) ?>
            </td>

            <td>
                <span class="status">
                    <?= e($complaint['status']) ?>
                </span>
            </td>

            <td>
                <?= e($complaint['created_at']) ?>
            </td>

            <td>

                <a href="complaint_details.php?id=<?= (int)$complaint['id'] ?>">
                    View Details
                </a>

            </td>

        </tr>

    <?php endforeach; ?>

    <?php if (empty($complaints)): ?>

        <tr>

            <td colspan="6">
                You have not submitted any complaints yet.
            </td>

        </tr>

    <?php endif; ?>

    </tbody>

</table>

</div>

<a href="submit_complaint.php" class="button">
    Submit New Complaint
</a>

<?php

require __DIR__ . '/../includes/footer.php';

?>
