<?php
require_once __DIR__ . '/../config/init.php';

$auth    = new Auth();
$loggedIn = $auth->isLoggedIn();
require __DIR__ . '/../views/header.php';
?>

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-8 text-center">
            <h1 class="display-4">User Management System</h1>
            <p class="lead mt-3">Secure authentication &amp; Role-Based Access Control built with pure PHP and MySQL.</p>
            <hr class="my-4">

            <?php if ($loggedIn): ?>
                <p>Welcome back, <strong><?= sanitize($_SESSION['username']) ?></strong>!</p>
                <div class="d-flex justify-content-center gap-3">
                    <a href="<?= BASE_PATH ?>/public/dashboard.php" class="btn btn-primary btn-lg">Dashboard</a>
                    <a href="<?= BASE_PATH ?>/public/logout.php" class="btn btn-outline-secondary btn-lg">Logout</a>
                </div>
            <?php else: ?>
                <p>Please register or log in to continue.</p>
                <div class="d-flex justify-content-center gap-3">
                    <a href="<?= BASE_PATH ?>/public/register.php" class="btn btn-success btn-lg">Register</a>
                    <a href="<?= BASE_PATH ?>/public/login.php" class="btn btn-primary btn-lg">Login</a>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php require __DIR__ . '/../views/footer.php'; ?>
