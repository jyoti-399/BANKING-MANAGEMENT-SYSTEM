<?php
require_once 'user/controllers/AuthController.php';
require_once 'user/models/UserModel.php';

$auth = new AuthController();
if (!$auth->checkSession()) {
    header('Location: login.php');
    exit;
}

$userModel = new UserModel();
$db = Database::getInstance();

$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['change_password'])) {
    $current = $_POST['current_password'];
    $new = $_POST['new_password'];
    $confirm = $_POST['confirm_password'];

    $user = $userModel->findById($_SESSION['user_id']);

    if (!password_verify($current, $user['password']) && $current !== $user['password']) {
        $error = "Incorrect current password.";
    } elseif ($new !== $confirm) {
        $error = "New passwords do not match.";
    } elseif (strlen($new) < 4) {
        $error = "Password must be at least 4 characters.";
    } else {
        $hashed = password_hash($new, PASSWORD_DEFAULT);
        if ($userModel->updatePassword($_SESSION['user_id'], $hashed)) {
            $message = "Password updated successfully!";
            $userModel->logAudit($_SESSION['user_id'], "Changed Password", $_SERVER['REMOTE_ADDR']);
        }
    }
}

// Fetch login activity
$stmt = $db->prepare("SELECT * FROM audit_logs WHERE user_id = ? AND action LIKE '%Login%' ORDER BY created_at DESC LIMIT 10");
$stmt->execute([$_SESSION['user_id']]);
$activity = $stmt->fetchAll();

$activePage = 'settings';
include 'user/views/layouts/header.php';
include 'user/views/layouts/sidebar.php';
?>

<div class="main-content">
    <div class="header-actions">
        <div>
            <h1>Security Settings</h1>
            <p style="color: var(--text-light);">Manage your password and view recent activity.</p>
        </div>
    </div>

    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 30px;">
        <div class="stat-card">
            <h2>Change Password</h2>
            <p style="margin-bottom: 25px; color: var(--text-light);">We recommend choosing a unique password.</p>

            <?php if ($message): ?>
                <div style="background: #e3fdf1; color: #00b894; padding: 15px; border-radius: 10px; margin-bottom: 20px;">
                    <i class="fa-solid fa-circle-check"></i> <?php echo $message; ?>
                </div>
            <?php endif; ?>

            <?php if ($error): ?>
                <div style="background: #ffe5e5; color: #d63031; padding: 15px; border-radius: 10px; margin-bottom: 20px;">
                    <i class="fa-solid fa-circle-xmark"></i> <?php echo $error; ?>
                </div>
            <?php endif; ?>

            <form method="POST">
                <div class="form-group">
                    <label>Current Password</label>
                    <input type="password" name="current_password" class="form-control" required>
                </div>
                <div class="form-group">
                    <label>New Password</label>
                    <input type="password" name="new_password" class="form-control" required>
                </div>
                <div class="form-group">
                    <label>Confirm New Password</label>
                    <input type="password" name="confirm_password" class="form-control" required>
                </div>
                <button type="submit" name="change_password" class="btn btn-primary" style="width: 100%; margin-top: 20px;">Update Password</button>
            </form>
        </div>

        <div class="recent-transactions">
            <h2>Login Activity</h2>
            <p style="margin-bottom: 20px; color: var(--text-light); font-size: 0.9rem;">Recent sign-in attempts for your account.</p>
            <table>
                <thead>
                    <tr>
                        <th>Time</th>
                        <th>Action</th>
                        <th>IP Address</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($activity as $log): ?>
                    <tr>
                        <td><?php echo date('M d, H:i', strtotime($log['created_at'])); ?></td>
                        <td><?php echo $log['action']; ?></td>
                        <td style="font-family: monospace;"><?php echo $log['ip_address']; ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include 'user/views/layouts/footer.php'; ?>
