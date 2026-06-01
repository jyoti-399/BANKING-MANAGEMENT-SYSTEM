<?php
require_once 'user/controllers/AuthController.php';
require_once 'user/models/UserModel.php';

$auth = new AuthController();
if (!$auth->checkSession() || $_SESSION['user_role'] !== 'Cashier') {
    $redirect = (!isset($_SESSION['user_role'])) ? 'cashier_login.php' : (($_SESSION['user_role'] === 'User') ? 'user_dashboard.php' : 'manager_dashboard.php');
    header("Location: $redirect");
    exit;
}

$db = Database::getInstance();
$cashierId = $_SESSION['user_id'];

// Stats for today
$stmt = $db->prepare("SELECT SUM(amount) FROM transactions WHERE handled_by = ? AND type = 'Credit' AND DATE(created_at) = CURDATE()");
$stmt->execute([$cashierId]);
$totalDeposits = $stmt->fetchColumn() ?: 0;

$stmt = $db->prepare("SELECT SUM(amount) FROM transactions WHERE handled_by = ? AND type = 'Debit' AND DATE(created_at) = CURDATE()");
$stmt->execute([$cashierId]);
$totalWithdrawals = $stmt->fetchColumn() ?: 0;

$stmt = $db->prepare("SELECT COUNT(*) FROM transactions WHERE handled_by = ? AND DATE(created_at) = CURDATE()");
$stmt->execute([$cashierId]);
$totalTxns = $stmt->fetchColumn() ?: 0;

// Cash Drawer status
$stmt = $db->prepare("SELECT * FROM cash_drawer WHERE user_id = ? AND date = CURDATE()");
$stmt->execute([$cashierId]);
$drawer = $stmt->fetch();

$activePage = 'dashboard';
include 'cashier/views/layouts/header.php';
include 'cashier/views/layouts/sidebar.php';
?>

<div class="main-content">
    <div class="header-actions">
        <div>
            <h1>Cashier Dashboard</h1>
            <p style="color: var(--text-light);">Session: <?php echo date('d M Y'); ?> | Active Teller: <?php echo $_SESSION['user_name']; ?></p>
        </div>
        <div style="background: white; padding: 10px 20px; border-radius: 12px; box-shadow: var(--card-shadow); display: flex; align-items: center; gap: 15px;">
            <div style="background: #e1f5fe; padding: 10px; border-radius: 50%; color: #03a9f4;"><i class="fa-solid fa-clock"></i></div>
            <div>
                <p style="font-size: 0.7rem; color: var(--text-light);">System Time</p>
                <p style="font-weight: 600;" id="clock"><?php echo date('H:i:s'); ?></p>
            </div>
        </div>
    </div>

    <div class="stats-grid">
        <div class="stat-card">
            <h3>Today's Deposits</h3>
            <div class="value" style="color: var(--success);">₹ <?php echo number_format($totalDeposits, 2); ?></div>
        </div>
        <div class="stat-card">
            <h3>Today's Withdrawals</h3>
            <div class="value" style="color: var(--danger);">₹ <?php echo number_format($totalWithdrawals, 2); ?></div>
        </div>
        <div class="stat-card">
            <h3>Transactions Handled</h3>
            <div class="value"><?php echo $totalTxns; ?></div>
        </div>
        <div class="stat-card">
            <h3>Net Cash Flow</h3>
            <div class="value">₹ <?php echo number_format($totalDeposits - $totalWithdrawals, 2); ?></div>
        </div>
    </div>

    <div style="display: grid; grid-template-columns: 1.5fr 1fr; gap: 30px;">
        <div class="content-card">
            <h2>Quick Actions</h2>
            <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px; margin-top: 25px;">
                <a href="cashier_deposit.php" style="text-decoration: none; text-align: center;">
                    <div style="background: #e8f5e9; padding: 25px; border-radius: 20px; margin-bottom: 10px;">
                        <i class="fa-solid fa-money-bill-transfer" style="font-size: 2rem; color: #2ecc71;"></i>
                    </div>
                    <p style="font-weight: 600; color: #2d3436;">Cash Deposit</p>
                </a>
                <a href="cashier_withdraw.php" style="text-decoration: none; text-align: center;">
                    <div style="background: #ffebee; padding: 25px; border-radius: 20px; margin-bottom: 10px;">
                        <i class="fa-solid fa-money-bill-trend-up" style="font-size: 2rem; color: #e74c3c;"></i>
                    </div>
                    <p style="font-weight: 600; color: #2d3436;">Withdrawal</p>
                </a>
                <a href="cashier_open_account.php" style="text-decoration: none; text-align: center;">
                    <div style="background: #e3f2fd; padding: 25px; border-radius: 20px; margin-bottom: 10px;">
                        <i class="fa-solid fa-id-card" style="font-size: 2rem; color: #3498db;"></i>
                    </div>
                    <p style="font-weight: 600; color: #2d3436;">Open Account</p>
                </a>
            </div>
        </div>

        <div class="content-card">
            <h2>Cash Drawer</h2>
            <div style="margin-top: 20px;">
                <?php if (!$drawer): ?>
                    <div style="background: #fff4e5; padding: 20px; border-radius: 12px; text-align: center;">
                        <p style="color: #ff9f43; font-weight: 600; margin-bottom: 15px;">Drawer is CLOSED</p>
                        <a href="cashier_drawer.php" class="btn btn-primary btn-block">Set Opening Balance</a>
                    </div>
                <?php else: ?>
                    <div style="background: #e3fdf1; padding: 20px; border-radius: 12px;">
                        <div style="display: flex; justify-content: space-between; margin-bottom: 10px;">
                            <span style="color: var(--text-light);">Opening Balance:</span>
                            <span style="font-weight: 600;">₹ <?php echo number_format($drawer['opening_balance'], 2); ?></span>
                        </div>
                        <div style="display: flex; justify-content: space-between; margin-bottom: 15px;">
                            <span style="color: var(--text-light);">Current Cash:</span>
                            <span style="font-weight: 600; color: var(--success);">₹ <?php echo number_format($drawer['opening_balance'] + $totalDeposits - $totalWithdrawals, 2); ?></span>
                        </div>
                        <a href="cashier_drawer.php" class="btn btn-success btn-block">Manage Drawer</a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<script>
    setInterval(() => {
        document.getElementById('clock').innerText = new Date().toLocaleTimeString();
    }, 1000);
</script>

<?php include 'cashier/views/layouts/footer.php'; ?>
