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

if (isset($_GET['action']) && isset($_GET['id'])) {
    $id = $_GET['id'];
    $action = $_GET['action'];
    
    if ($action == 'freeze') {
        $db->prepare("UPDATE accounts SET status = 'Blocked' WHERE user_id = ?")->execute([$id]);
        $message = "Account frozen successfully.";
    } elseif ($action == 'activate') {
        $db->prepare("UPDATE accounts SET status = 'Active' WHERE user_id = ?")->execute([$id]);
        $message = "Account activated successfully.";
    }
}

// Fetch customers
$customers = $db->query("SELECT u.*, a.account_no, a.balance, a.status as account_status FROM users u JOIN accounts a ON u.id = a.user_id WHERE u.role = 'User'")->fetchAll();

$activePage = 'customers';
include 'manager/views/layouts/header.php';
include 'manager/views/layouts/sidebar.php';
?>

<div class="main-content">
    <div class="header-actions">
        <h1>Customer Management</h1>
        <div class="search-bar">
            <i class="fa-solid fa-search"></i>
            <input type="text" placeholder="Search customers...">
        </div>
    </div>

    <?php if ($message): ?>
        <div style="background: #e3fdf1; color: #10ac84; padding: 15px; border-radius: 12px; margin-bottom: 25px;">
            <i class="fa-solid fa-circle-check"></i> <?php echo $message; ?>
        </div>
    <?php endif; ?>

    <div class="table-card">
        <table>
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Account No</th>
                    <th>Email</th>
                    <th>Balance</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($customers as $c): ?>
                <tr>
                    <td style="font-weight: 600;"><?php echo htmlspecialchars($c['name']); ?></td>
                    <td style="font-family: monospace;"><?php echo htmlspecialchars($c['account_no']); ?></td>
                    <td><?php echo htmlspecialchars($c['email']); ?></td>
                    <td style="font-weight: 600;">₹ <?php echo number_format($c['balance'], 2); ?></td>
                    <td>
                        <span class="status-badge <?php echo $c['account_status'] == 'Active' ? 'status-approved' : 'status-rejected'; ?>">
                            <?php echo $c['account_status']; ?>
                        </span>
                    </td>
                    <td>
                        <div style="display: flex; gap: 10px;">
                            <?php if ($c['account_status'] == 'Active'): ?>
                                <a href="?action=freeze&id=<?php echo $c['id']; ?>" class="btn btn-danger btn-sm" title="Freeze Account"><i class="fa-solid fa-snowflake"></i> Freeze</a>
                            <?php else: ?>
                                <a href="?action=activate&id=<?php echo $c['id']; ?>" class="btn btn-primary btn-sm" title="Activate Account"><i class="fa-solid fa-check"></i> Activate</a>
                            <?php endif; ?>
                            <a href="view.php?id=<?php echo $c['id']; ?>" class="btn btn-primary btn-sm" style="background: #0984e3;"><i class="fa-solid fa-eye"></i></a>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include 'manager/views/layouts/footer.php'; ?>
