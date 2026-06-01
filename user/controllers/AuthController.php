<?php
require_once __DIR__ . '/../models/UserModel.php';

class AuthController {
    private $userModel;

    public function __construct() {
        $this->userModel = new UserModel();
        if (session_status() == PHP_SESSION_NONE) {
            session_start();
        }
    }

    public function login($email, $password) {
        $user = $this->userModel->findByEmail($email);

        if (!$user) {
            $this->userModel->logAudit(null, "Failed Login Attempt (User not found: $email)", $_SERVER['REMOTE_ADDR']);
            return ['success' => false, 'error' => 'Invalid email or password.'];
        }

        if ($user['status'] == 'Locked') {
            return ['success' => false, 'error' => 'Account is locked due to multiple failed attempts. Please contact support.'];
        }

        // Verify password
        $passwordMatch = false;
        if (password_verify($password, $user['password'])) {
            $passwordMatch = true;
        } elseif ($password === $user['password']) {
            // Support for legacy plaintext password migration
            $passwordMatch = true;
            $newHash = password_hash($password, PASSWORD_DEFAULT);
            $this->userModel->updatePassword($user['id'], $newHash);
        }

        if ($passwordMatch) {
            // Success - Step 1: Password verified
            $_SESSION['pending_user_id'] = $user['id'];
            $_SESSION['otp_code'] = "1234"; // Simulated OTP
            return ['success' => true, 'step' => 'otp'];
        } else {
            // Failure
            $this->userModel->incrementFailedAttempts($email);
            $this->userModel->logAudit($user['id'], 'Failed Login Attempt (Wrong Password)', $_SERVER['REMOTE_ADDR']);
            return ['success' => false, 'error' => 'Invalid email or password.'];
        }
    }

    public function verifyOTP($code) {
        if (isset($_SESSION['pending_user_id']) && $code === $_SESSION['otp_code']) {
            $userId = $_SESSION['pending_user_id'];
            $user = $this->userModel->findById($userId);
            
            $_SESSION['user_id'] = $userId;
            $_SESSION['user_name'] = $user['name'];
            $_SESSION['user_role'] = $user['role'];
            $_SESSION['last_activity'] = time();
            unset($_SESSION['pending_user_id']);
            unset($_SESSION['otp_code']);
            
            $this->userModel->resetFailedAttempts($userId);
            $this->userModel->logAudit($userId, 'User Login (OTP Verified)', $_SERVER['REMOTE_ADDR']);
            return true;
        }
        return false;
    }

    public function loginManager($email, $password) {
        $user = $this->userModel->findByEmail($email);
        if (!$user || ($user['role'] !== 'Manager' && $user['role'] !== 'Cashier')) {
            return ['success' => false, 'error' => 'Unauthorized access.'];
        }

        if (password_verify($password, $user['password']) || $password === $user['password']) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['name'];
            $_SESSION['user_role'] = $user['role'];
            $_SESSION['last_activity'] = time();
            $this->userModel->logAudit($user['id'], $user['role'] . ' Login', $_SERVER['REMOTE_ADDR']);
            return ['success' => true, 'role' => $user['role']];
        }
        return ['success' => false, 'error' => 'Invalid password.'];
    }

    public function checkSession() {
        if (!isset($_SESSION['user_id'])) {
            return false;
        }

        // Auto logout after 15 mins of inactivity
        if (time() - $_SESSION['last_activity'] > 900) {
            $this->logout();
            return false;
        }

        $_SESSION['last_activity'] = time();
        return true;
    }

    public function logout() {
        if (isset($_SESSION['user_id'])) {
            $this->userModel->logAudit($_SESSION['user_id'], 'User Logout', $_SERVER['REMOTE_ADDR']);
        }
        session_unset();
        session_destroy();
    }
}
