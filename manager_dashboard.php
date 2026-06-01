<?php
require_once 'user/controllers/AuthController.php';
require_once 'user/models/UserModel.php';
require_once 'user/models/AccountModel.php';

$auth = new AuthController();
if (!$auth->checkSession() || $_SESSION['user_role'] !== 'Manager') {
    $redirect = (!isset($_SESSION['user_role'])) ? 'manager_login.php' : (($_SESSION['user_role'] === 'User') ? 'user_dashboard.php' : 'cashier_dashboard.php');
    header("Location: $redirect");
    exit;
}

$db = Database::getInstance();

// Stats
$totalCustomers = $db->query("SELECT COUNT(*) FROM users WHERE role = 'User'")->fetchColumn();
$totalAccounts = $db->query("SELECT COUNT(*) FROM accounts")->fetchColumn();
$totalBalance = $db->query("SELECT SUM(balance) FROM accounts")->fetchColumn();
$todayTxns = $db->query("SELECT COUNT(*) FROM transactions WHERE DATE(created_at) = CURDATE()")->fetchColumn();

// Pending counts
$pendingApprovals = $db->query("SELECT COUNT(*) FROM approvals WHERE status = 'Pending'")->fetchColumn();
$pendingRequests = $db->query("SELECT COUNT(*) FROM requests WHERE status = 'Pending'")->fetchColumn();

$activePage = 'dashboard';
include 'manager/views/layouts/header.php';
include 'manager/views/layouts/sidebar.php';
?>

<div class="main-content">
    <div class="header-actions">
        <div>
            <h1>Manager Dashboard</h1>
            <p style="color: var(--text-light);">Welcome back, Overview of bank operations today.</p>
        </div>
        <div class="search-bar">
            <i class="fa-solid fa-search"></i>
            <input type="text" placeholder="Search account or txn...">
        </div>
    </div>

    <div class="stats-grid">
        <div class="stat-card">
            <h3>Total Customers</h3>
            <div class="value"><?php echo $totalCustomers; ?></div>
        </div>
        <div class="stat-card">
            <h3>Total Deposits</h3>
            <div class="value">₹ <?php echo number_format($totalBalance, 2); ?></div>
        </div>
        <div class="stat-card">
            <h3>Daily Transactions</h3>
            <div class="value"><?php echo $todayTxns; ?></div>
        </div>
        <div class="stat-card">
            <h3>Pending Tasks</h3>
            <div class="value"><?php echo $pendingApprovals + $pendingRequests; ?></div>
        </div>
    </div>

    <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 30px;">
        <div class="table-card" style="margin-top: 0;">
            <div style="display: flex; justify-content: space-between; align-items: center;">
                <h2>Recent Transactions</h2>
                <a href="manager_transactions.php" class="btn btn-primary btn-sm">View All</a>
            </div>
            <table>
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>From</th>
                        <th>To</th>
                        <th>Amount</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $recentTx = $db->query("SELECT * FROM transactions ORDER BY created_at DESC LIMIT 5")->fetchAll();
                    foreach ($recentTx as $tx): ?>
                    <tr>
                        <td><?php echo date('M d, H:i', strtotime($tx['created_at'])); ?></td>
                        <td><?php echo $tx['from_account']; ?></td>
                        <td><?php echo $tx['to_account']; ?></td>
                        <td style="font-weight: 600;">₹ <?php echo number_format($tx['amount'], 2); ?></td>
                        <td><span class="status-badge status-approved"><?php echo $tx['status']; ?></span></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <div class="table-card" style="margin-top: 0;">
            <h2>Action Alerts</h2>
            <div style="margin-top: 20px;">
                <?php if ($pendingApprovals > 0): ?>
                    <div style="padding: 15px; background: #fff4e5; border-radius: 12px; margin-bottom: 15px; display: flex; align-items: center; gap: 15px;">
                        <i class="fa-solid fa-circle-exclamation" style="color: #ff9f43; font-size: 1.5rem;"></i>
                        <div>
                            <p style="font-weight: 600;"><?php echo $pendingApprovals; ?> Pending Approvals</p>
                            <a href="manager_approvals.php" style="font-size: 0.8rem; color: #ff9f43;">Review Now →</a>
                        </div>
                    </div>
                <?php endif; ?>

                <?php if ($pendingRequests > 0): ?>
                    <div style="padding: 15px; background: #e3fdf1; border-radius: 12px; margin-bottom: 15px; display: flex; align-items: center; gap: 15px;">
                        <i class="fa-solid fa-envelope-open-text" style="color: #10ac84; font-size: 1.5rem;"></i>
                        <div>
                            <p style="font-weight: 600;"><?php echo $pendingRequests; ?> Service Requests</p>
                            <a href="manager_approvals.php" style="font-size: 0.8rem; color: #10ac84;">Process Now →</a>
                        </div>
                    </div>
                <?php endif; ?>

                <?php if ($pendingApprovals == 0 && $pendingRequests == 0): ?>
                    <p style="text-align: center; color: var(--text-light); padding: 40px;">No pending alerts.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php include 'manager/views/layouts/footer.php'; ?>
