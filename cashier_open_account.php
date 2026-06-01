<?php
require_once 'user/controllers/AuthController.php';
require_once 'user/models/UserModel.php';

$auth = new AuthController();
if (!$auth->checkSession() || $_SESSION['user_role'] !== 'Cashier') {
    header('Location: cashier_login.php');
    exit;
}

$db = Database::getInstance();
$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['open_account'])) {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $type = $_POST['type'];
    $initial = (float)$_POST['initial_deposit'];
    $pwd = password_hash('1234', PASSWORD_DEFAULT); // Default password

    try {
        $db->beginTransaction();
        
        // 1. Create User
        $stmt = $db->prepare("INSERT INTO users (name, email, password, role, status) VALUES (?, ?, ?, 'User', 'Active')");
        $stmt->execute([$name, $email, $pwd]);
        $userId = $db->lastInsertId();
        
        // 2. Generate Account Number (Random 10 digit)
        $accNo = date('y') . str_pad(rand(1, 99999999), 8, '0', STR_PAD_LEFT);
        
        // 3. Create Account (Status = Blocked/Pending)
        $stmt = $db->prepare("INSERT INTO accounts (account_no, user_id, balance, type, status) VALUES (?, ?, ?, ?, 'Blocked')");
        $stmt->execute([$accNo, $userId, $initial, $type]);
        
        // 4. Record Initial Deposit if any
        if ($initial > 0) {
            $stmt = $db->prepare("INSERT INTO transactions (from_account, to_account, amount, type, description, status, handled_by) VALUES (?, ?, ?, 'Credit', ?, 'Completed', ?)");
            $stmt->execute([null, $accNo, $initial, 'Initial Deposit at Account Opening', $_SESSION['user_id']]);
        }
        
        // 5. Log Audit
        $db->prepare("INSERT INTO audit_logs (user_id, action, ip_address) VALUES (?, ?, ?)")
           ->execute([$_SESSION['user_id'], "Opened New Account: $accNo for $name (Pending Activation)", $_SERVER['REMOTE_ADDR']]);
        
        $db->commit();
        $message = "Account $accNo created! Status is PENDING Manager Activation.";
    } catch (Exception $e) {
        $db->rollBack();
        $error = $e->getMessage();
    }
}

$activePage = 'open_account';
include 'cashier/views/layouts/header.php';
include 'cashier/views/layouts/sidebar.php';
?>

<div class="main-content">
    <div class="header-actions">
        <h1>New Account Opening</h1>
    </div>

    <div class="content-card" style="max-width: 600px;">
        <?php if ($message): ?>
            <div style="background: #e3fdf1; color: #10ac84; padding: 15px; border-radius: 12px; margin-bottom: 25px;">
                <i class="fa-solid fa-circle-check"></i> <?php echo $message; ?>
            </div>
        <?php endif; ?>
        <?php if ($error): ?>
            <div style="background: #ffe5e5; color: #ee5253; padding: 15px; border-radius: 12px; margin-bottom: 25px;">
                <i class="fa-solid fa-circle-xmark"></i> <?php echo $error; ?>
            </div>
        <?php endif; ?>

        <form method="POST">
            <div class="form-group">
                <label>Customer Full Name</label>
                <input type="text" name="name" class="form-control" required>
            </div>
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                <div class="form-group">
                    <label>Email Address</label>
                    <input type="email" name="email" class="form-control" required>
                </div>
                <div class="form-group">
                    <label>Phone Number</label>
                    <input type="text" name="phone" class="form-control" required>
                </div>
            </div>
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                <div class="form-group">
                    <label>Account Type</label>
                    <select name="type" class="form-control">
                        <option value="Savings">Savings Account</option>
                        <option value="Current">Current Account</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Initial Deposit (₹)</label>
                    <input type="number" name="initial_deposit" class="form-control" value="500" min="500">
                </div>
            </div>
            <div style="margin-top: 15px; padding: 12px; background: #e3f2fd; border-radius: 8px; font-size: 0.8rem; color: #1976d2;">
                <i class="fa-solid fa-info-circle"></i> Default login password will be <b>1234</b>.
            </div>
            <button type="submit" name="open_account" class="btn btn-primary btn-block" style="margin-top: 25px;">Create Account (Maker)</button>
        </form>
    </div>
</div>

<?php include 'cashier/views/layouts/footer.php'; ?>
