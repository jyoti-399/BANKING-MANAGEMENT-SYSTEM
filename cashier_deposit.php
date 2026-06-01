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

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['deposit'])) {
    $accNo = trim($_POST['account_no']);
    $amount = (float)$_POST['amount'];
    
    try {
        $db->beginTransaction();
        
        // 1. Check if account exists and is Active
        $stmt = $db->prepare("SELECT * FROM accounts WHERE account_no = ? FOR UPDATE");
        $stmt->execute([$accNo]);
        $acc = $stmt->fetch();
        
        if (!$acc) {
            throw new Exception("Account not found.");
        }
        if ($acc['status'] !== 'Active') {
            throw new Exception("Account is " . $acc['status'] . ".");
        }
        
        // 2. Update Balance
        $db->prepare("UPDATE accounts SET balance = balance + ? WHERE account_no = ?")->execute([$amount, $accNo]);
        
        // 3. Log Transaction
        $stmt = $db->prepare("INSERT INTO transactions (from_account, to_account, amount, type, description, status, handled_by) VALUES (?, ?, ?, 'Credit', ?, 'Completed', ?)");
        $desc = "Cash Deposit at Branch";
        $stmt->execute([null, $accNo, $amount, $desc, $_SESSION['user_id']]);
        $txnId = $db->lastInsertId();
        
        // 4. Audit Log
        $db->prepare("INSERT INTO audit_logs (user_id, action, ip_address) VALUES (?, ?, ?)")
           ->execute([$_SESSION['user_id'], "Processed Cash Deposit: ₹$amount for $accNo", $_SERVER['REMOTE_ADDR']]);
        
        $db->commit();
        $message = "Deposit successful!";
        $receipt = [
            'id' => $txnId,
            'acc' => $accNo,
            'amount' => $amount,
            'date' => date('Y-m-d H:i:s')
        ];
    } catch (Exception $e) {
        $db->rollBack();
        $error = $e->getMessage();
    }
}

$activePage = 'deposit';
include 'cashier/views/layouts/header.php';
include 'cashier/views/layouts/sidebar.php';
?>

<div class="main-content">
    <div class="header-actions">
        <h1>Cash Deposit</h1>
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
                    <label>Recipient Account Number</label>
                    <input type="text" name="account_no" class="form-control" placeholder="Enter Account Number" required autofocus>
                </div>
                <div class="form-group">
                    <label>Amount (₹)</label>
                    <input type="number" name="amount" class="form-control" placeholder="0.00" min="1" step="0.01" required>
                </div>
                <button type="submit" name="deposit" class="btn btn-primary btn-block">Process Deposit</button>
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
                <p>TYPE: CASH DEPOSIT</p>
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
