<?php
require_once '../core/Controller.php';
require_once '../models/User.php';

class AuthController extends Controller {
    private $userModel;

    public function __construct() {
        $this->userModel = new User();
    }

    public function login() {
        // If already logged in
        if (isset($_SESSION['admin_logged_in'])) {
            $this->redirect('/dashboard/index');
        }

        $error = '';
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            // CSRF Check
            if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
                $error = "CSRF Token Validation Failed!";
            } else {
                $email = filter_var(trim($_POST['email']), FILTER_SANITIZE_EMAIL);
                $password = $_POST['password'];

                $result = $this->userModel->authenticate($email, $password);
                if ($result['success']) {
                    $_SESSION['admin_logged_in'] = true;
                    $_SESSION['admin_user_id'] = $result['user']['id'];
                    $_SESSION['admin_role'] = $result['user']['role_name'];
                    $_SESSION['admin_email'] = $result['user']['email'];
                    
                    // Log the login
                    $this->userModel->logAction($result['user']['id'], 'Logged in to Admin Panel', $_SERVER['REMOTE_ADDR']);

                    $this->redirect('/dashboard/index');
                } else {
                    $error = $result['error'];
                }
            }
        }

        // Generate CSRF token
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }

        $this->view('auth/login', ['error' => $error, 'csrf_token' => $_SESSION['csrf_token']]);
    }

    public function logout() {
        if (isset($_SESSION['admin_user_id'])) {
            $this->userModel->logAction($_SESSION['admin_user_id'], 'Logged out of Admin Panel', $_SERVER['REMOTE_ADDR']);
        }
        
        unset($_SESSION['admin_logged_in']);
        unset($_SESSION['admin_user_id']);
        unset($_SESSION['admin_role']);
        unset($_SESSION['admin_email']);
        session_destroy();
        
        $this->redirect('/auth/login');
    }
}
