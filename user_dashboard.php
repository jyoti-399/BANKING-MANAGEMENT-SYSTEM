<?php
require_once 'user/controllers/AuthController.php';
require_once 'user/models/UserModel.php';
require_once 'user/models/AccountModel.php';

$auth = new AuthController();
if (!$auth->checkSession()) {
    header('Location: login.php');
    exit;
}

// Role-Based Access Control
if ($_SESSION['user_role'] !== 'User') {
    $redirect = ($_SESSION['user_role'] === 'Manager') ? 'manager_dashboard.php' : 'cashier_dashboard.php';
    header("Location: $redirect");
    exit;
}

$userModel = new UserModel();
$accountModel = new AccountModel();

$userData = $userModel->findById($_SESSION['user_id']);
$accountData = $userModel->getAccount($_SESSION['user_id']);
$recentTransactions = $accountModel->getTransactions($accountData['account_no'], 5);

$activePage = 'dashboard';
include 'user/views/layouts/header.php';
include 'user/views/layouts/sidebar.php';
?>

<div class="main-content">
    <div class="header-actions">
        <div>
            <h1>Welcome back, <?php echo htmlspecialchars(explode(' ', $userData['name'])[0]); ?>!</h1>
            <p style="color: var(--text-light);">Here's what's happening with your account today.</p>
        </div>
        <div class="user-profile">
            <div style="text-align: right; margin-right: 15px;">
                <p style="font-weight: 600;"><?php echo htmlspecialchars($userData['name']); ?></p>
                <p style="font-size: 0.8rem; color: var(--text-light);">Acc: <?php echo htmlspecialchars($accountData['account_no']); ?></p>
            </div>
            <img src="https://ui-avatars.com/api/?name=<?php echo urlencode($userData['name']); ?>&background=0984e3&color=fff" alt="User">
        </div>
    </div>

    <div class="stats-grid">
        <div class="stat-card">
            <h3>Available Balance</h3>
            <div class="value">₹ <?php echo number_format($accountData['balance'], 2); ?></div>
            <p style="font-size: 0.8rem; color: var(--success); margin-top: 10px;">
                <i class="fa-solid fa-circle-check"></i> Account <?php echo $accountData['status']; ?>
            </p>
        </div>
        <div class="stat-card">
            <h3>Account Type</h3>
            <div class="value"><?php echo $accountData['type']; ?></div>
            <p style="font-size: 0.8rem; color: var(--text-light); margin-top: 10px;">Standard Banking</p>
        </div>
        <div class="stat-card">
            <h3>Daily Limit</h3>
            <div class="value">₹ 50,000.00</div>
            <p style="font-size: 0.8rem; color: var(--text-light); margin-top: 10px;">Remaining: ₹ 50,000.00</p>
        </div>
    </div>

    <div class="recent-transactions">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
            <h2>Recent Transactions</h2>
            <a href="user_transactions.php" class="btn btn-primary" style="font-size: 0.8rem; padding: 8px 15px;">View All</a>
        </div>
        <table>
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Description</th>
                    <th>Type</th>
                    <th>Amount</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($recentTransactions)): ?>
                <tr>
                    <td colspan="5" style="text-align: center; padding: 30px; color: var(--text-light);">No transactions found.</td>
                </tr>
                <?php else: ?>
                    <?php foreach ($recentTransactions as $tx): ?>
                    <tr>
                        <td><?php echo date('M d, Y', strtotime($tx['created_at'])); ?></td>
                        <td><?php echo htmlspecialchars($tx['description']); ?></td>
                        <td>
                            <?php if ($tx['to_account'] == $accountData['account_no']): ?>
                                <span style="color: var(--success);"><i class="fa-solid fa-arrow-down"></i> Credit</span>
                            <?php else: ?>
                                <span style="color: var(--danger);"><i class="fa-solid fa-arrow-up"></i> Debit</span>
                            <?php endif; ?>
                        </td>
                        <td style="font-weight: 600;">₹ <?php echo number_format($tx['amount'], 2); ?></td>
                        <td><span class="status-badge status-completed">Completed</span></td>
                    </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <div style="margin-top: 40px; display: grid; grid-template-columns: 1fr 1fr; gap: 30px;">
        <div class="stat-card">
            <h2>Quick Actions</h2>
            <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 15px; margin-top: 20px;">
                <a href="user_transfer.php" style="text-align: center; text-decoration: none; color: inherit;">
                    <div style="background: #e1f5fe; padding: 15px; border-radius: 15px; margin-bottom: 10px;">
                        <i class="fa-solid fa-paper-plane" style="color: #03a9f4;"></i>
                    </div>
                    <span style="font-size: 0.8rem;">Transfer</span>
                </a>
                <a href="user_requests.php" style="text-align: center; text-decoration: none; color: inherit;">
                    <div style="background: #e8f5e9; padding: 15px; border-radius: 15px; margin-bottom: 10px;">
                        <i class="fa-solid fa-money-check" style="color: #4caf50;"></i>
                    </div>
                    <span style="font-size: 0.8rem;">Cheque</span>
                </a>
                <a href="user_settings.php" style="text-align: center; text-decoration: none; color: inherit;">
                    <div style="background: #fff3e0; padding: 15px; border-radius: 15px; margin-bottom: 10px;">
                        <i class="fa-solid fa-key" style="color: #ff9800;"></i>
                    </div>
                    <span style="font-size: 0.8rem;">Security</span>
                </a>
            </div>
        </div>
        <div class="stat-card">
            <h2>Support</h2>
            <p style="margin-top: 20px; color: var(--text-light);">Need help with your account? Our team is available 24/7.</p>
            <div style="margin-top: 20px; display: flex; align-items: center;">
                <div style="background: var(--primary-color); color: white; width: 40px; height: 40px; border-radius: 50%; display: flex; justify-content: center; align-items: center; margin-right: 15px;">
                    <i class="fa-solid fa-phone"></i>
                </div>
                <div>
                    <p style="font-weight: 600;">1800-123-4567</p>
                    <p style="font-size: 0.8rem; color: var(--text-light);">Toll Free Number</p>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'user/views/layouts/footer.php'; ?>
