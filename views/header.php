<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Management System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="<?= BASE_PATH ?>/assets/css/style.css">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="<?= BASE_PATH ?>/public/index.php">User Management</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <?php if (!empty($_SESSION['logged_in'])): ?>
                        <li class="nav-item">
                            <span class="nav-link text-light">
                                👤 <?= sanitize($_SESSION['username']) ?>
                                (<?= sanitize($_SESSION['role_name']) ?>)
                            </span>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="<?= BASE_PATH ?>/public/dashboard.php">Dashboard</a>
                        </li>
                        <?php if (($_SESSION['role_name'] ?? '') === 'Admin'): ?>
                        <li class="nav-item">
                            <a class="nav-link" href="<?= BASE_PATH ?>/admin/dashboard.php">Admin</a>
                        </li>
                        <?php endif; ?>
                        <li class="nav-item">
                            <a class="nav-link" href="<?= BASE_PATH ?>/public/logout.php">Logout</a>
                        </li>
                    <?php else: ?>
                        <li class="nav-item"><a class="nav-link" href="<?= BASE_PATH ?>/public/login.php">Login</a></li>
                        <li class="nav-item"><a class="nav-link" href="<?= BASE_PATH ?>/public/register.php">Register</a></li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>
    <main>
