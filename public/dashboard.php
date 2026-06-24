<?php
require_once __DIR__ . '/../config/init.php';

Middleware::requireLogin();

$auth = new Auth();
$user = $auth->getCurrentUser();

require __DIR__ . '/../views/header.php';
?>

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-6">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4 class="mb-0">User Dashboard</h4>
                    <a href="<?= BASE_PATH ?>/public/logout.php" class="btn btn-sm btn-outline-danger">Logout</a>
                </div>
                <div class="card-body">
                    <h5>Welcome, <?= sanitize($user['username']) ?>!</h5>
                    <hr>
                    <dl class="row">
                        <dt class="col-sm-4">Email</dt>
                        <dd class="col-sm-8"><?= sanitize($user['email']) ?></dd>

                        <dt class="col-sm-4">Role</dt>
                        <dd class="col-sm-8"><span class="badge bg-info"><?= sanitize($user['role_name']) ?></span></dd>

                        <dt class="col-sm-4">Status</dt>
                        <dd class="col-sm-8">
                            <span class="badge <?= $user['status'] === 'active' ? 'bg-success' : 'bg-danger' ?>">
                                <?= ucfirst(sanitize($user['status'])) ?>
                            </span>
                        </dd>

                        <dt class="col-sm-4">Member Since</dt>
                        <dd class="col-sm-8"><?= date('F j, Y', strtotime($user['created_at'])) ?></dd>
                    </dl>

                    <?php if ($user['role_name'] === 'Admin'): ?>
                    <a href="<?= BASE_PATH ?>/admin/dashboard.php" class="btn btn-warning mt-3">Go to Admin Panel</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require __DIR__ . '/../views/footer.php'; ?>
