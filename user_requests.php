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

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['request_service'])) {
    $type = $_POST['service_type'];
    $stmt = $db->prepare("INSERT INTO requests (user_id, type, status) VALUES (?, ?, 'Pending')");
    if ($stmt->execute([$_SESSION['user_id'], $type])) {
        $message = "Your request for $type has been submitted successfully.";
        $userModel->logAudit($_SESSION['user_id'], "Requested Service: $type", $_SERVER['REMOTE_ADDR']);
    }
}

// Fetch requests
$stmt = $db->prepare("SELECT * FROM requests WHERE user_id = ? ORDER BY created_at DESC");
$stmt->execute([$_SESSION['user_id']]);
$requests = $stmt->fetchAll();

$activePage = 'requests';
include 'user/views/layouts/header.php';
include 'user/views/layouts/sidebar.php';
?>

<div class="main-content">
    <div class="header-actions">
        <div>
            <h1>Service Requests</h1>
            <p style="color: var(--text-light);">Request new banking services and track their status.</p>
        </div>
    </div>

    <div style="display: grid; grid-template-columns: 350px 1fr; gap: 30px;">
        <div class="stat-card">
            <h2>New Request</h2>
            <p style="margin-bottom: 20px; color: var(--text-light);">Select a service to request.</p>

            <?php if ($message): ?>
                <div style="background: #e3fdf1; color: #00b894; padding: 15px; border-radius: 10px; margin-bottom: 20px;">
                    <i class="fa-solid fa-circle-check"></i> <?php echo $message; ?>
                </div>
            <?php endif; ?>

            <form method="POST">
                <div class="form-group">
                    <label>Select Service</label>
                    <select name="service_type" class="form-control" required>
                        <option value="Cheque Book">Cheque Book (25 Leaves)</option>
                        <option value="ATM Card">New Debit/ATM Card</option>
                    </select>
                </div>
                <div style="margin-top: 20px; padding: 15px; background: #f8f9fa; border-radius: 10px; font-size: 0.8rem; color: var(--text-light);">
                    <i class="fa-solid fa-info-circle"></i> Requests are usually processed within 2-3 business days.
                </div>
                <button type="submit" name="request_service" class="btn btn-primary" style="width: 100%; margin-top: 20px;">Submit Request</button>
            </form>
        </div>

        <div class="recent-transactions">
            <h2>Request Status</h2>
            <table style="margin-top: 20px;">
                <thead>
                    <tr>
                        <th>Date Requested</th>
                        <th>Service Type</th>
                        <th>Status</th>
                        <th>Reference</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($requests)): ?>
                    <tr>
                        <td colspan="4" style="text-align: center; padding: 40px; color: var(--text-light);">No active requests found.</td>
                    </tr>
                    <?php else: ?>
                        <?php foreach ($requests as $r): ?>
                        <tr>
                            <td><?php echo date('M d, Y', strtotime($r['created_at'])); ?></td>
                            <td style="font-weight: 600;"><?php echo $r['type']; ?></td>
                            <td>
                                <span class="status-badge <?php echo ($r['status'] == 'Completed') ? 'status-completed' : 'status-pending'; ?>">
                                    <?php echo $r['status']; ?>
                                </span>
                            </td>
                            <td style="font-family: monospace;">#REQ-<?php echo $r['id']; ?></td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include 'user/views/layouts/footer.php'; ?>
