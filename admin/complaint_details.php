<?php

require_once __DIR__ . '/../includes/admin_auth.php';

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
    "SELECT
        c.*,
        u.full_name,
        u.email,
        u.student_number
     FROM complaints c
     JOIN users u ON c.student_id = u.id
     WHERE c.id = ?"
);

$stmt->execute([$id]);

$complaint = $stmt->fetch();

if (!$complaint) {

    http_response_code(404);
    exit('Complaint not found.');

}

// Status history
$history = $pdo->prepare(
    "SELECT
        h.*,
        u.full_name AS actor
     FROM complaint_status_history h
     LEFT JOIN users u ON h.changed_by = u.id
     WHERE h.complaint_id = ?
     ORDER BY h.created_at DESC"
);

$history->execute([$id]);

$records = $history->fetchAll();

$pageTitle = 'Review Complaint';

require __DIR__ . '/../includes/header.php';

require __DIR__ . '/../includes/navbar.php';

?>

<h1>
    Review Complaint #<?= (int)$complaint['id'] ?>
</h1>

<div class="form-card">

    <h2>Student Information</h2>

    <p>
        <strong>Name:</strong>
        <?= e($complaint['full_name']) ?>
    </p>

    <p>
        <strong>Student Number:</strong>
        <?= e($complaint['student_number']) ?>
    </p>

    <p>
        <strong>Email:</strong>
        <?= e($complaint['email']) ?>
    </p>

    <hr>

    <h2>Complaint Information</h2>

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
        <strong>Current Status:</strong>
        <?= e($complaint['status']) ?>
    </p>

    <p>
        <strong>Submitted:</strong>
        <?= e($complaint['created_at']) ?>
    </p>

    <?php if ($complaint['attachment']): ?>

        <p>
            <strong>Attachment:</strong>
            <?= e($complaint['attachment']) ?>
        </p>

    <?php endif; ?>

    <hr>

    <h2>Update Complaint</h2>

    <form method="POST" action="update_status.php">

        <input
            type="hidden"
            name="csrf_token"
            value="<?= e(csrf_token()) ?>"
        >

        <input
            type="hidden"
            name="complaint_id"
            value="<?= (int)$complaint['id'] ?>"
        >

        <label>Complaint Status</label>

        <select name="status" required>

            <?php foreach (
                ['Pending', 'In Progress', 'Resolved', 'Rejected']
                as $s
            ): ?>

                <option
                    value="<?= e($s) ?>"
                    <?= $complaint['status'] === $s ? 'selected' : '' ?>
                >
                    <?= e($s) ?>
                </option>

            <?php endforeach; ?>

        </select>

        <label>Administrator Response</label>

        <textarea
            name="response"
            rows="5"
        ><?= e($complaint['admin_response']) ?></textarea>

        <button type="submit" class="button">
            Save Changes
        </button>

    </form>

</div>

<h2>Complaint Status History</h2>

<ul class="history">

    <?php foreach ($records as $record): ?>

        <li>

            <strong>
                <?= e($record['new_status']) ?>
            </strong>

            — <?= e($record['created_at']) ?>

            <p>
                Updated by:
                <?= e($record['actor'] ?? 'System') ?>
            </p>

            <?php if ($record['note']): ?>

                <p><?= e($record['note']) ?></p>

            <?php endif; ?>

        </li>

    <?php endforeach; ?>

</ul>

<?php

require __DIR__ . '/../includes/footer.php';

?>
