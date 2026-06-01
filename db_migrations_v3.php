<?php
require_once 'includes/db_conn.php';

try {
    // 1. Update users table
    $conn->exec("ALTER TABLE users MODIFY COLUMN role ENUM('User', 'Manager', 'Admin') DEFAULT 'User'");

    // 2. Create approvals table
    $conn->exec("CREATE TABLE IF NOT EXISTS approvals (
        id INT AUTO_INCREMENT PRIMARY KEY,
        type ENUM('Account', 'Beneficiary', 'Transaction', 'Request') NOT NULL,
        reference_id VARCHAR(50) NOT NULL,
        status ENUM('Pending', 'Approved', 'Rejected') DEFAULT 'Pending',
        approved_by INT,
        remarks TEXT,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    ) ENGINE=InnoDB");

    // 3. Create system_settings table
    $conn->exec("CREATE TABLE IF NOT EXISTS system_settings_new (
        setting_key VARCHAR(50) PRIMARY KEY,
        setting_value VARCHAR(255) NOT NULL,
        description VARCHAR(255)
    ) ENGINE=InnoDB");

    // Copy from old if exists
    $conn->exec("INSERT IGNORE INTO system_settings_new (setting_key, setting_value) SELECT setting_key, setting_value FROM system_settings");
    $conn->exec("DROP TABLE IF EXISTS system_settings");
    $conn->exec("RENAME TABLE system_settings_new TO system_settings");

    // Initialize default settings
    $settings = [
        ['daily_transfer_limit', '50000', 'Maximum transfer allowed per day per user'],
        ['approval_threshold', '10000', 'Transactions above this require manager approval'],
        ['min_balance', '500', 'Minimum balance required to keep account active']
    ];

    $stmt = $conn->prepare("INSERT IGNORE INTO system_settings (setting_key, setting_value, description) VALUES (?, ?, ?)");
    foreach ($settings as $s) {
        $stmt->execute($s);
    }

    // 4. Migrate Manager to Users table
    $stmt = $conn->query("SELECT * FROM manager");
    $managers = $stmt->fetchAll(PDO::FETCH_ASSOC);

    foreach ($managers as $m) {
        $check = $conn->prepare("SELECT id FROM users WHERE email = ?");
        $check->execute([$m['email']]);
        if (!$check->fetch()) {
            $hashed = password_hash($m['password'], PASSWORD_DEFAULT);
            $insert = $conn->prepare("INSERT INTO users (name, email, password, role, status) VALUES (?, ?, ?, 'Manager', 'Active')");
            $insert->execute(['Manager', $m['email'], $hashed]);
            echo "Migrated manager: " . $m['email'] . "\n";
        }
    }

    echo "Database Migration v3 successful.\n";

} catch (PDOException $e) {
    die("Migration Error: " . $e->getMessage());
}
