<?php
require_once __DIR__ . '/../config/init.php';

$auth   = new Auth();
$errors = [];
$banned = isset($_GET['error']) && $_GET['error'] === 'banned';

if ($banned) {
    $errors[] = 'Your account has been suspended.';
}

// Already logged in → redirect
if ($auth->isLoggedIn()) {
    redirect('/public/dashboard.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    $result = $auth->login($email, $password);
    if ($result['success']) {
        redirect($result['role_name'] === 'Admin' ? '/admin/dashboard.php' : '/public/dashboard.php');
    }
    $errors = $result['errors'];
}

require __DIR__ . '/../views/header.php';
?>

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-4">
            <h2 class="text-center mb-4">Login</h2>
            <?= $errors ? renderErrors($errors) : '' ?>
            <form method="POST" novalidate>
                <div class="mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" name="email" id="email" class="form-control" required autocomplete="email">
                </div>
                <div class="mb-3">
                    <label for="password" class="form-label">Password</label>
                    <input type="password" name="password" id="password" class="form-control" required autocomplete="current-password">
                </div>
                <button type="submit" class="btn btn-primary w-100">Login</button>
            </form>
            <div class="mt-3 text-center">
                <a href="<?= BASE_PATH ?>/public/forgot-password.php">Forgot password?</a><br>
                <a href="<?= BASE_PATH ?>/public/register.php">Create an account</a>
            </div>
        </div>
    </div>
</div>

<?php require __DIR__ . '/../views/footer.php'; ?>
