<?php
require_once 'user/controllers/AuthController.php';
require_once 'user/models/UserModel.php';
require_once 'user/models/AccountModel.php';

$auth = new AuthController();
if (!$auth->checkSession() || $_SESSION['user_role'] !== 'Cashier') {
    header('Location: cashier_login.php');
    exit;
}

$db = Database::getInstance();
$message = '';
$error = '';
$receipt = null;

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['withdraw'])) {
    $accNo = trim($_POST['account_no']);
    $amount = (float)$_POST['amount'];
    
    try {
        $db->beginTransaction();
        
        // 1. Check if account exists
        $stmt = $db->prepare("SELECT * FROM accounts WHERE account_no = ? FOR UPDATE");
        $stmt->execute([$accNo]);
        $acc = $stmt->fetch();
        
        if (!$acc) throw new Exception("Account not found.");
        if ($acc['status'] !== 'Active') throw new Exception("Account is " . $acc['status'] . ".");
        if ($acc['balance'] < $amount) throw new Exception("Insufficient balance.");
        
        // 2. Check Manager Approval Threshold
        $stmt = $db->prepare("SELECT setting_value FROM system_settings WHERE setting_key = 'approval_threshold'");
        $stmt->execute();
        $threshold = (float)$stmt->fetchColumn() ?: 10000;
        
        $status = ($amount > $threshold) ? 'Pending' : 'Completed';
        
        if ($status == 'Completed') {
            $db->prepare("UPDATE accounts SET balance = balance - ? WHERE account_no = ?")->execute([$amount, $accNo]);
        }
        
        // 3. Log Transaction
        $stmt = $db->prepare("INSERT INTO transactions (from_account, to_account, amount, type, description, status, handled_by) VALUES (?, ?, ?, 'Debit', ?, ?, ?)");
        $desc = "Cash Withdrawal at Branch";
        $stmt->execute([$accNo, null, $amount, $desc, $status, $_SESSION['user_id']]);
        $txnId = $db->lastInsertId();
        
        // 4. Audit Log
        $db->prepare("INSERT INTO audit_logs (user_id, action, ip_address) VALUES (?, ?, ?)")
           ->execute([$_SESSION['user_id'], "Processed Withdrawal: ₹$amount from $accNo ($status)", $_SERVER['REMOTE_ADDR']]);
        
        $db->commit();
        
        if ($status == 'Pending') {
            $message = "Withdrawal request sent for Manager Approval.";
        } else {
            $message = "Withdrawal successful!";
            $receipt = [
                'id' => $txnId,
                'acc' => $accNo,
                'amount' => $amount,
                'date' => date('Y-m-d H:i:s')
            ];
        }
    } catch (Exception $e) {
        $db->rollBack();
        $error = $e->getMessage();
    }
}

$activePage = 'withdraw';
include 'cashier/views/layouts/header.php';
include 'cashier/views/layouts/sidebar.php';
?>

<div class="main-content">
    <div class="header-actions">
        <h1>Cash Withdrawal</h1>
    </div>

    <div style="display: grid; grid-template-columns: 1fr 400px; gap: 30px;">
        <div class="content-card">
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
                    <label>Source Account Number</label>
                    <input type="text" name="account_no" class="form-control" placeholder="Enter Account Number" required autofocus>
                </div>
                <div class="form-group">
                    <label>Amount (₹)</label>
                    <input type="number" name="amount" class="form-control" placeholder="0.00" min="1" step="0.01" required>
                </div>
                <div style="margin-top: 15px; padding: 12px; background: #f8f9fa; border-radius: 8px; font-size: 0.8rem; color: var(--text-light);">
                    <i class="fa-solid fa-info-circle"></i> Withdrawals above ₹ <?php 
                        $t = $db->query("SELECT setting_value FROM system_settings WHERE setting_key = 'approval_threshold'")->fetchColumn(); 
                        echo number_format($t ?: 10000); 
                    ?> require Manager Approval.
                </div>
                <button type="submit" name="withdraw" class="btn btn-danger btn-block" style="margin-top: 20px;">Process Withdrawal</button>
            </form>
        </div>

        <?php if ($receipt): ?>
        <div class="receipt-card">
            <div style="text-align: center; margin-bottom: 20px;">
                <h2 style="font-size: 1.2rem;">Transaction Receipt</h2>
                <p style="font-size: 0.8rem; color: var(--text-light);">CHARUSAT BANK</p>
            </div>
            <div style="font-family: monospace; font-size: 0.9rem;">
                <p>TXN ID: #<?php echo $receipt['id']; ?></p>
                <p>DATE: <?php echo $receipt['date']; ?></p>
                <hr style="border: 0; border-top: 1px dashed #ddd; margin: 10px 0;">
                <p>ACC NO: <?php echo $receipt['acc']; ?></p>
                <p>TYPE: CASH WITHDRAWAL</p>
                <p style="font-size: 1.1rem; font-weight: 700; margin-top: 10px;">AMOUNT: ₹ <?php echo number_format($receipt['amount'], 2); ?></p>
                <hr style="border: 0; border-top: 1px dashed #ddd; margin: 10px 0;">
                <p style="text-align: center; margin-top: 20px;">Authorized Signature</p>
            </div>
            <button class="btn btn-block" style="background: #eee; margin-top: 20px;" onclick="window.print()">Print Receipt</button>
        </div>
        <?php endif; ?>
    </div>
</div>

<?php include 'cashier/views/layouts/footer.php'; ?>
