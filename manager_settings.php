<?php
require_once 'user/controllers/AuthController.php';
require_once 'user/models/UserModel.php';

$auth = new AuthController();
if (!$auth->checkSession() || $_SESSION['user_role'] !== 'Manager') {
    header('Location: manager_login.php');
    exit;
}

$db = Database::getInstance();
$message = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['save_settings'])) {
    foreach ($_POST['settings'] as $key => $value) {
        $stmt = $db->prepare("UPDATE system_settings SET setting_value = ? WHERE setting_key = ?");
        $stmt->execute([$value, $key]);
    }
    $message = "Settings updated successfully.";
}

// Fetch settings
$settings = $db->query("SELECT * FROM system_settings")->fetchAll();

$activePage = 'settings';
include 'manager/views/layouts/header.php';
include 'manager/views/layouts/sidebar.php';
?>

<div class="main-content">
    <div class="header-actions">
        <h1>System Settings</h1>
        <p style="color: var(--text-light);">Configure bank-wide limits and rules.</p>
    </div>

    <?php if ($message): ?>
        <div style="background: #e3fdf1; color: #10ac84; padding: 15px; border-radius: 12px; margin-bottom: 25px;">
            <i class="fa-solid fa-circle-check"></i> <?php echo $message; ?>
        </div>
    <?php endif; ?>

    <div class="table-card" style="max-width: 800px;">
        <form method="POST">
            <?php foreach ($settings as $s): ?>
                <div style="margin-bottom: 25px;">
                    <label style="display: block; font-weight: 600; margin-bottom: 8px;">
                        <?php echo ucwords(str_replace('_', ' ', $s['setting_key'])); ?>
                    </label>
                    <p style="font-size: 0.85rem; color: var(--text-light); margin-bottom: 10px;"><?php echo $s['description']; ?></p>
                    <input type="text" name="settings[<?php echo $s['setting_key']; ?>]" class="form-control" value="<?php echo htmlspecialchars($s['setting_value']); ?>" style="max-width: 300px;">
                </div>
            <?php endforeach; ?>
            
            <hr style="border: 0; border-top: 1px solid #eee; margin: 30px 0;">
            <button type="submit" name="save_settings" class="btn btn-primary">Save Configuration</button>
        </form>
    </div>
</div>

<?php include 'manager/views/layouts/footer.php'; ?>
