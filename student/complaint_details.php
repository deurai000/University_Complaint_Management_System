<?php

require_once __DIR__ . '/../includes/student_auth.php';

$studentId = (int) current_user()['id'];

$id = filter_input(
    INPUT_GET,
    'id',
    FILTER_VALIDATE_INT
);

if (!$id) {

    http_response_code(404);
    exit('Invalid complaint ID.');

}

$stmt = $pdo->prepare(
    "SELECT *
     FROM complaints
     WHERE id = ? AND student_id = ?"
);

$stmt->execute([$id, $studentId]);

$complaint = $stmt->fetch();

if (!$complaint) {

    http_response_code(404);
    exit('Complaint not found or access denied.');

}

// Retrieve complaint history
$history = $pdo->prepare(
    "SELECT
        new_status,
        note,
        created_at
     FROM complaint_status_history
     WHERE complaint_id = ?
     ORDER BY created_at DESC"
);

$history->execute([$id]);

$records = $history->fetchAll();

$pageTitle = 'Complaint Details';

require __DIR__ . '/../includes/header.php';


?>

<h1>
    Complaint #<?= (int)$complaint['id'] ?>
</h1>

<div class="form-card">

    <p>
        <strong>Title:</strong>
        <?= e($complaint['title']) ?>
    </p>

    <p>
        <strong>Category:</strong>
        <?= e($complaint['category']) ?>
    </p>

    <p>
        <strong>Description:</strong>
    </p>

    <p>
        <?= nl2br(e($complaint['description'])) ?>
    </p>

    <p>
        <strong>Status:</strong>

        <span class="status">
            <?= e($complaint['status']) ?>
        </span>

    </p>

    <p>
        <strong>Date Submitted:</strong>
        <?= e($complaint['created_at']) ?>
    </p>

    <hr>

    <?php if (!empty($complaint['attachment'])): ?>
        <p><a href="<?= BASE_URL ?>/attachment.php?id=<?= (int)$complaint['id'] ?>" target="_blank" rel="noopener">View supporting attachment</a></p>
    <?php endif; ?>

    <h3>Administrator Response</h3>

    <?php if (!empty($complaint['admin_response'])): ?>

        <p>
            <?= nl2br(e($complaint['admin_response'])) ?>
        </p>

    <?php else: ?>

        <p class="muted">
            No administrator response yet.
        </p>

    <?php endif; ?>

</div>

<h2>Status History</h2>

<ul class="history">

    <?php foreach ($records as $record): ?>

        <li>

            <strong>
                <?= e($record['new_status']) ?>
            </strong>

            — <?= e($record['created_at']) ?>

            <?php if ($record['note']): ?>

                <p><?= e($record['note']) ?></p>

            <?php endif; ?>

        </li>

    <?php endforeach; ?>

    <?php if (empty($records)): ?>

        <li>No status history available.</li>

    <?php endif; ?>

</ul>

<a href="my_complaint.php" class="button secondary">
    Back to My Complaints
</a>

<?php

require __DIR__ . '/../includes/footer.php';

?>
