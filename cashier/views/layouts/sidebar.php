<div class="sidebar">
    <div class="logo">
        <img src="images/charusat_symbol.jpg" alt="Logo">
        <span>CHARUSAT Teller</span>
    </div>
    <ul class="nav-links">
        <li><a href="cashier_dashboard.php" class="<?php echo $activePage == 'dashboard' ? 'active' : ''; ?>">
            <i class="fa-solid fa-desktop"></i> Dashboard
        </a></li>
        <li><a href="cashier_deposit.php" class="<?php echo $activePage == 'deposit' ? 'active' : ''; ?>">
            <i class="fa-solid fa-plus-circle"></i> Cash Deposit
        </a></li>
        <li><a href="cashier_withdraw.php" class="<?php echo $activePage == 'withdraw' ? 'active' : ''; ?>">
            <i class="fa-solid fa-minus-circle"></i> Cash Withdrawal
        </a></li>
        <li><a href="cashier_open_account.php" class="<?php echo $activePage == 'open_account' ? 'active' : ''; ?>">
            <i class="fa-solid fa-user-plus"></i> Open Account
        </a></li>
        <li><a href="cashier_drawer.php" class="<?php echo $activePage == 'drawer' ? 'active' : ''; ?>">
            <i class="fa-solid fa-vault"></i> Cash Drawer
        </a></li>
        <li><a href="cashier_transactions.php" class="<?php echo $activePage == 'transactions' ? 'active' : ''; ?>">
            <i class="fa-solid fa-history"></i> My Transactions
        </a></li>
        <li style="margin-top: 40px;"><a href="user_logout.php" style="color: #e74c3c;">
            <i class="fa-solid fa-power-off"></i> Logout
        </a></li>
    </ul>
</div>
