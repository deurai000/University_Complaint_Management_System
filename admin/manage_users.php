<?php

require_once __DIR__ . '/../includes/admin_auth.php';

// Process account activation/deactivation
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    verify_csrf();

    $userId = filter_input(
        INPUT_POST,
        'user_id',
        FILTER_VALIDATE_INT
    );

    if (!$userId) {

        flash('error', 'Invalid student account.');

        redirect('manage_users.php');

    }

    $stmt = $pdo->prepare(
        "UPDATE users
         SET is_active = IF(is_active = 1, 0, 1)
         WHERE id = ?
         AND role = 'student'"
    );

    $stmt->execute([$userId]);

    if ($stmt->rowCount() > 0) {

        log_admin_action(
            $pdo,
            (int)current_user()['id'],
            "Changed account status for student #$userId"
        );

        flash(
            'success',
            'Student account status updated.'
        );

    } else {

        flash(
            'error',
            'Student not found or account status unchanged.'
        );

    }

    redirect('manage_users.php');

}

// Retrieve students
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
)->fetchAll();

$pageTitle = 'Manage Students';

require __DIR__ . '/../includes/header.php';

require __DIR__ . '/../includes/navbar.php';

?>

<h1>Manage Student Accounts</h1>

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

            <td>
                <?= e($student['full_name']) ?>
            </td>

            <td>
                <?= e($student['email']) ?>
            </td>

            <td>
                <?= e($student['student_number']) ?>
            </td>

            <td>

                <?= $student['is_active']
                    ? 'Active'
                    : 'Inactive'
                ?>

            </td>

            <td>
                <?= e($student['created_at']) ?>
            </td>

            <td>

                <form method="POST" class="inline">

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
                        data-confirm="Change this student's account status?"
                    >

                        <?= $student['is_active']
                            ? 'Deactivate'
                            : 'Activate'
                        ?>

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

<?php

require __DIR__ . '/../includes/footer.php';

?>
