<?php
declare(strict_types=1);

/**
 * Middleware — Route protection & Role-Based Access Control
 *
 * Usage in any page:
 *   Middleware::requireLogin();
 *   Middleware::requireRole('Admin');
 *   Middleware::checkBanned();
 */

class Middleware
{
    /**
     * Redirect unauthenticated users to the login page.
     */
    public static function requireLogin(): void
    {
        $auth = new Auth();
        if (!$auth->isLoggedIn()) {
            redirect('/public/login.php');
        }
    }

    /**
     * Restrict access to one or more roles.
     * Example:  Middleware::requireRole('Admin', 'Moderator');
     */
    public static function requireRole(string ...$roles): void
    {
        self::requireLogin();

        $roleName = $_SESSION['role_name'] ?? '';
        if (!in_array($roleName, $roles, true)) {
            http_response_code(403);
            echo '<h1>403 Forbidden</h1><p>You do not have permission to access this resource.</p>';
            exit;
        }
    }

    /**
     * If the current user has been banned, log them out immediately.
     * Called globally from init.php for every request.
     */
    public static function checkBanned(): void
    {
        if (empty($_SESSION['logged_in'])) {
            return;
        }

        $auth = new Auth();
        $user = $auth->getCurrentUser();

        if ($user && $user['status'] === 'banned') {
            $auth->logout();
            redirect('/public/login.php?error=banned');
        }
    }
}
