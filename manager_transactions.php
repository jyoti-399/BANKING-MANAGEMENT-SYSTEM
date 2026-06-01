<?php
require_once 'user/controllers/AuthController.php';
require_once 'user/models/UserModel.php';

$auth = new AuthController();
if (!$auth->checkSession() || $_SESSION['user_role'] !== 'Manager') {
    header('Location: manager_login.php');
    exit;
}

$db = Database::getInstance();

// Filters
$acc = isset($_GET['acc']) ? trim($_GET['acc']) : '';
$type = isset($_GET['type']) ? $_GET['type'] : '';

$query = "SELECT * FROM transactions WHERE 1=1";
$params = [];

if ($acc) {
    $query .= " AND (from_account = ? OR to_account = ?)";
    $params[] = $acc;
    $params[] = $acc;
}
if ($type) {
    $query .= " AND type = ?";
    $params[] = $type;
}

$query .= " ORDER BY created_at DESC LIMIT 100";
$stmt = $db->prepare($query);
$stmt->execute($params);
$txns = $stmt->fetchAll();

$activePage = 'transactions';
include 'manager/views/layouts/header.php';
include 'manager/views/layouts/sidebar.php';
?>

<div class="main-content">
    <div class="header-actions">
        <h1>Transaction Monitoring</h1>
        <div style="display: flex; gap: 15px;">
            <form method="GET" style="display: flex; gap: 10px;">
                <input type="text" name="acc" class="form-control" placeholder="Account No" value="<?php echo htmlspecialchars($acc); ?>" style="width: 150px;">
                <select name="type" class="form-control" style="width: 150px;">
                    <option value="">All Types</option>
                    <option value="Debit" <?php echo $type == 'Debit' ? 'selected' : ''; ?>>Debit</option>
                    <option value="Credit" <?php echo $type == 'Credit' ? 'selected' : ''; ?>>Credit</option>
                    <option value="Transfer" <?php echo $type == 'Transfer' ? 'selected' : ''; ?>>Transfer</option>
                </select>
                <button type="submit" class="btn btn-primary btn-sm">Filter</button>
            </form>
        </div>
    </div>

    <div class="table-card">
        <table>
            <thead>
                <tr>
                    <th>Date</th>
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
                    <td><?php echo date('M d, H:i', strtotime($t['created_at'])); ?></td>
                    <td><?php echo $t['type']; ?></td>
                    <td><?php echo $t['from_account']; ?></td>
                    <td><?php echo $t['to_account']; ?></td>
                    <td style="font-weight: 600;">₹ <?php echo number_format($t['amount'], 2); ?></td>
                    <td>
                        <span class="status-badge <?php echo $t['status'] == 'Completed' ? 'status-approved' : ($t['status'] == 'Pending' ? 'status-pending' : 'status-rejected'); ?>">
                            <?php echo $t['status']; ?>
                        </span>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include 'manager/views/layouts/footer.php'; ?>
