
<?php

require_once __DIR__ . '/../includes/admin_auth.php';

// Process student activation/deactivation
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    verify_csrf();

    $userId = filter_input(
        INPUT_POST,
        'user_id',
        FILTER_VALIDATE_INT
    );

    if (!$userId) {
        flash('error', 'Invalid student account.');
        redirect('admin/manage_users.php');
    }

    try {

        // Find the student account
        $stmt = $pdo->prepare(
            "SELECT id, is_active
             FROM users
             WHERE id = ? AND role = 'student'"
        );

        $stmt->execute([$userId]);

        $student = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$student) {
            flash('error', 'Student account not found.');
            redirect('admin/manage_users.php');
        }

        // Toggle account status
        $newStatus = (int)$student['is_active'] === 1 ? 0 : 1;

        $update = $pdo->prepare(
            "UPDATE users
             SET is_active = ?
             WHERE id = ? AND role = 'student'"
        );

        $update->execute([$newStatus, $userId]);

        // Record administrator activity
        log_admin_action(
            $pdo,
            (int)current_user()['id'],
            ($newStatus === 1 ? 'Activated' : 'Deactivated')
            . " student account #$userId"
        );

        flash(
            'success',
            $newStatus === 1
                ? 'Student account activated successfully.'
                : 'Student account deactivated successfully.'
        );

    } catch (PDOException $e) {

        error_log($e->getMessage());

        flash('error', 'Unable to update student account.');

    }

    redirect('admin/manage_users.php');
}

// Retrieve all student accounts
$students = $pdo->query(
    "SELECT
        id,
        full_name,
        email,
        student_number,
        is_active,
        created_at
     FROM users
     WHERE role = 'student'
     ORDER BY created_at DESC"
)->fetchAll(PDO::FETCH_ASSOC);

$pageTitle = 'Manage Students';

require __DIR__ . '/../includes/header.php';
require __DIR__ . '/../includes/navbar.php';

?>

<h1>Manage Student Accounts</h1>

<?php show_flash(); ?>

<div class="table-wrap">

<table>

    <thead>
        <tr>
            <th>Name</th>
            <th>Email</th>
            <th>Student Number</th>
            <th>Account Status</th>
            <th>Registered</th>
            <th>Action</th>
        </tr>
    </thead>

    <tbody>

    <?php foreach ($students as $student): ?>

        <tr>
            <td><?= e($student['full_name']) ?></td>

            <td><?= e($student['email']) ?></td>

            <td><?= e($student['student_number']) ?></td>

            <td>
                <?= (int)$student['is_active'] === 1
                    ? 'Active'
                    : 'Inactive' ?>
            </td>

            <td><?= e($student['created_at']) ?></td>

            <td>
                <form method="POST"
                      action="<?= BASE_URL ?>/admin/manage_users.php"
                      class="inline">

                    <input
                        type="hidden"
                        name="csrf_token"
                        value="<?= e(csrf_token()) ?>"
                    >

                    <input
                        type="hidden"
                        name="user_id"
                        value="<?= (int)$student['id'] ?>"
                    >

                    <button
                        type="submit"
                        class="button small secondary"
                        onclick="return confirm('Change this student account status?');"
                    >
                        <?= (int)$student['is_active'] === 1
                            ? 'Deactivate'
                            : 'Activate' ?>
                    </button>

                </form>
            </td>
        </tr>

    <?php endforeach; ?>

    <?php if (empty($students)): ?>
        <tr>
            <td colspan="6">No registered students found.</td>
        </tr>
    <?php endif; ?>

    </tbody>

</table>

</div>

<?php require __DIR__ . '/../includes/footer.php'; ?>
