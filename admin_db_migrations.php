<?php
require 'admin/core/Database.php';

try {
    $pdo = Database::getInstance();

    // Roles Table
    $pdo->exec("CREATE TABLE IF NOT EXISTS roles (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(50) NOT NULL UNIQUE
    )");
    
    // Insert default roles
    $pdo->exec("INSERT IGNORE INTO roles (name) VALUES ('Super Admin'), ('Branch Manager'), ('Employee'), ('Auditor')");

    // Branches Table
    $pdo->exec("CREATE TABLE IF NOT EXISTS branches (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(100) NOT NULL,
        code VARCHAR(20) NOT NULL UNIQUE
    )");
    
    // Insert default branch
    $pdo->exec("INSERT IGNORE INTO branches (name, code) VALUES ('Main Branch', 'MB001')");

    // Modify Login Table
    // Use try-catch for altering existing table in case columns already exist
    try {
        $pdo->exec("ALTER TABLE login ADD COLUMN role_id INT DEFAULT 3"); // Default to Employee (3)
        $pdo->exec("ALTER TABLE login ADD COLUMN branch_id INT DEFAULT 1");
        $pdo->exec("ALTER TABLE login ADD COLUMN status ENUM('Active', 'Locked') DEFAULT 'Active'");
        // Let's set the first user as Super Admin (1) for testing
        $pdo->exec("UPDATE login SET role_id = 1 WHERE email = 'manager@manager.com'");
    } catch(PDOException $e) {
        // Columns might exist, ignore
    }

    // Loans Table
    $pdo->exec("CREATE TABLE IF NOT EXISTS loans (
        id INT AUTO_INCREMENT PRIMARY KEY,
        userid INT NOT NULL,
        amount DECIMAL(15,2) NOT NULL,
        interest_rate DECIMAL(5,2) NOT NULL,
        duration_months INT NOT NULL,
        emi DECIMAL(15,2) NOT NULL,
        status ENUM('Pending', 'Approved', 'Rejected', 'Active', 'Closed', 'NPA') DEFAULT 'Pending',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )");

    // Audit Logs Table
    $pdo->exec("CREATE TABLE IF NOT EXISTS audit_logs (
        id INT AUTO_INCREMENT PRIMARY KEY,
        user_id INT NOT NULL,
        action VARCHAR(255) NOT NULL,
        ip_address VARCHAR(45),
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )");

    // System Settings Table
    $pdo->exec("CREATE TABLE IF NOT EXISTS system_settings (
        id INT AUTO_INCREMENT PRIMARY KEY,
        setting_key VARCHAR(50) NOT NULL UNIQUE,
        setting_value VARCHAR(255) NOT NULL
    )");
    $pdo->exec("INSERT IGNORE INTO system_settings (setting_key, setting_value) VALUES ('min_balance', '1000'), ('interest_rate', '5.0')");

    echo "Admin MVC Database Migrations executed successfully.\n";

} catch (PDOException $e) {
    echo "Migration failed: " . $e->getMessage() . "\n";
}
