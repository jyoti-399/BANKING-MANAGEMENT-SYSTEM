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

// Filters
$type = isset($_GET['type']) ? $_GET['type'] : '';
$query = "SELECT * FROM transactions WHERE handled_by = ?";
$params = [$cashierId];

if ($type) {
    $query .= " AND type = ?";
    $params[] = $type;
}

$query .= " ORDER BY created_at DESC LIMIT 100";
$stmt = $db->prepare($query);
$stmt->execute($params);
$txns = $stmt->fetchAll();

$activePage = 'transactions';
include 'cashier/views/layouts/header.php';
include 'cashier/views/layouts/sidebar.php';
?>

<div class="main-content">
    <div class="header-actions">
        <h1>My Transactions</h1>
        <form method="GET" style="display: flex; gap: 10px;">
            <select name="type" class="form-control" style="width: 150px;">
                <option value="">All Types</option>
                <option value="Credit" <?php echo $type == 'Credit' ? 'selected' : ''; ?>>Deposits</option>
                <option value="Debit" <?php echo $type == 'Debit' ? 'selected' : ''; ?>>Withdrawals</option>
            </select>
            <button type="submit" class="btn btn-primary btn-sm">Filter</button>
        </form>
    </div>

    <div class="content-card">
        <table>
            <thead>
                <tr>
                    <th>Timestamp</th>
                    <th>Account</th>
                    <th>Type</th>
                    <th>Amount</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($txns as $t): ?>
                <tr>
                    <td style="color: var(--text-light);"><?php echo date('d M, H:i:s', strtotime($t['created_at'])); ?></td>
                    <td><?php echo $t['from_account'] ?: $t['to_account']; ?></td>
                    <td>
                        <span style="color: <?php echo $t['type'] == 'Credit' ? 'var(--success)' : 'var(--danger)'; ?>; font-weight: 600;">
                            <?php echo $t['type'] == 'Credit' ? 'Deposit' : 'Withdrawal'; ?>
                        </span>
                    </td>
                    <td style="font-weight: 700;">₹ <?php echo number_format($t['amount'], 2); ?></td>
                    <td>
                        <span class="status-badge <?php echo $t['status'] == 'Completed' ? 'status-approved' : 'status-pending'; ?>">
                            <?php echo $t['status']; ?>
                        </span>
                    </td>
                    <td>
                        <?php if ($t['status'] == 'Completed'): ?>
                            <button class="btn btn-primary btn-sm" onclick="alert('Printing Receipt #<?php echo $t['id']; ?>...')"><i class="fa-solid fa-print"></i></button>
                        <?php else: ?>
                            <span style="font-size: 0.8rem; color: var(--text-light);">Awaiting Approval</span>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php if (empty($txns)) echo "<tr><td colspan='6' style='text-align:center; padding:40px; color:var(--text-light);'>No transactions found for your session.</td></tr>"; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include 'cashier/views/layouts/footer.php'; ?>
