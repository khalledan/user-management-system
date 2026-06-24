<?php
require_once __DIR__ . '/../config/init.php';

$errors  = [];
$success = '';
$token   = $_GET['token'] ?? '';

$mailer = new Mailer();
$record = $mailer->validateToken($token);

if (!$record) {
    $errors[] = 'Invalid or expired reset link. Please request a new one.';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $record) {
    $password = $_POST['password'] ?? '';
    $confirm  = $_POST['confirm_password'] ?? '';

    if ($password !== $confirm) {
        $errors[] = 'Passwords do not match.';
    } else {
        $result = $mailer->resetPassword($token, $password);
        if ($result['success']) {
            $success = $result['message'];
        } else {
            $errors = $result['errors'];
        }
    }
}

require __DIR__ . '/../views/header.php';
?>

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-4">
            <h2 class="text-center mb-4">Reset Password</h2>
            <?= $errors ? renderErrors($errors) : '' ?>
            <?= $success ? renderSuccess($success) : '' ?>

            <?php if ($record && !$success): ?>
            <form method="POST" novalidate>
                <div class="mb-3">
                    <label for="password" class="form-label">New Password (min. 8 characters)</label>
                    <input type="password" name="password" id="password" class="form-control" required minlength="8" autocomplete="new-password">
                </div>
                <div class="mb-3">
                    <label for="confirm_password" class="form-label">Confirm Password</label>
                    <input type="password" name="confirm_password" id="confirm_password" class="form-control" required minlength="8" autocomplete="new-password">
                </div>
                <button type="submit" class="btn btn-primary w-100">Reset Password</button>
            </form>
            <?php endif; ?>

            <div class="mt-3 text-center">
                <a href="<?= BASE_PATH ?>/public/login.php">Back to Login</a>
            </div>
        </div>
    </div>
</div>

<?php require __DIR__ . '/../views/footer.php'; ?>
