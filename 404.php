<?php

http_response_code(404);

require_once __DIR__ . '/includes/auth.php';

$pageTitle = 'Page Not Found';

require __DIR__ . '/includes/header.php';

?>

<div class="form-card">

    <h1>404 - Page Not Found</h1>

    <p>
        Sorry, the requested page could not be found.
    </p>

    <a href="<?= BASE_URL ?>/index.php" class="button">
        Return to Homepage
    </a>

</div>

<?php

require __DIR__ . '/includes/footer.php';

?>
