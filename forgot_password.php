<?php

require_once __DIR__ . '/includes/auth.php';

$pageTitle = 'Password Recovery';

require __DIR__ . '/includes/header.php';

?>

<div class="form-card narrow">

    <h1>Password Recovery</h1>

    <p>
        If you have forgotten your password,
        please contact the university system administrator.
    </p>

    <p>
        The administrator can assist with resetting
        your account credentials.
    </p>

    <a href="login.php" class="button">
        Back to Login
    </a>

</div>

<?php

require __DIR__ . '/includes/footer.php';

?>
