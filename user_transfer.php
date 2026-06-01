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
$db = Database::getInstance();

$userData = $userModel->findById($_SESSION['user_id']);
$accountData = $userModel->getAccount($_SESSION['user_id']);

// Fetch approved beneficiaries
$stmt = $db->prepare("SELECT * FROM beneficiaries WHERE user_id = ? AND status = 'Approved'");
$stmt->execute([$_SESSION['user_id']]);
$beneficiaries = $stmt->fetchAll();

// Calculate daily limit usage
$stmt = $db->prepare("SELECT SUM(amount) as total FROM transactions WHERE from_account = ? AND DATE(created_at) = CURDATE() AND status != 'Failed'");
$stmt->execute([$accountData['account_no']]);
$dailyUsed = $stmt->fetch()['total'] ?: 0;
$dailyLimit = 50000;
$usagePercent = ($dailyUsed / $dailyLimit) * 100;

$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['transfer'])) {
    $toAcc = trim($_POST['to_account']);
    $amount = (float)$_POST['amount'];
    $desc = trim($_POST['description']);

    if ($toAcc == $accountData['account_no']) {
        $error = "You cannot transfer to your own account.";
    } elseif ($amount <= 0) {
        $error = "Invalid amount.";
    } else {
        $result = $accountModel->transfer($accountData['account_no'], $toAcc, $amount, $desc);
        if ($result['success']) {
            if ($result['status'] == 'Pending') {
                $message = "Transfer of ₹ " . number_format($amount, 2) . " is Pending Manager Approval.";
            } else {
                $message = "Transfer of ₹ " . number_format($amount, 2) . " completed successfully!";
            }
            // Update data
            $accountData = $userModel->getAccount($_SESSION['user_id']);
            $stmt = $db->prepare("SELECT SUM(amount) as total FROM transactions WHERE from_account = ? AND DATE(created_at) = CURDATE() AND status != 'Failed'");
            $stmt->execute([$accountData['account_no']]);
            $dailyUsed = $stmt->fetch()['total'] ?: 0;
            $usagePercent = ($dailyUsed / $dailyLimit) * 100;

            $userModel->logAudit($_SESSION['user_id'], "Funds Transfer: ₹$amount to $toAcc (" . $result['status'] . ")", $_SERVER['REMOTE_ADDR']);
        } else {
            $error = $result['error'];
        }
    }
}

$activePage = 'transfer';
include 'user/views/layouts/header.php';
include 'user/views/layouts/sidebar.php';
?>

<div class="main-content">
    <div class="header-actions">
        <div>
            <h1>Transfer Money</h1>
            <p style="color: var(--text-light);">Securely send money within Charusat Bank.</p>
        </div>
    </div>

    <div style="display: grid; grid-template-columns: 1fr 350px; gap: 30px;">
        <div class="stat-card">
            <h2>Send Funds</h2>
            <p style="margin-bottom: 25px; color: var(--text-light);">Fill in the recipient's details below.</p>

            <?php if ($message): ?>
                <div style="background: #e3fdf1; color: #00b894; padding: 15px; border-radius: 10px; margin-bottom: 20px;">
                    <i class="fa-solid fa-circle-check"></i> <?php echo $message; ?>
                </div>
            <?php endif; ?>

            <?php if ($error): ?>
                <div style="background: #ffe5e5; color: #d63031; padding: 15px; border-radius: 10px; margin-bottom: 20px;">
                    <i class="fa-solid fa-circle-xmark"></i> <?php echo $error; ?>
                </div>
            <?php endif; ?>

            <form method="POST">
                <div class="form-group">
                    <label>From Account</label>
                    <input type="text" class="form-control" value="<?php echo $accountData['account_no']; ?> (Balance: ₹ <?php echo number_format($accountData['balance'], 2); ?>)" disabled>
                </div>
                <div class="form-group">
                    <label>To Account (Beneficiary)</label>
                    <?php if (empty($beneficiaries)): ?>
                        <div style="padding: 10px; background: #fff4e5; color: #ff9f43; border-radius: 10px; font-size: 0.9rem;">
                            No approved beneficiaries found. <a href="user_beneficiaries.php">Add one here.</a>
                        </div>
                    <?php else: ?>
                        <select name="to_account" class="form-control" required>
                            <option value="">Select Beneficiary</option>
                            <?php foreach ($beneficiaries as $b): ?>
                                <option value="<?php echo htmlspecialchars($b['account_no']); ?>">
                                    <?php echo htmlspecialchars($b['name']); ?> (<?php echo htmlspecialchars($b['account_no']); ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>
                    <?php endif; ?>
                </div>
                <div class="form-group">
                    <label>Amount (₹)</label>
                    <input type="number" name="amount" class="form-control" placeholder="0.00" min="1" step="0.01" required>
                </div>
                <div class="form-group">
                    <label>Description / Note</label>
                    <input type="text" name="description" class="form-control" placeholder="e.g. Rent, Grocery, Friend">
                </div>
                <div style="margin-top: 30px;">
                    <button type="submit" name="transfer" class="btn btn-primary" style="width: 100%;">Initiate Transfer</button>
                </div>
            </form>
        </div>

        <div>
            <div class="stat-card" style="margin-bottom: 30px;">
                <h2>Security Tip</h2>
                <p style="margin-top: 15px; color: var(--text-light); font-size: 0.9rem; line-height: 1.5;">
                    Always double-check the recipient's account number. Transactions within Charusat Bank are instantaneous and irreversible.
                </p>
                <div style="margin-top: 20px; color: var(--accent-color); font-weight: 600; font-size: 0.8rem;">
                    <i class="fa-solid fa-shield-halved"></i> 256-bit Encrypted
                </div>
            </div>

            <div class="stat-card">
                <h2>Limits</h2>
                <div style="margin-top: 20px;">
                    <div style="display: flex; justify-content: space-between; font-size: 0.8rem; margin-bottom: 8px;">
                        <span>Daily Limit Used</span>
                        <span><?php echo round($usagePercent, 1); ?>%</span>
                    </div>
                    <div style="height: 8px; background: #eee; border-radius: 4px; overflow: hidden;">
                        <div style="width: <?php echo $usagePercent; ?>%; height: 100%; background: var(--accent-color);"></div>
                    </div>
                    <p style="font-size: 0.7rem; color: var(--text-light); margin-top: 8px;">Max daily transfer: ₹ <?php echo number_format($dailyLimit, 2); ?></p>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'user/views/layouts/footer.php'; ?>
