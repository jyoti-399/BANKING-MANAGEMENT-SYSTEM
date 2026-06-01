<?php
require_once __DIR__ . '/../../includes/Database.php';

class UserModel {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    public function findByEmail($email) {
        $stmt = $this->db->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        return $stmt->fetch();
    }

    public function findById($id) {
        $stmt = $this->db->prepare("SELECT * FROM users WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function getAccount($userId) {
        $stmt = $this->db->prepare("SELECT * FROM accounts WHERE user_id = ?");
        $stmt->execute([$userId]);
        return $stmt->fetch();
    }

    public function updatePassword($userId, $hashedPassword) {
        $stmt = $this->db->prepare("UPDATE users SET password = ? WHERE id = ?");
        return $stmt->execute([$hashedPassword, $userId]);
    }

    public function incrementFailedAttempts($email) {
        $stmt = $this->db->prepare("UPDATE users SET failed_attempts = failed_attempts + 1 WHERE email = ?");
        $stmt->execute([$email]);
        
        // Lock account if attempts >= 3
        $stmt = $this->db->prepare("UPDATE users SET status = 'Locked' WHERE email = ? AND failed_attempts >= 3");
        $stmt->execute([$email]);
    }

    public function resetFailedAttempts($userId) {
        $stmt = $this->db->prepare("UPDATE users SET failed_attempts = 0 WHERE id = ?");
        $stmt->execute([$userId]);
    }

    public function logAudit($userId, $action, $ip) {
        $stmt = $this->db->prepare("INSERT INTO audit_logs (user_id, action, ip_address) VALUES (?, ?, ?)");
        $stmt->execute([$userId, $action, $ip]);
    }
}
