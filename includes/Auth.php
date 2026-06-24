<?php
declare(strict_types=1);

/**
 * Authentication handler
 *
 * Responsibilities:
 *   - Register new users (validation, uniqueness, bcrypt hashing)
 *   - Login (verify credentials, check ban status, start session)
 *   - Logout (destroy session)
 *   - Check if user is logged in (with fingerprint validation)
 *   - Return current user data from database
 */

class Auth
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    // ── Register ──────────────────────────────────────────────
    public function register(string $username, string $email, string $password): array
    {
        $errors = [];

        if (strlen($username) < 3 || strlen($username) > 50) {
            $errors[] = 'Username must be between 3 and 50 characters.';
        }
        if (!preg_match('/^[a-zA-Z0-9_]+$/', $username)) {
            $errors[] = 'Username may only contain letters, numbers, and underscores.';
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Please provide a valid email address.';
        }
        if (strlen($password) < 8) {
            $errors[] = 'Password must be at least 8 characters long.';
        }

        if ($errors) {
            return ['success' => false, 'errors' => $errors];
        }

        // Unique username + email (single query)
        $stmt = $this->db->prepare(
            'SELECT username, email FROM users WHERE username = :username OR email = :email LIMIT 2'
        );
        $stmt->execute(['username' => $username, 'email' => $email]);
        $existing = $stmt->fetchAll();

        foreach ($existing as $row) {
            if (strcasecmp($row['username'], $username) === 0) {
                $errors[] = 'Username is already taken.';
            }
            if (strcasecmp($row['email'], $email) === 0) {
                $errors[] = 'Email is already registered.';
            }
        }

        if ($errors) {
            return ['success' => false, 'errors' => $errors];
        }

        $hashed = password_hash($password, PASSWORD_BCRYPT, ['cost' => 12]);

        $stmt = $this->db->prepare(
            'INSERT INTO users (username, email, password, role_id) VALUES (:username, :email, :password, 3)'
        );
        $stmt->execute([
            'username' => $username,
            'email'    => $email,
            'password' => $hashed,
        ]);

        return ['success' => true, 'message' => 'Account created successfully. You can now log in.'];
    }

    // ── Login ─────────────────────────────────────────────────
    public function login(string $email, string $password): array
    {
        if ($email === '' || $password === '') {
            return ['success' => false, 'errors' => ['Email and password are required.']];
        }

        $stmt = $this->db->prepare(
            'SELECT u.*, r.role_name
               FROM users u
               JOIN roles r ON u.role_id = r.id
              WHERE u.email = :email
              LIMIT 1'
        );
        $stmt->execute(['email' => $email]);
        $user = $stmt->fetch();

        if (!$user || !password_verify($password, $user['password'])) {
            return ['success' => false, 'errors' => ['Invalid email or password.']];
        }

        if ($user['status'] === 'banned') {
            return ['success' => false, 'errors' => ['Your account has been suspended. Contact an administrator.']];
        }

        // Session regeneration prevents session fixation attacks
        session_regenerate_id(true);

        $_SESSION['user_id']    = (int) $user['id'];
        $_SESSION['username']   = $user['username'];
        $_SESSION['email']      = $user['email'];
        $_SESSION['role_id']    = (int) $user['role_id'];
        $_SESSION['role_name']  = $user['role_name'];
        $_SESSION['logged_in']  = true;

        // Fingerprint for hijacking detection
        $_SESSION['ip']         = $_SERVER['REMOTE_ADDR'] ?? '';
        $_SESSION['user_agent'] = $_SERVER['HTTP_USER_AGENT'] ?? '';

        return ['success' => true, 'role_name' => $user['role_name']];
    }

    // ── Logout ────────────────────────────────────────────────
    public function logout(): void
    {
        $_SESSION = [];

        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(
                session_name(),
                '',
                time() - 42000,
                $params['path'],
                $params['domain'],
                $params['secure'],
                $params['httponly']
            );
        }

        session_destroy();
    }

    // ── Session validation ────────────────────────────────────
    public function isLoggedIn(): bool
    {
        if (empty($_SESSION['logged_in'])) {
            return false;
        }

        // Fingerprint check — if IP or User-Agent changed, assume hijack
        $ip   = $_SERVER['REMOTE_ADDR'] ?? '';
        $ua   = $_SERVER['HTTP_USER_AGENT'] ?? '';
        if ($_SESSION['ip'] !== $ip || $_SESSION['user_agent'] !== $ua) {
            $this->logout();
            return false;
        }

        return true;
    }

    // ── Get current user from DB ──────────────────────────────
    public function getCurrentUser(): ?array
    {
        if (!$this->isLoggedIn() || !isset($_SESSION['user_id'])) {
            return null;
        }

        $stmt = $this->db->prepare(
            'SELECT u.*, r.role_name
               FROM users u
               JOIN roles r ON u.role_id = r.id
              WHERE u.id = :id
              LIMIT 1'
        );
        $stmt->execute(['id' => $_SESSION['user_id']]);
        return $stmt->fetch() ?: null;
    }
}
