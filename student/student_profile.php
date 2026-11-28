<?php

require_once __DIR__ . '/../includes/student_auth.php';

$studentId = (int) current_user()['id'];

$stmt = $pdo->prepare(
    "SELECT
        full_name,
        email,
        student_number,
        created_at
     FROM users
     WHERE id = ? AND role = 'student'"
);

$stmt->execute([$studentId]);

$student = $stmt->fetch();

if (!$student) {

    http_response_code(404);
    exit('Student profile not found.');

}

$pageTitle = 'Student Profile';

require __DIR__ . '/../includes/header.php';

require __DIR__ . '/../includes/navbar.php';

?>

<div class="form-card">

    <h1>Student Profile</h1>

    <p>
        <strong>Full Name:</strong>
        <?= e($student['full_name']) ?>
    </p>

    <p>
        <strong>Email:</strong>
        <?= e($student['email']) ?>
    </p>

    <p>
        <strong>Student Number:</strong>
        <?= e($student['student_number']) ?>
    </p>

    <p>
        <strong>Registered On:</strong>
        <?= e($student['created_at']) ?>
    </p>

    <a href="edit_profile.php" class="button">
        Edit Profile
    </a>

</div>

<?php

require __DIR__ . '/../includes/footer.php';

?>
