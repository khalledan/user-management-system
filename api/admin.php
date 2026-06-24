<?php
declare(strict_types=1);

/**
 * Admin AJAX API
 *
 * Endpoints (POST):
 *   action=toggle_status&user_id=N   — ban / unban a user
 *   action=change_role&user_id=N&role_id=M  — change a user's role
 */

require_once __DIR__ . '/../config/init.php';

Middleware::requireRole('Admin');

$db     = Database::getInstance();
$action = $_POST['action'] ?? '';
$userId = (int) ($_POST['user_id'] ?? 0);

if ($userId <= 0) {
    jsonResponse(['success' => false, 'message' => 'Invalid user ID.'], 400);
}

switch ($action) {

    case 'toggle_status':
        $stmt = $db->prepare('SELECT status FROM users WHERE id = :id LIMIT 1');
        $stmt->execute(['id' => $userId]);
        $user = $stmt->fetch();

        if (!$user) {
            jsonResponse(['success' => false, 'message' => 'User not found.'], 404);
        }

        $newStatus = $user['status'] === 'active' ? 'banned' : 'active';
        $db->prepare('UPDATE users SET status = :status WHERE id = :id')
            ->execute(['status' => $newStatus, 'id' => $userId]);

        jsonResponse([
            'success'    => true,
            'new_status' => $newStatus,
            'message'    => "User status updated to {$newStatus}.",
        ]);
        break;

    case 'change_role':
        $newRoleId = (int) ($_POST['role_id'] ?? 0);

        // Validate role exists
        $stmt = $db->prepare('SELECT id FROM roles WHERE id = :id LIMIT 1');
        $stmt->execute(['id' => $newRoleId]);
        if (!$stmt->fetch()) {
            jsonResponse(['success' => false, 'message' => 'Invalid role selected.'], 400);
        }

        $db->prepare('UPDATE users SET role_id = :role_id WHERE id = :id')
            ->execute(['role_id' => $newRoleId, 'id' => $userId]);

        jsonResponse([
            'success' => true,
            'message' => 'User role updated successfully.',
        ]);
        break;

    default:
        jsonResponse(['success' => false, 'message' => 'Unknown action.'], 400);
}
