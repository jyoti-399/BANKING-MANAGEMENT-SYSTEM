<div class="sidebar">
    <div class="logo">
        <img src="images/charusat_symbol.jpg" alt="Logo">
        <span>CHARUSAT MGR</span>
    </div>
    <ul class="nav-links">
        <li><a href="manager_dashboard.php" class="<?php echo $activePage == 'dashboard' ? 'active' : ''; ?>">
            <i class="fa-solid fa-gauge-high"></i> Dashboard
        </a></li>
        <li><a href="manager_approvals.php" class="<?php echo $activePage == 'approvals' ? 'active' : ''; ?>">
            <i class="fa-solid fa-clipboard-check"></i> Approvals
        </a></li>
        <li><a href="manager_customers.php" class="<?php echo $activePage == 'customers' ? 'active' : ''; ?>">
            <i class="fa-solid fa-users"></i> Customers
        </a></li>
        <li><a href="manager_transactions.php" class="<?php echo $activePage == 'transactions' ? 'active' : ''; ?>">
            <i class="fa-solid fa-money-bill-transfer"></i> Transactions
        </a></li>
        <li><a href="manager_reports.php" class="<?php echo $activePage == 'reports' ? 'active' : ''; ?>">
            <i class="fa-solid fa-chart-line"></i> Reports
        </a></li>
        <li><a href="manager_settings.php" class="<?php echo $activePage == 'settings' ? 'active' : ''; ?>">
            <i class="fa-solid fa-sliders"></i> Settings
        </a></li>
        <li><a href="manager_audit.php" class="<?php echo $activePage == 'audit' ? 'active' : ''; ?>">
            <i class="fa-solid fa-list-check"></i> Audit Logs
        </a></li>
        <li style="margin-top: 50px;"><a href="user_logout.php" style="color: var(--danger);">
            <i class="fa-solid fa-right-from-bracket"></i> Logout
        </a></li>
    </ul>
</div>
