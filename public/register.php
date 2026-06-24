<?php
require_once __DIR__ . '/../config/init.php';

$auth   = new Auth();
$errors = [];
$success = '';

if ($auth->isLoggedIn()) {
    redirect('/public/dashboard.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    $result = $auth->register($username, $email, $password);
    if ($result['success']) {
        $success = $result['message'];
    } else {
        $errors = $result['errors'];
    }
}

require __DIR__ . '/../views/header.php';
?>

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-4">
            <h2 class="text-center mb-4">Register</h2>
            <?= $errors ? renderErrors($errors) : '' ?>
            <?= $success ? renderSuccess($success) : '' ?>
            <form method="POST" novalidate>
                <div class="mb-3">
                    <label for="username" class="form-label">Username</label>
                    <input type="text" name="username" id="username" class="form-control" required minlength="3" maxlength="50" pattern="[a-zA-Z0-9_]+" autocomplete="username">
                </div>
                <div class="mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" name="email" id="email" class="form-control" required autocomplete="email">
                </div>
                <div class="mb-3">
                    <label for="password" class="form-label">Password (min. 8 characters)</label>
                    <input type="password" name="password" id="password" class="form-control" required minlength="8" autocomplete="new-password">
                </div>
                <button type="submit" class="btn btn-success w-100">Register</button>
            </form>
            <div class="mt-3 text-center">
                Already have an account? <a href="<?= BASE_PATH ?>/public/login.php">Login</a>
            </div>
        </div>
    </div>
</div>

<?php require __DIR__ . '/../views/footer.php'; ?>
