<?php
declare(strict_types=1);

/**
 * Application Bootstrap
 *
 * Every public / admin page should require this file first.
 * It handles:
 *   1. Session config (secure cookies, strict mode)
 *   2. Error reporting & timezone
 *   3. Base URL constant
 *   4. Database connection
 *   5. Autoloader for includes/ classes
 *   6. Global ban check for logged-in users
 */

// ── Session Security ──────────────────────────────────────
if (session_status() === PHP_SESSION_NONE) {
    ini_set('session.use_strict_mode', '1');
    ini_set('session.use_only_cookies', '1');
    ini_set('session.cookie_httponly', '1');
    ini_set('session.cookie_samesite', 'Strict');
    ini_set('session.cookie_lifetime', '0');       // browser-session cookie
    ini_set('session.gc_maxlifetime', '7200');     // 2 hours server-side
    session_start();
}

// ── Environment ───────────────────────────────────────────
error_reporting(E_ALL);
ini_set('display_errors', '0');      // set to '1' for development
date_default_timezone_set('UTC');

// ── Base URL (used in all redirects / links) ─────────────
define('BASE_PATH', '/user-management-system');

// ── Database ──────────────────────────────────────────────
require_once __DIR__ . '/database.php';

// ── Autoloader (maps class → includes/ClassName.php) ─────
require_once __DIR__ . '/../includes/functions.php';
spl_autoload_register(function (string $class) {
    $file = __DIR__ . '/../includes/' . $class . '.php';
    if (file_exists($file)) {
        require_once $file;
    }
});

// ── Global ban check ─────────────────────────────────────
if (!empty($_SESSION['logged_in'])) {
    try {
        Middleware::checkBanned();
    } catch (\Throwable $e) {
        // Fail silently — let the page handle auth
    }
}
