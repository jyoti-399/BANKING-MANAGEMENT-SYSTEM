<?php
require_once 'includes/db_conn.php';

try {
    // 1. Add handled_by to transactions
    $conn->exec("ALTER TABLE transactions ADD COLUMN handled_by INT AFTER description");

    // 2. Create cash_drawer table
    $conn->exec("CREATE TABLE IF NOT EXISTS cash_drawer (
        id INT AUTO_INCREMENT PRIMARY KEY,
        user_id INT NOT NULL,
        opening_balance DECIMAL(15, 2) NOT NULL,
        closing_balance DECIMAL(15, 2) DEFAULT NULL,
        date DATE NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (user_id) REFERENCES users(id),
        UNIQUE KEY user_date (user_id, date)
    ) ENGINE=InnoDB");

    // 3. Migrate Cashier from login table
    $stmt = $conn->query("SELECT * FROM login WHERE type = 'cashier'");
    $cashiers = $stmt->fetchAll(PDO::FETCH_ASSOC);

    foreach ($cashiers as $c) {
        $check = $conn->prepare("SELECT id FROM users WHERE email = ?");
        $check->execute([$c['email']]);
        if (!$check->fetch()) {
            $hashed = password_hash($c['password'], PASSWORD_DEFAULT);
            $insert = $conn->prepare("INSERT INTO users (name, email, password, role, status) VALUES (?, ?, ?, 'Cashier', 'Active')");
            $insert->execute(['Cashier', $c['email'], $hashed]);
            echo "Migrated cashier: " . $c['email'] . "\n";
        }
    }

    echo "Database Migration v4 successful.\n";

} catch (PDOException $e) {
    die("Migration Error: " . $e->getMessage());
}
