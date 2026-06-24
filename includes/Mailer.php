<?php
declare(strict_types=1);

/**
 * Simulated Mailer — Password Reset
 *
 * In production, replace the log-based "send" with a real mail library
 * such as PHPMailer or Symfony Mailer.  The interface stays the same.
 *
 * Tables used:  password_resets
 */

class Mailer
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    /**
     * Generate a reset token, persist it, and "send" the link.
     * Returns the same message regardless of whether the email exists
     * (prevents user enumeration).
     */
    public function sendResetLink(string $email): array
    {
        $stmt = $this->db->prepare('SELECT id FROM users WHERE email = :email LIMIT 1');
        $stmt->execute(['email' => $email]);

        if (!$stmt->fetch()) {
            return ['success' => true, 'message' => 'If the email exists, a reset link has been sent.'];
        }

        // Invalidate any previous tokens for this email
        $this->db->prepare('DELETE FROM password_resets WHERE email = :email')
            ->execute(['email' => $email]);

        $token     = bin2hex(random_bytes(32));
        $expiresAt = date('Y-m-d H:i:s', strtotime('+1 hour'));

        $stmt = $this->db->prepare(
            'INSERT INTO password_resets (email, token, expires_at) VALUES (:email, :token, :expires_at)'
        );
        $stmt->execute([
            'email'      => $email,
            'token'      => $token,
            'expires_at' => $expiresAt,
        ]);

        $resetLink = 'http://' . ($_SERVER['HTTP_HOST'] ?? 'localhost')
                   . BASE_PATH . '/public/reset-password.php?token=' . $token;

        // 📝 Log the link (simulated send)
        error_log("[PASSWORD RESET] $email — $resetLink");

        return ['success' => true, 'message' => 'If the email exists, a reset link has been sent.'];
    }

    /**
     * Validate a reset token (exists + not expired).
     */
    public function validateToken(string $token): ?array
    {
        $stmt = $this->db->prepare(
            'SELECT * FROM password_resets WHERE token = :token AND expires_at > NOW() LIMIT 1'
        );
        $stmt->execute(['token' => $token]);
        return $stmt->fetch() ?: null;
    }

    /**
     * Complete password reset using a valid token.
     */
    public function resetPassword(string $token, string $newPassword): array
    {
        $record = $this->validateToken($token);
        if (!$record) {
            return ['success' => false, 'errors' => ['Invalid or expired reset token.']];
        }

        if (strlen($newPassword) < 8) {
            return ['success' => false, 'errors' => ['Password must be at least 8 characters.']];
        }

        $hashed = password_hash($newPassword, PASSWORD_BCRYPT, ['cost' => 12]);

        $this->db->prepare('UPDATE users SET password = :password WHERE email = :email')
            ->execute(['password' => $hashed, 'email' => $record['email']]);

        // Clean up used tokens
        $this->db->prepare('DELETE FROM password_resets WHERE email = :email')
            ->execute(['email' => $record['email']]);

        return ['success' => true, 'message' => 'Password has been reset. You can now log in with your new password.'];
    }
}
