<?php
require_once 'includes/db_conn.php';

try {
    // 1. Create users table
    $conn->exec("CREATE TABLE IF NOT EXISTS users (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(100) NOT NULL,
        email VARCHAR(100) UNIQUE NOT NULL,
        password VARCHAR(255) NOT NULL,
        role ENUM('User', 'Manager', 'Admin') DEFAULT 'User',
        status ENUM('Active', 'Locked', 'Suspended') DEFAULT 'Active',
        failed_attempts INT DEFAULT 0,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB");

    // 2. Create accounts table
    $conn->exec("CREATE TABLE IF NOT EXISTS accounts (
        account_no VARCHAR(20) PRIMARY KEY,
        user_id INT NOT NULL,
        balance DECIMAL(15, 2) DEFAULT 0.00,
        type ENUM('Savings', 'Current') DEFAULT 'Savings',
        status ENUM('Active', 'Blocked', 'Closed') DEFAULT 'Active',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
    ) ENGINE=InnoDB");

    // 3. Create transactions table
    $conn->exec("CREATE TABLE IF NOT EXISTS transactions (
        id INT AUTO_INCREMENT PRIMARY KEY,
        from_account VARCHAR(20),
        to_account VARCHAR(20),
        amount DECIMAL(15, 2) NOT NULL,
        type ENUM('Debit', 'Credit', 'Transfer') NOT NULL,
        status ENUM('Pending', 'Completed', 'Failed') DEFAULT 'Completed',
        description VARCHAR(255),
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB");

    // 4. Create beneficiaries table
    $conn->exec("CREATE TABLE IF NOT EXISTS beneficiaries (
        id INT AUTO_INCREMENT PRIMARY KEY,
        user_id INT NOT NULL,
        account_no VARCHAR(20) NOT NULL,
        bank_name VARCHAR(100) DEFAULT 'Charusat Bank',
        name VARCHAR(100) NOT NULL,
        status ENUM('Pending', 'Approved', 'Rejected') DEFAULT 'Pending',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
    ) ENGINE=InnoDB");

    // 5. Create requests table
    $conn->exec("CREATE TABLE IF NOT EXISTS requests (
        id INT AUTO_INCREMENT PRIMARY KEY,
        user_id INT NOT NULL,
        type ENUM('Cheque Book', 'ATM Card') NOT NULL,
        status ENUM('Pending', 'In Progress', 'Dispatched', 'Completed') DEFAULT 'Pending',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
    ) ENGINE=InnoDB");

    // 6. Create audit_logs table (if not exists)
    $conn->exec("CREATE TABLE IF NOT EXISTS audit_logs (
        id INT AUTO_INCREMENT PRIMARY KEY,
        user_id INT,
        action VARCHAR(255) NOT NULL,
        ip_address VARCHAR(45),
        timestamp TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB");

    echo "Tables created successfully.\n";

    // 7. Data Migration
    // Get existing useraccounts
    $stmt = $conn->query("SELECT * FROM useraccounts");
    $existingUsers = $stmt->fetchAll(PDO::FETCH_ASSOC);

    foreach ($existingUsers as $row) {
        // Check if user already exists in new table
        $checkStmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
        $checkStmt->execute([$row['email']]);
        if (!$checkStmt->fetch()) {
            // Insert into users
            // Note: We'll keep the password as is for now, but in login we'll rehash it
            $insertUser = $conn->prepare("INSERT INTO users (name, email, password, role, status) VALUES (?, ?, ?, 'User', 'Active')");
            $insertUser->execute([$row['name'], $row['email'], $row['password']]);
            $newUserId = $conn->lastInsertId();

            // Insert into accounts
            $insertAccount = $conn->prepare("INSERT INTO accounts (account_no, user_id, balance, type, status) VALUES (?, ?, ?, ?, 'Active')");
            $type = ($row['accounttype'] == 'Saving') ? 'Savings' : 'Current';
            $insertAccount->execute([$row['accountno'], $newUserId, $row['deposit'], $type]);
            
            echo "Migrated user: " . $row['email'] . "\n";
        }
    }

    echo "Migration completed.\n";

} catch (PDOException $e) {
    die("Database Error: " . $e->getMessage());
}
