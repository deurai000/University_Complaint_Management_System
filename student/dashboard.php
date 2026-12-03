
<?php

require_once __DIR__ . '/../includes/student_auth.php';

$studentId = (int) current_user()['id'];

$stmt = $pdo->prepare(
    "SELECT
        COUNT(*) AS total,
        SUM(status = 'Pending') AS pending,
        SUM(status = 'In Progress') AS in_progress,
        SUM(status = 'Resolved') AS resolved
     FROM complaints
     WHERE student_id = ?"
);

$stmt->execute([$studentId]);

$stats = $stmt->fetch();

$pageTitle = 'Student Dashboard';

require __DIR__ . '/../includes/header.php';

?>

<h1>Student Dashboard</h1>

<p>
    Welcome back,
    <strong><?= e(current_user()['full_name']) ?></strong>
</p>

<section class="student-encouragement" aria-labelledby="student-encouragement-title">
    <h2 id="student-encouragement-title">It’s okay to speak up</h2>
    <p>If something is affecting your university experience, you can tell us in your own words. Start with what happened and what would help. You can follow any updates in My Complaints.</p>
    <a class="button" href="<?= BASE_URL ?>/student/submit_complaint.php">Submit a Complaint</a>
</section>

<div class="stats">

    <div class="stat">
        <strong><?= (int)($stats['total'] ?? 0) ?></strong>
        <span>Total Complaints</span>
    </div>

    <div class="stat">
        <strong><?= (int)($stats['pending'] ?? 0) ?></strong>
        <span>Pending</span>
    </div>

    <div class="stat">
        <strong><?= (int)($stats['in_progress'] ?? 0) ?></strong>
        <span>In Progress</span>
    </div>

    <div class="stat">
        <strong><?= (int)($stats['resolved'] ?? 0) ?></strong>
        <span>Resolved</span>
    </div>

</div>

<?php

require __DIR__ . '/../includes/footer.php';

?>
