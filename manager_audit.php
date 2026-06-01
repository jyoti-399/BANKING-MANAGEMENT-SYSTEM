<?php
require_once 'user/controllers/AuthController.php';
require_once 'user/models/UserModel.php';

$auth = new AuthController();
if (!$auth->checkSession() || $_SESSION['user_role'] !== 'Manager') {
    header('Location: manager_login.php');
    exit;
}

$db = Database::getInstance();

// Fetch audit logs with user info
$logs = $db->query("
    SELECT l.*, u.name as user_name, u.role 
    FROM audit_logs l 
    LEFT JOIN users u ON l.user_id = u.id 
    ORDER BY l.created_at DESC 
    LIMIT 100
")->fetchAll();

$activePage = 'audit';
include 'manager/views/layouts/header.php';
include 'manager/views/layouts/sidebar.php';
?>

<div class="main-content">
    <div class="header-actions">
        <h1>Audit Logs</h1>
        <p style="color: var(--text-light);">Complete trail of system and user activities.</p>
    </div>

    <div class="table-card">
        <table>
            <thead>
                <tr>
                    <th>Timestamp</th>
                    <th>User</th>
                    <th>Role</th>
                    <th>Action</th>
                    <th>IP Address</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($logs as $l): ?>
                <tr>
                    <td style="color: var(--text-light);"><?php echo date('M d, Y H:i:s', strtotime($l['created_at'])); ?></td>
                    <td style="font-weight: 600;"><?php echo $l['user_name'] ? htmlspecialchars($l['user_name']) : 'System/Guest'; ?></td>
                    <td>
                        <?php if ($l['role']): ?>
                            <span class="status-badge <?php echo $l['role'] == 'Manager' ? 'status-pending' : 'status-approved'; ?>">
                                <?php echo $l['role']; ?>
                            </span>
                        <?php else: ?>
                            -
                        <?php endif; ?>
                    </td>
                    <td><?php echo htmlspecialchars($l['action']); ?></td>
                    <td style="font-family: monospace; font-size: 0.85rem;"><?php echo $l['ip_address']; ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include 'manager/views/layouts/footer.php'; ?>
