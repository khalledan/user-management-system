<?php
require_once __DIR__ . '/../config/init.php';

Middleware::requireRole('Admin');

$db = Database::getInstance();

// All users (join with roles for display)
$users = $db->query(
    'SELECT u.id, u.username, u.email, r.role_name, u.role_id, u.status, u.created_at
       FROM users u
       JOIN roles r ON u.role_id = r.id
      ORDER BY u.created_at DESC'
)->fetchAll();

// All available roles (for dropdown)
$roles = $db->query('SELECT * FROM roles ORDER BY id')->fetchAll();

require __DIR__ . '/../views/header.php';
?>

<div class="container mt-5">
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
        <h2>Admin Dashboard</h2>
        <div>
            <span class="me-3">Logged in as <strong><?= sanitize($_SESSION['username']) ?></strong></span>
            <a href="<?= BASE_PATH ?>/public/dashboard.php" class="btn btn-sm btn-outline-primary me-2">User Dashboard</a>
            <a href="<?= BASE_PATH ?>/public/logout.php" class="btn btn-sm btn-outline-danger">Logout</a>
        </div>
    </div>

    <div class="card">
        <div class="card-header"><h5 class="mb-0">All Users</h5></div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-striped table-hover mb-0" id="users-table">
                    <thead class="table-dark">
                        <tr>
                            <th>ID</th>
                            <th>Username</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th>Status</th>
                            <th>Created</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($users as $u): ?>
                        <tr data-user-id="<?= $u['id'] ?>">
                            <td><?= $u['id'] ?></td>
                            <td><?= sanitize($u['username']) ?></td>
                            <td><?= sanitize($u['email']) ?></td>
                            <td>
                                <select class="form-select form-select-sm role-select" data-user-id="<?= $u['id'] ?>">
                                    <?php foreach ($roles as $role): ?>
                                    <option value="<?= $role['id'] ?>" <?= $role['id'] === (int)$u['role_id'] ? 'selected' : '' ?>>
                                        <?= sanitize($role['role_name']) ?>
                                    </option>
                                    <?php endforeach; ?>
                                </select>
                            </td>
                            <td>
                                <span class="badge status-badge <?= $u['status'] === 'active' ? 'bg-success' : 'bg-danger' ?>">
                                    <?= ucfirst(sanitize($u['status'])) ?>
                                </span>
                            </td>
                            <td><?= date('Y-m-d', strtotime($u['created_at'])) ?></td>
                            <td>
                                <button class="btn btn-sm toggle-status <?= $u['status'] === 'active' ? 'btn-warning' : 'btn-success' ?>"
                                        data-user-id="<?= $u['id'] ?>"
                                        data-status="<?= $u['status'] ?>">
                                    <?= $u['status'] === 'active' ? 'Ban' : 'Activate' ?>
                                </button>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Toast notification container -->
<div class="position-fixed bottom-0 end-0 p-3" style="z-index: 11">
    <div id="toast" class="toast align-items-center text-white border-0" role="alert">
        <div class="d-flex">
            <div class="toast-body"></div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
        </div>
    </div>
</div>

<?php require __DIR__ . '/../views/footer.php'; ?>
<script src="<?= BASE_PATH ?>/assets/js/admin.js"></script>
