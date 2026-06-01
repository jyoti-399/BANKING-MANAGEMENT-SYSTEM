<?php
require_once 'user/controllers/AuthController.php';
require_once 'user/models/UserModel.php';

$auth = new AuthController();
if (!$auth->checkSession() || $_SESSION['user_role'] !== 'Manager') {
    header('Location: manager_login.php');
    exit;
}

$db = Database::getInstance();

// Reports logic
$date = isset($_GET['date']) ? $_GET['date'] : date('Y-m-d');

// Summary for the selected date
$summary = $db->prepare("
    SELECT 
        COUNT(*) as total_tx,
        SUM(CASE WHEN type = 'Debit' THEN amount ELSE 0 END) as total_debit,
        SUM(CASE WHEN type = 'Credit' THEN amount ELSE 0 END) as total_credit,
        SUM(CASE WHEN type = 'Transfer' THEN amount ELSE 0 END) as total_transfer
    FROM transactions 
    WHERE DATE(created_at) = ? AND status = 'Completed'
");
$summary->execute([$date]);
$stats = $summary->fetch();

// Transactions for the date
$stmt = $db->prepare("SELECT * FROM transactions WHERE DATE(created_at) = ? ORDER BY created_at DESC");
$stmt->execute([$date]);
$txns = $stmt->fetchAll();

$activePage = 'reports';
include 'manager/views/layouts/header.php';
include 'manager/views/layouts/sidebar.php';
?>

<div class="main-content">
    <div class="header-actions">
        <div>
            <h1>Operational Reports</h1>
            <p style="color: var(--text-light);">Daily cash flow and transaction summary.</p>
        </div>
        <div style="display: flex; gap: 15px;">
            <input type="date" value="<?php echo $date; ?>" class="form-control" onchange="location.href='?date='+this.value">
            <button class="btn btn-primary" onclick="window.print()"><i class="fa-solid fa-print"></i> Export</button>
        </div>
    </div>

    <div class="stats-grid">
        <div class="stat-card">
            <h3>Total Credits</h3>
            <div class="value" style="color: var(--success);">₹ <?php echo number_format($stats['total_credit'] ?: 0, 2); ?></div>
        </div>
        <div class="stat-card">
            <h3>Total Debits</h3>
            <div class="value" style="color: var(--danger);">₹ <?php echo number_format($stats['total_debit'] ?: 0, 2); ?></div>
        </div>
        <div class="stat-card">
            <h3>Total Transfers</h3>
            <div class="value">₹ <?php echo number_format($stats['total_transfer'] ?: 0, 2); ?></div>
        </div>
        <div class="stat-card">
            <h3>Txn Count</h3>
            <div class="value"><?php echo $stats['total_tx']; ?></div>
        </div>
    </div>

    <div class="table-card">
        <h2>Transactions on <?php echo date('M d, Y', strtotime($date)); ?></h2>
        <table>
            <thead>
                <tr>
                    <th>Time</th>
                    <th>Type</th>
                    <th>From</th>
                    <th>To</th>
                    <th>Amount</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($txns as $t): ?>
                <tr>
                    <td><?php echo date('H:i:s', strtotime($t['created_at'])); ?></td>
                    <td><?php echo $t['type']; ?></td>
                    <td><?php echo $t['from_account']; ?></td>
                    <td><?php echo $t['to_account']; ?></td>
                    <td style="font-weight: 600;">₹ <?php echo number_format($t['amount'], 2); ?></td>
                    <td><span class="status-badge status-approved"><?php echo $t['status']; ?></span></td>
                </tr>
                <?php endforeach; ?>
                <?php if (empty($txns)) echo "<tr><td colspan='6' style='text-align:center; padding:40px; color:var(--text-light);'>No transactions found for this date.</td></tr>"; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include 'manager/views/layouts/footer.php'; ?>
