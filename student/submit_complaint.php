<?php

require_once __DIR__ . '/../includes/student_auth.php';

$error = '';
$title = '';
$category = '';
$description = '';
$allowedCategories = ['Academic', 'Facilities', 'Administration', 'IT Services', 'Accommodation', 'Other'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    verify_csrf();

    $submittedTitle = $_POST['title'] ?? '';
    $title = is_string($submittedTitle) ? trim($submittedTitle, ' ') : '';

    $category = trim(post_text('category'));

    $description = trim(post_text('description'));

    if (preg_match('/\A(?=.{1,180}\z)\p{L}+(?: +\p{L}+)*\z/u', $title) !== 1) {

        $error = 'Use only letters and spaces in the complaint title (up to 180 characters).';

    } elseif (
        !in_array($category, $allowedCategories, true) ||
        strlen($description) < 10 || strlen($description) > 60000
    ) {

        $error = 'Please complete all fields correctly.';

    } else {

        $attachment = null;

        // Process optional attachment
        if (isset($_FILES['attachment']) && ($_FILES['attachment']['error'] ?? null) !== UPLOAD_ERR_NO_FILE) {

            $file = $_FILES['attachment'];
            if (!is_array($file) || !is_string($file['name'] ?? null)
                || !is_string($file['tmp_name'] ?? null) || !is_int($file['error'] ?? null)
                || !is_int($file['size'] ?? null)) {
                $error = 'Invalid attachment. Choose one PDF, PNG or JPG up to 5 MB.';
            } else {

                $allowedTypes = [
                    'pdf' => 'application/pdf',
                    'png' => 'image/png',
                    'jpg' => 'image/jpeg',
                    'jpeg' => 'image/jpeg'
                ];

                $extension = strtolower(
                    pathinfo(
                        $file['name'],
                        PATHINFO_EXTENSION
                    )
                );

                $mime = '';

                if (
                    $file['error'] === UPLOAD_ERR_OK &&
                    is_uploaded_file($file['tmp_name'])
                ) {

                    $mime = mime_content_type(
                        $file['tmp_name']
                    );

                }

                if (
                    $file['error'] !== UPLOAD_ERR_OK ||
                    $file['size'] > MAX_UPLOAD_BYTES ||
                    !isset($allowedTypes[$extension]) ||
                    $allowedTypes[$extension] !== $mime
                ) {

                    $error =
                        'Invalid attachment. Use PDF, PNG or JPG up to 5 MB.';

                } else {

                    if (!is_dir(UPLOAD_DIR)) {

                        mkdir(UPLOAD_DIR, 0750, true);

                    }

                    $attachment =
                        bin2hex(random_bytes(16)) .
                        '.' . $extension;

                    if (
                        !move_uploaded_file(
                            $file['tmp_name'],
                            UPLOAD_DIR . $attachment
                        )
                    ) {

                        $error = 'Could not upload attachment.';

                        $attachment = null;

                    }

                }
            }

        }

        // Save complaint
        if ($error === '') {

            try {

                $pdo->beginTransaction();

                $studentId =
                    (int) current_user()['id'];

                $stmt = $pdo->prepare(
                    "INSERT INTO complaints
                    (
                        student_id,
                        title,
                        category,
                        description,
                        attachment
                    )
                    VALUES (?, ?, ?, ?, ?)"
                );

                $stmt->execute([
                    $studentId,
                    $title,
                    $category,
                    $description,
                    $attachment
                ]);

                $complaintId =
                    (int) $pdo->lastInsertId();

                // Record initial status
                $history = $pdo->prepare(
                    "INSERT INTO complaint_status_history
                    (
                        complaint_id,
                        changed_by,
                        old_status,
                        new_status,
                        note
                    )
                    VALUES (?, ?, NULL, 'Pending', ?)"
                );

                $history->execute([
                    $complaintId,
                    $studentId,
                    'Complaint submitted'
                ]);

                $pdo->commit();

                flash(
                    'success',
                    'Your complaint has been submitted successfully.'
                );

                redirect('student/my_complaint.php');

            } catch (Throwable $e) {

                if ($pdo->inTransaction()) {
                    $pdo->rollBack();
                }

                if ($attachment !== null && is_file(UPLOAD_DIR . $attachment)) {
                    unlink(UPLOAD_DIR . $attachment);
                }
                error_log('UCMS complaint submission: ' . $e->getMessage());

                $error =
                    'Something went wrong while submitting your complaint.';

            }

        }

    }

}

$pageTitle = 'Submit Complaint';

require __DIR__ . '/../includes/header.php';


?>

<div class="form-card">

    <h1>Submit a Complaint</h1>

    <p class="muted">
        Your complaint will be associated with your
        registered student account.
    </p>

    <?php if ($error): ?>

        <div class="alert error">
            <?= e($error) ?>
        </div>

    <?php endif; ?>

    <form method="POST"
          enctype="multipart/form-data">

        <input type="hidden"
               name="csrf_token"
               value="<?= e(csrf_token()) ?>">

        <label>Complaint Title</label>

        <input
            type="text"
            name="title"
            value="<?= e($title) ?>"
            maxlength="180"
            pattern=" *\p{L}+( +\p{L}+)* *"
            aria-describedby="title-help"
            required
        >

        <small id="title-help">Use letters and spaces only.</small>

        <label>Complaint Category</label>

        <select name="category" required>

            <option value="">Select Category</option>

            <?php foreach ($allowedCategories as $option): ?>
                <option value="<?= e($option) ?>" <?= $category === $option ? 'selected' : '' ?>><?= e($option) ?></option>
            <?php endforeach; ?>

        </select>

        <label>Complaint Description</label>

        <textarea
            name="description"
            rows="7"
            minlength="10"
            required
        ><?= e($description) ?></textarea>

        <label>Supporting Document (Optional)</label>

        <input
            type="file"
            name="attachment"
            accept=".pdf,.png,.jpg,.jpeg"
        >

        <p class="muted">
            Maximum size: 5 MB.
            Accepted formats: PDF, PNG, JPG.
        </p>

        <button type="submit" class="button">
            Submit Complaint
        </button>

    </form>

</div>

<?php

require __DIR__ . '/../includes/footer.php';

?>
