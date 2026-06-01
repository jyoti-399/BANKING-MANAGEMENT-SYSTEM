<?php
require_once '../core/Database.php';

class User {
    private $pdo;

    public function __construct() {
        $this->pdo = Database::getInstance();
    }

    public function authenticate($email, $password) {
        $stmt = $this->pdo->prepare("SELECT l.*, r.name as role_name FROM login l LEFT JOIN roles r ON l.role_id = r.id WHERE l.email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user) {
            // Check if account is locked
            if ($user['status'] == 'Locked') {
                return ['success' => false, 'error' => 'Account is locked.'];
            }

            // Verify password (supporting both legacy plaintext and new hashes)
            // In a real migration, we'd force hash update.
            $passwordMatch = false;
            if (password_verify($password, $user['password'])) {
                $passwordMatch = true;
            } elseif ($password === $user['password']) {
                $passwordMatch = true;
                // Rehash password for future
                $newHash = password_hash($password, PASSWORD_DEFAULT);
                $updateStmt = $this->pdo->prepare("UPDATE login SET password = ? WHERE id = ?");
                $updateStmt->execute([$newHash, $user['id']]);
            }

            if ($passwordMatch) {
                return ['success' => true, 'user' => $user];
            } else {
                return ['success' => false, 'error' => 'Invalid password.'];
            }
        }
        return ['success' => false, 'error' => 'User not found.'];
    }

    public function logAction($userId, $action, $ipAddress) {
        $stmt = $this->pdo->prepare("INSERT INTO audit_logs (user_id, action, ip_address) VALUES (?, ?, ?)");
        $stmt->execute([$userId, $action, $ipAddress]);
    }
}
