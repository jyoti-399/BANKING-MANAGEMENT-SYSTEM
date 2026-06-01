<div class="sidebar">
    <div class="sidebar-header">
        <h2>CHARUSAT</h2>
        <p style="font-size: 0.8rem; opacity: 0.7;">Online Banking</p>
    </div>
    <ul class="nav-links">
        <li class="<?php echo ($activePage == 'dashboard') ? 'active' : ''; ?>">
            <a href="user_dashboard.php"><i class="fa-solid fa-house"></i> Dashboard</a>
        </li>
        <li class="<?php echo ($activePage == 'transfer') ? 'active' : ''; ?>">
            <a href="user_transfer.php"><i class="fa-solid fa-paper-plane"></i> Transfer Money</a>
        </li>
        <li class="<?php echo ($activePage == 'transactions') ? 'active' : ''; ?>">
            <a href="user_transactions.php"><i class="fa-solid fa-list-ul"></i> Transactions</a>
        </li>
        <li class="<?php echo ($activePage == 'beneficiaries') ? 'active' : ''; ?>">
            <a href="user_beneficiaries.php"><i class="fa-solid fa-users"></i> Beneficiaries</a>
        </li>
        <li class="<?php echo ($activePage == 'requests') ? 'active' : ''; ?>">
            <a href="user_requests.php"><i class="fa-solid fa-gears"></i> Service Requests</a>
        </li>
        <li class="<?php echo ($activePage == 'settings') ? 'active' : ''; ?>">
            <a href="user_settings.php"><i class="fa-solid fa-shield-halved"></i> Security</a>
        </li>
        <li style="margin-top: 50px;">
            <a href="user_logout.php"><i class="fa-solid fa-right-from-bracket"></i> Logout</a>
        </li>
    </ul>
</div>
