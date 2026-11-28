<?php

require_once __DIR__ . '/../includes/admin_auth.php';

$status = $_GET['status'] ?? '';

$allowedStatuses = [
    'Pending',
    'In Progress',
    'Resolved',
    'Rejected'
];

$sql = "
    SELECT
        c.id,
        c.title,
        c.category,
        c.status,
        c.created_at,
        u.full_name,
        u.student_number
    FROM complaints c
    JOIN users u ON c.student_id = u.id
";

$params = [];

if (in_array($status, $allowedStatuses, true)) {

    $sql .= " WHERE c.status = ?";

    $params[] = $status;

}

$sql .= " ORDER BY c.created_at DESC";

$stmt = $pdo->prepare($sql);

$stmt->execute($params);

$complaints = $stmt->fetchAll();

$pageTitle = 'Manage Complaints';

require __DIR__ . '/../includes/header.php';

require __DIR__ . '/../includes/navbar.php';

?>

<h1>Manage Complaints</h1>

<form method="GET" class="filter">

    <div>

        <label>Filter by Status</label>

        <select name="status">

            <option value="">All Complaints</option>

            <?php foreach ($allowedStatuses as $s): ?>

                <option
                    value="<?= e($s) ?>"
                    <?= $status === $s ? 'selected' : '' ?>
                >
                    <?= e($s) ?>
                </option>

            <?php endforeach; ?>

        </select>

    </div>

    <button class="button" type="submit">
        Filter
    </button>

</form>

<div class="table-wrap">

<table>

    <thead>

        <tr>
            <th>ID</th>
            <th>Student</th>
            <th>Student Number</th>
            <th>Title</th>
            <th>Category</th>
            <th>Status</th>
            <th>Date</th>
            <th>Action</th>
        </tr>

    </thead>

    <tbody>

    <?php foreach ($complaints as $c): ?>

        <tr>

            <td>#<?= (int)$c['id'] ?></td>

            <td><?= e($c['full_name']) ?></td>

            <td><?= e($c['student_number']) ?></td>

            <td><?= e($c['title']) ?></td>

            <td><?= e($c['category']) ?></td>

            <td>
                <span class="status">
                    <?= e($c['status']) ?>
                </span>
            </td>

            <td><?= e($c['created_at']) ?></td>

            <td>
                <a href="complaint_details.php?id=<?= (int)$c['id'] ?>">
                    Review
                </a>
            </td>

        </tr>

    <?php endforeach; ?>

    <?php if (empty($complaints)): ?>

        <tr>
            <td colspan="8">No complaints found.</td>
        </tr>

    <?php endif; ?>

    </tbody>

</table>

</div>

<?php

require __DIR__ . '/../includes/footer.php';

?>
