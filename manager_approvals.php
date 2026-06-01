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

// Handle approvals
if (isset($_GET['approve_txn'])) {
    $id = $_GET['approve_txn'];
    $db->beginTransaction();
    try {
        $stmt = $db->prepare("SELECT * FROM transactions WHERE id = ? AND status = 'Pending' FOR UPDATE");
        $stmt->execute([$id]);
        $tx = $stmt->fetch();
        if ($tx) {
            // Deduct and add balance
            $db->prepare("UPDATE accounts SET balance = balance - ? WHERE account_no = ?")->execute([$tx['amount'], $tx['from_account']]);
            $db->prepare("UPDATE accounts SET balance = balance + ? WHERE account_no = ?")->execute([$tx['amount'], $tx['to_account']]);
            $db->prepare("UPDATE transactions SET status = 'Completed' WHERE id = ?")->execute([$id]);
            
            // Record in approvals table
            $db->prepare("INSERT INTO approvals (type, reference_id, status, approved_by) VALUES ('Transaction', ?, 'Approved', ?)")
               ->execute([$id, $_SESSION['user_id']]);
            
            $db->commit();
            $message = "Transaction approved!";
        }
    } catch (Exception $e) {
        $db->rollBack();
        $message = "Error: " . $e->getMessage();
    }
}

if (isset($_GET['approve_ben'])) {
    $id = $_GET['approve_ben'];
    $db->prepare("UPDATE beneficiaries SET status = 'Approved' WHERE id = ?")->execute([$id]);
    $db->prepare("INSERT INTO approvals (type, reference_id, status, approved_by) VALUES ('Beneficiary', ?, 'Approved', ?)")
               ->execute([$id, $_SESSION['user_id']]);
    $message = "Beneficiary approved!";
}

if (isset($_GET['approve_acc'])) {
    $accNo = $_GET['approve_acc'];
    $db->prepare("UPDATE accounts SET status = 'Active' WHERE account_no = ?")->execute([$accNo]);
    $db->prepare("INSERT INTO approvals (type, reference_id, status, approved_by) VALUES ('Account', ?, 'Approved', ?)")
               ->execute([$accNo, $_SESSION['user_id']]);
    $message = "Account $accNo activated successfully!";
}

if (isset($_GET['approve_req'])) {
    $id = $_GET['approve_req'];
    $db->prepare("UPDATE requests SET status = 'Completed' WHERE id = ?")->execute([$id]);
    $db->prepare("INSERT INTO approvals (type, reference_id, status, approved_by) VALUES ('Request', ?, 'Approved', ?)")
               ->execute([$id, $_SESSION['user_id']]);
    $message = "Request marked as Completed!";
}

// Fetch pending items
$pendingTxn = $db->query("SELECT t.*, u.name as sender_name FROM transactions t JOIN accounts a ON t.from_account = a.account_no JOIN users u ON a.user_id = u.id WHERE t.status = 'Pending'")->fetchAll();
$pendingBen = $db->query("SELECT b.*, u.name as user_name FROM beneficiaries b JOIN users u ON b.user_id = u.id WHERE b.status = 'Pending'")->fetchAll();
$pendingReq = $db->query("SELECT r.*, u.name as user_name FROM requests r JOIN users u ON r.user_id = u.id WHERE r.status != 'Completed'")->fetchAll();
$pendingAcc = $db->query("SELECT a.*, u.name as user_name FROM accounts a JOIN users u ON a.user_id = u.id WHERE a.status = 'Blocked'")->fetchAll();

$activePage = 'approvals';
include 'manager/views/layouts/header.php';
include 'manager/views/layouts/sidebar.php';
?>

<div class="main-content">
    <div class="header-actions">
        <h1>Pending Approvals</h1>
        <p style="color: var(--text-light);">Review and authorize pending bank activities.</p>
    </div>

    <?php if ($message): ?>
        <div style="background: #e3fdf1; color: #10ac84; padding: 15px; border-radius: 12px; margin-bottom: 25px;">
            <i class="fa-solid fa-circle-check"></i> <?php echo $message; ?>
        </div>
    <?php endif; ?>

    <!-- Pending Accounts -->
    <div class="table-card" style="margin-top: 30px;">
        <div style="display: flex; align-items: center; gap: 15px; margin-bottom: 20px;">
            <div style="background: #e3f2fd; padding: 10px; border-radius: 10px; color: #1976d2;"><i class="fa-solid fa-user-shield"></i></div>
            <h2>Account Activations (Maker: Cashier)</h2>
        </div>
        <table>
            <thead>
                <tr>
                    <th>Customer Name</th>
                    <th>Account No</th>
                    <th>Type</th>
                    <th>Initial Deposit</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($pendingAcc as $a): ?>
                <tr>
                    <td><?php echo htmlspecialchars($a['user_name']); ?></td>
                    <td style="font-family: monospace;"><?php echo htmlspecialchars($a['account_no']); ?></td>
                    <td><?php echo $a['type']; ?></td>
                    <td style="font-weight: 600;">₹ <?php echo number_format($a['balance'], 2); ?></td>
                    <td><a href="?approve_acc=<?php echo $a['account_no']; ?>" class="btn btn-primary btn-sm">Activate Account</a></td>
                </tr>
                <?php endforeach; ?>
                <?php if (empty($pendingAcc)) echo "<tr><td colspan='5' style='text-align:center; padding:30px; color:var(--text-light);'>No pending account activations.</td></tr>"; ?>
            </tbody>
        </table>
    </div>

    <!-- Large Transactions -->
    <div class="table-card">
        <div style="display: flex; align-items: center; gap: 15px; margin-bottom: 20px;">
            <div style="background: #fff4e5; padding: 10px; border-radius: 10px; color: #ff9f43;"><i class="fa-solid fa-money-bill-transfer"></i></div>
            <h2>Large Transactions (> ₹ 10k)</h2>
        </div>
        <table>
            <thead>
                <tr>
                    <th>Sender</th>
                    <th>From Acc</th>
                    <th>To Acc</th>
                    <th>Amount</th>
                    <th>Date</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($pendingTxn as $tx): ?>
                <tr>
                    <td><?php echo htmlspecialchars($tx['sender_name']); ?></td>
                    <td><?php echo htmlspecialchars($tx['from_account']); ?></td>
                    <td><?php echo htmlspecialchars($tx['to_account']); ?></td>
                    <td style="font-weight: 600;">₹ <?php echo number_format($tx['amount'], 2); ?></td>
                    <td><?php echo date('M d, H:i', strtotime($tx['created_at'])); ?></td>
                    <td><a href="?approve_txn=<?php echo $tx['id']; ?>" class="btn btn-primary btn-sm">Authorize</a></td>
                </tr>
                <?php endforeach; ?>
                <?php if (empty($pendingTxn)) echo "<tr><td colspan='6' style='text-align:center; padding:30px; color:var(--text-light);'>No pending transactions.</td></tr>"; ?>
            </tbody>
        </table>
    </div>

    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 30px; margin-top: 30px;">
        <!-- Beneficiaries -->
        <div class="table-card" style="margin-top: 0;">
            <div style="display: flex; align-items: center; gap: 15px; margin-bottom: 20px;">
                <div style="background: #e1f5fe; padding: 10px; border-radius: 10px; color: #03a9f4;"><i class="fa-solid fa-user-plus"></i></div>
                <h2>Beneficiaries</h2>
            </div>
            <table>
                <thead>
                    <tr>
                        <th>User</th>
                        <th>Beneficiary</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($pendingBen as $b): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($b['user_name']); ?></td>
                        <td><?php echo htmlspecialchars($b['name']); ?></td>
                        <td><a href="?approve_ben=<?php echo $b['id']; ?>" class="btn btn-primary btn-sm">Approve</a></td>
                    </tr>
                    <?php endforeach; ?>
                    <?php if (empty($pendingBen)) echo "<tr><td colspan='3' style='text-align:center; padding:30px; color:var(--text-light);'>No pending beneficiaries.</td></tr>"; ?>
                </tbody>
            </table>
        </div>

        <!-- Service Requests -->
        <div class="table-card" style="margin-top: 0;">
            <div style="display: flex; align-items: center; gap: 15px; margin-bottom: 20px;">
                <div style="background: #e8f5e9; padding: 10px; border-radius: 10px; color: #4caf50;"><i class="fa-solid fa-envelope-open-text"></i></div>
                <h2>Service Requests</h2>
            </div>
            <table>
                <thead>
                    <tr>
                        <th>User</th>
                        <th>Type</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($pendingReq as $r): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($r['user_name']); ?></td>
                        <td><?php echo htmlspecialchars($r['type']); ?></td>
                        <td><a href="?approve_req=<?php echo $r['id']; ?>" class="btn btn-primary btn-sm">Complete</a></td>
                    </tr>
                    <?php endforeach; ?>
                    <?php if (empty($pendingReq)) echo "<tr><td colspan='3' style='text-align:center; padding:30px; color:var(--text-light);'>No pending requests.</td></tr>"; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include 'manager/views/layouts/footer.php'; ?>
