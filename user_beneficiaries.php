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
$db = Database::getInstance();

$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_beneficiary'])) {
    $name = trim($_POST['name']);
    $accNo = trim($_POST['account_no']);
    $bank = trim($_POST['bank_name']);

    $stmt = $db->prepare("INSERT INTO beneficiaries (user_id, name, account_no, bank_name, status) VALUES (?, ?, ?, ?, 'Pending')");
    if ($stmt->execute([$_SESSION['user_id'], $name, $accNo, $bank])) {
        $message = "Beneficiary added successfully! It will be available for transfer once approved by the manager.";
        $userModel->logAudit($_SESSION['user_id'], "Added Beneficiary: $name ($accNo)", $_SERVER['REMOTE_ADDR']);
    } else {
        $error = "Error adding beneficiary.";
    }
}

// Fetch beneficiaries
$stmt = $db->prepare("SELECT * FROM beneficiaries WHERE user_id = ? ORDER BY created_at DESC");
$stmt->execute([$_SESSION['user_id']]);
$beneficiaries = $stmt->fetchAll();

$activePage = 'beneficiaries';
include 'user/views/layouts/header.php';
include 'user/views/layouts/sidebar.php';
?>

<div class="main-content">
    <div class="header-actions">
        <div>
            <h1>Beneficiary Management</h1>
            <p style="color: var(--text-light);">Manage your frequent transfer recipients.</p>
        </div>
        <button class="btn btn-primary" onclick="document.getElementById('addForm').style.display='block'"><i class="fa-solid fa-plus"></i> Add New Beneficiary</button>
    </div>

    <div id="addForm" class="stat-card" style="display: none; margin-bottom: 30px;">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
            <h2>Add Beneficiary</h2>
            <button onclick="document.getElementById('addForm').style.display='none'" style="background: none; border: none; cursor: pointer;"><i class="fa-solid fa-xmark"></i></button>
        </div>
        <form method="POST">
            <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 20px;">
                <div class="form-group">
                    <label>Full Name</label>
                    <input type="text" name="name" class="form-control" required>
                </div>
                <div class="form-group">
                    <label>Account Number</label>
                    <input type="text" name="account_no" class="form-control" required>
                </div>
                <div class="form-group">
                    <label>Bank Name</label>
                    <input type="text" name="bank_name" class="form-control" value="Charusat Bank" required>
                </div>
            </div>
            <button type="submit" name="add_beneficiary" class="btn btn-primary">Save Beneficiary</button>
        </form>
    </div>

    <?php if ($message): ?>
        <div style="background: #e3fdf1; color: #00b894; padding: 15px; border-radius: 10px; margin-bottom: 20px;">
            <i class="fa-solid fa-circle-check"></i> <?php echo $message; ?>
        </div>
    <?php endif; ?>

    <div class="recent-transactions">
        <table>
            <thead>
                <tr>
                    <th>Recipient Name</th>
                    <th>Account Number</th>
                    <th>Bank Name</th>
                    <th>Date Added</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($beneficiaries)): ?>
                <tr>
                    <td colspan="6" style="text-align: center; padding: 40px; color: var(--text-light);">No beneficiaries saved yet.</td>
                </tr>
                <?php else: ?>
                    <?php foreach ($beneficiaries as $b): ?>
                    <tr>
                        <td style="font-weight: 600;"><?php echo $b['name']; ?></td>
                        <td><?php echo $b['account_no']; ?></td>
                        <td><?php echo $b['bank_name']; ?></td>
                        <td><?php echo date('M d, Y', strtotime($b['created_at'])); ?></td>
                        <td>
                            <span class="status-badge <?php echo ($b['status'] == 'Approved') ? 'status-completed' : 'status-pending'; ?>">
                                <?php echo $b['status']; ?>
                            </span>
                        </td>
                        <td>
                            <button class="btn" style="padding: 5px 10px; color: var(--danger);"><i class="fa-solid fa-trash"></i></button>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include 'user/views/layouts/footer.php'; ?>
