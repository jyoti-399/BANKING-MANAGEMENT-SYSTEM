<?php
require_once 'user/controllers/AuthController.php';
require_once 'user/models/UserModel.php';

$auth = new AuthController();
if (!$auth->checkSession() || $_SESSION['user_role'] !== 'Cashier') {
    header('Location: cashier_login.php');
    exit;
}

$db = Database::getInstance();
$cashierId = $_SESSION['user_id'];
$message = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['open_drawer'])) {
        $amount = (float)$_POST['opening_balance'];
        $stmt = $db->prepare("INSERT IGNORE INTO cash_drawer (user_id, opening_balance, date) VALUES (?, ?, CURDATE())");
        if ($stmt->execute([$cashierId, $amount])) {
            $message = "Drawer opened successfully.";
        }
    } elseif (isset($_POST['close_drawer'])) {
        $amount = (float)$_POST['closing_balance'];
        $stmt = $db->prepare("UPDATE cash_drawer SET closing_balance = ? WHERE user_id = ? AND date = CURDATE()");
        if ($stmt->execute([$amount, $cashierId])) {
            $message = "Drawer closed successfully.";
        }
    }
}

// Fetch current drawer
$stmt = $db->prepare("SELECT * FROM cash_drawer WHERE user_id = ? AND date = CURDATE()");
$stmt->execute([$cashierId]);
$drawer = $stmt->fetch();

// Calculate expected closing balance
$stmt = $db->prepare("SELECT SUM(amount) FROM transactions WHERE handled_by = ? AND type = 'Credit' AND DATE(created_at) = CURDATE()");
$stmt->execute([$cashierId]);
$deposits = $stmt->fetchColumn() ?: 0;

$stmt = $db->prepare("SELECT SUM(amount) FROM transactions WHERE handled_by = ? AND type = 'Debit' AND DATE(created_at) = CURDATE()");
$stmt->execute([$cashierId]);
$withdrawals = $stmt->fetchColumn() ?: 0;

$expected = ($drawer ? $drawer['opening_balance'] : 0) + $deposits - $withdrawals;

$activePage = 'drawer';
include 'cashier/views/layouts/header.php';
include 'cashier/views/layouts/sidebar.php';
?>

<div class="main-content">
    <div class="header-actions">
        <h1>Cash Drawer Management</h1>
    </div>

    <?php if ($message): ?>
        <div style="background: #e3fdf1; color: #10ac84; padding: 15px; border-radius: 12px; margin-bottom: 25px;">
            <i class="fa-solid fa-circle-check"></i> <?php echo $message; ?>
        </div>
    <?php endif; ?>

    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 30px;">
        <div class="content-card">
            <?php if (!$drawer): ?>
                <h2>Open Drawer for Today</h2>
                <p style="color: var(--text-light); margin-bottom: 20px;">Enter the starting cash amount in your teller drawer.</p>
                <form method="POST">
                    <div class="form-group">
                        <label>Opening Cash Balance (₹)</label>
                        <input type="number" name="opening_balance" class="form-control" value="0.00" step="0.01" required>
                    </div>
                    <button type="submit" name="open_drawer" class="btn btn-primary">Start Teller Session</button>
                </form>
            <?php else: ?>
                <h2>Day End Settlement</h2>
                <p style="color: var(--text-light); margin-bottom: 20px;">Calculate and close your drawer session.</p>
                
                <div style="background: #f8f9fa; padding: 20px; border-radius: 12px; margin-bottom: 20px;">
                    <div style="display: flex; justify-content: space-between; margin-bottom: 10px;">
                        <span>Opening Balance:</span>
                        <span>₹ <?php echo number_format($drawer['opening_balance'], 2); ?></span>
                    </div>
                    <div style="display: flex; justify-content: space-between; margin-bottom: 10px; color: var(--success);">
                        <span>Total Deposits (+):</span>
                        <span>₹ <?php echo number_format($deposits, 2); ?></span>
                    </div>
                    <div style="display: flex; justify-content: space-between; margin-bottom: 10px; color: var(--danger);">
                        <span>Total Withdrawals (-):</span>
                        <span>₹ <?php echo number_format($withdrawals, 2); ?></span>
                    </div>
                    <hr style="margin: 10px 0; border: 0; border-top: 1px solid #ddd;">
                    <div style="display: flex; justify-content: space-between; font-weight: 700; font-size: 1.1rem;">
                        <span>Expected Closing:</span>
                        <span>₹ <?php echo number_format($expected, 2); ?></span>
                    </div>
                </div>

                <?php if ($drawer['closing_balance'] === null): ?>
                <form method="POST">
                    <div class="form-group">
                        <label>Actual Cash in Hand (₹)</label>
                        <input type="number" name="closing_balance" class="form-control" value="<?php echo $expected; ?>" step="0.01" required>
                    </div>
                    <button type="submit" name="close_drawer" class="btn btn-danger btn-block">Close Drawer & Logout</button>
                </form>
                <?php else: ?>
                    <div style="background: #e3fdf1; padding: 20px; border-radius: 12px; text-align: center;">
                        <p style="font-weight: 600; color: #10ac84;">DRAWER CLOSED</p>
                        <p style="font-size: 0.9rem;">Closed with ₹ <?php echo number_format($drawer['closing_balance'], 2); ?></p>
                    </div>
                <?php endif; ?>
            <?php endif; ?>
        </div>

        <div class="content-card">
            <h2>Recent Settlements</h2>
            <table style="margin-top: 20px;">
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Opening</th>
                        <th>Closing</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $stmt = $db->prepare("SELECT * FROM cash_drawer WHERE user_id = ? ORDER BY date DESC LIMIT 5");
                    $stmt->execute([$cashierId]);
                    $history = $stmt->fetchAll();
                    foreach ($history as $h): ?>
                    <tr>
                        <td><?php echo $h['date']; ?></td>
                        <td>₹ <?php echo number_format($h['opening_balance'], 2); ?></td>
                        <td><?php echo $h['closing_balance'] ? '₹ '.number_format($h['closing_balance'], 2) : '-'; ?></td>
                        <td>
                            <span class="status-badge <?php echo $h['closing_balance'] ? 'status-approved' : 'status-pending'; ?>">
                                <?php echo $h['closing_balance'] ? 'Closed' : 'Open'; ?>
                            </span>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include 'cashier/views/layouts/footer.php'; ?>
