
<?php

require_once __DIR__ . '/../includes/admin_auth.php';

// Get complaint ID
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id) {
    http_response_code(404);
    exit('Invalid complaint ID.');
}

// Fetch complaint and student information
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

// Fetch complaint status history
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

<h1>Review Complaint #<?= (int)$complaint['id'] ?></h1>

<div class="form-card">

    <!-- Student Information -->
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

    <!-- Complaint Information -->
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

    <hr>

    <!-- Student Attachment -->
    <h2>Student Attachment</h2>

    <?php if (!empty($complaint['attachment'])): ?>

        <?php
        $file = basename($complaint['attachment']);

        $fileUrl = BASE_URL . '/uploads/complaints/' . rawurlencode($file);

        $extension = strtolower(pathinfo($file, PATHINFO_EXTENSION));
        ?>

        <?php if (in_array($extension, ['jpg', 'jpeg', 'png'], true)): ?>

            <div style="margin: 15px 0;">

                <img
                    src="<?= e($fileUrl) ?>"
                    alt="Student uploaded attachment"
                    style="
                        max-width: 100%;
                        max-height: 500px;
                        object-fit: contain;
                        border: 1px solid #ddd;
                        border-radius: 8px;
                    "
                >

            </div>

            <p>
                <a href="<?= e($fileUrl) ?>" target="_blank" rel="noopener">
                    Open Full Image
                </a>
            </p>

        <?php elseif ($extension === 'pdf'): ?>

            <p>
                <a href="<?= e($fileUrl) ?>" target="_blank" rel="noopener">
                    Open PDF Attachment
                </a>
            </p>

        <?php else: ?>

            <p>Unsupported attachment format.</p>

        <?php endif; ?>

    <?php else: ?>

        <p>No attachment submitted by the student.</p>

    <?php endif; ?>

    <hr>

    <!-- Update Complaint -->
    <h2>Update Complaint</h2>

    <form method="POST" action="<?= BASE_URL ?>/admin/update_status.php">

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
                ['Pending', 'In Progress', 'Resolved', 'Rejected'] as $s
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

        <textarea name="response" rows="5"><?= e($complaint['admin_response']) ?></textarea>

        <button type="submit" class="button">
            Save Changes
        </button>

    </form>

</div>

<!-- Complaint Status History -->
<h2>Complaint Status History</h2>

<ul class="history">

    <?php if (!empty($records)): ?>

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

                <?php if (!empty($record['note'])): ?>

                    <p><?= e($record['note']) ?></p>

                <?php endif; ?>

            </li>

        <?php endforeach; ?>

    <?php else: ?>

        <li>No status history available.</li>

    <?php endif; ?>

</ul>

<?php

require __DIR__ . '/../includes/footer.php';

?>
