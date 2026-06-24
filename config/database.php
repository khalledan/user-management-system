<?php
declare(strict_types=1);

/**
 * Database — PDO Singleton
 *
 * Provides a single PDO connection across the entire application.
 * All queries use prepared statements (no raw SQL interpolation).
 */

class Database
{
    private static ?PDO $instance = null;

    // ── Adjust these for your environment ──────────────────
    private const DB_HOST    = 'localhost';
    private const DB_NAME    = 'user_management';
    private const DB_USER    = 'root';
    private const DB_PASS    = '';
    private const DB_CHARSET = 'utf8mb4';
    // ───────────────────────────────────────────────────────

    private const OPTIONS = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,  // throw exceptions
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,       // return associative arrays
        PDO::ATTR_EMULATE_PREPARES   => false,                  // real prepared statements
        PDO::ATTR_STRINGIFY_FETCHES  => false,                  // keep native types
    ];

    public static function getInstance(): PDO
    {
        if (self::$instance === null) {
            $dsn = sprintf(
                'mysql:host=%s;dbname=%s;charset=%s',
                self::DB_HOST,
                self::DB_NAME,
                self::DB_CHARSET
            );
            self::$instance = new PDO($dsn, self::DB_USER, self::DB_PASS, self::OPTIONS);
        }
        return self::$instance;
    }

    // Prevent direct instantiation / cloning / unserialization
    private function __construct() {}
    private function __clone() {}
    public function __wakeup(): void
    {
        throw new \RuntimeException('Cannot unserialize singleton');
    }
}
