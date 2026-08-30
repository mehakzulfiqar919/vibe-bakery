<?php
/**
 * ============================================================
 * ADMIN MODEL
 * ============================================================
 * Handles admin authentication (login lookup + password check).
 * Passwords are verified with password_verify() against a
 * bcrypt hash — never compared or stored in plain text.
 */

class AdminModel
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    /**
     * Attempt to authenticate an admin by username + password.
     * Returns the admin row (without password_hash) on success, or null on failure.
     */
    public function attemptLogin(string $username, string $password): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM admins WHERE username = ? LIMIT 1');
        $stmt->execute([$username]);
        $admin = $stmt->fetch();

        if (!$admin || !password_verify($password, $admin['password_hash'])) {
            return null; // generic failure — caller shows a generic error (no username enumeration)
        }

        // Update last_login timestamp
        $update = $this->db->prepare('UPDATE admins SET last_login = NOW() WHERE id = ?');
        $update->execute([$admin['id']]);

        unset($admin['password_hash']);
        return $admin;
    }

    /**
     * Change an admin's password (used by a future "change password" feature).
     */
    public function updatePassword(int $adminId, string $newPassword): void
    {
        $hash = password_hash($newPassword, PASSWORD_BCRYPT);
        $stmt = $this->db->prepare('UPDATE admins SET password_hash = ? WHERE id = ?');
        $stmt->execute([$hash, $adminId]);
    }

    public function findById(int $id): ?array
    {
        $stmt = $this->db->prepare('SELECT id, username, full_name, last_login FROM admins WHERE id = ?');
        $stmt->execute([$id]);
        $admin = $stmt->fetch();
        return $admin ?: null;
    }
}
