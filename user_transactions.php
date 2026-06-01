<?php
require_once 'user/controllers/AuthController.php';
require_once 'user/models/UserModel.php';
require_once 'user/models/AccountModel.php';

$auth = new AuthController();
if (!$auth->checkSession()) {
    header('Location: login.php');
    exit;
}

$userModel = new UserModel();
$accountModel = new AccountModel();

$userData = $userModel->findById($_SESSION['user_id']);
$accountData = $userModel->getAccount($_SESSION['user_id']);

// Fetch all transactions for this account
$stmt = Database::getInstance()->prepare("SELECT * FROM transactions WHERE from_account = ? OR to_account = ? ORDER BY created_at DESC");
$stmt->execute([$accountData['account_no'], $accountData['account_no']]);
$transactions = $stmt->fetchAll();

$activePage = 'transactions';
include 'user/views/layouts/header.php';
include 'user/views/layouts/sidebar.php';
?>

<div class="main-content">
    <div class="header-actions">
        <div>
            <h1>Transaction History</h1>
            <p style="color: var(--text-light);">View and filter your account activities.</p>
        </div>
        <button class="btn btn-primary" onclick="window.print()"><i class="fa-solid fa-download"></i> Download Statement</button>
    </div>

    <div class="stat-card" style="margin-bottom: 30px; padding: 20px;">
        <div style="display: flex; gap: 20px; align-items: flex-end;">
            <div class="form-group" style="margin-bottom: 0;">
                <label>Date Range</label>
                <select class="form-control" style="width: 200px;">
                    <option>Last 30 Days</option>
                    <option>Last 3 Months</option>
                    <option>Custom Range</option>
                </select>
            </div>
            <div class="form-group" style="margin-bottom: 0;">
                <label>Type</label>
                <select class="form-control" style="width: 150px;">
                    <option>All Types</option>
                    <option>Credit</option>
                    <option>Debit</option>
                </select>
            </div>
            <button class="btn btn-primary">Apply Filters</button>
        </div>
    </div>

    <div class="recent-transactions">
        <table>
            <thead>
                <tr>
                    <th>Date & Time</th>
                    <th>Reference ID</th>
                    <th>Description</th>
                    <th>Type</th>
                    <th>Amount</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($transactions)): ?>
                <tr>
                    <td colspan="6" style="text-align: center; padding: 40px; color: var(--text-light);">No transaction records found.</td>
                </tr>
                <?php else: ?>
                    <?php foreach ($transactions as $tx): ?>
                    <tr>
                        <td>
                            <div style="font-weight: 500;"><?php echo date('d M, Y', strtotime($tx['created_at'])); ?></div>
                            <div style="font-size: 0.7rem; color: var(--text-light);"><?php echo date('H:i A', strtotime($tx['created_at'])); ?></div>
                        </td>
                        <td style="font-family: monospace; font-size: 0.85rem;">#TXN<?php echo str_pad($tx['id'], 6, '0', STR_PAD_LEFT); ?></td>
                        <td><?php echo htmlspecialchars($tx['description']); ?></td>
                        <td>
                            <?php if ($tx['to_account'] == $accountData['account_no']): ?>
                                <span style="color: var(--success); font-weight: 600;">Credit</span>
                            <?php else: ?>
                                <span style="color: var(--danger); font-weight: 600;">Debit</span>
                            <?php endif; ?>
                        </td>
                        <td style="font-weight: 700;">₹ <?php echo number_format($tx['amount'], 2); ?></td>
                        <td><span class="status-badge status-completed"><?php echo $tx['status']; ?></span></td>
                    </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include 'user/views/layouts/footer.php'; ?>
