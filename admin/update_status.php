
<?php
require_once __DIR__ . '/../includes/admin_auth.php';

// Only allow POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('admin/view_complaint.php');
}

verify_csrf();

// Get submitted information
$id = filter_input(INPUT_POST, 'complaint_id', FILTER_VALIDATE_INT);
$status = $_POST['status'] ?? '';
$response = trim(post_text('response'));

$allowedStatuses = [
    'Pending',
    'In Progress',
    'Resolved',
    'Rejected'
];

// Validate information
if (
    !$id ||
    !is_string($_POST['response'] ?? '') ||
    !in_array($status, $allowedStatuses, true) ||
    strlen($response) > 10000
) {
    flash('error', 'Invalid complaint information.');
    redirect('admin/view_complaint.php');
}

// Check whether complaint exists
$stmt = $pdo->prepare(
    "SELECT status FROM complaints WHERE id = ?"
);
$stmt->execute([$id]);

$oldStatus = $stmt->fetchColumn();

if ($oldStatus === false) {
    flash('error', 'Complaint not found.');
    redirect('admin/view_complaint.php');
}

try {
    $pdo->beginTransaction();

    // Update complaint status and admin response
    $update = $pdo->prepare(
        "UPDATE complaints
         SET status = ?,
             admin_response = ?,
             updated_at = NOW()
         WHERE id = ?"
    );

    $update->execute([$status, $response, $id]);

    // Record status history
    $history = $pdo->prepare(
        "INSERT INTO complaint_status_history
        (complaint_id, changed_by, old_status, new_status, note)
        VALUES (?, ?, ?, ?, ?)"
    );

    $history->execute([
        $id,
        (int) current_user()['id'],
        $oldStatus,
        $status,
        $response !== '' ? $response : 'Complaint status updated.'
    ]);

    // Record administrator activity
    log_admin_action(
        $pdo,
        (int) current_user()['id'],
        "Updated complaint #$id from $oldStatus to $status"
    );

    $pdo->commit();

    flash('success', 'Complaint updated successfully.');

} catch (Throwable $e) {

    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }

    error_log($e->getMessage());

    flash('error', 'Unable to update complaint.');
}

// Return administrator to the complaint list
redirect('admin/view_complaint.php');
