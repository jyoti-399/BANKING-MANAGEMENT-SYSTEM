<?php
require 'includes/db_conn.php';

try {
    $conn->exec("ALTER TABLE useraccounts ADD COLUMN kyc_status ENUM('Pending', 'Approved', 'Rejected') DEFAULT 'Pending'");
    echo "Added kyc_status to useraccounts.\n";
} catch (PDOException $e) {
    echo "kyc_status error: " . $e->getMessage() . "\n";
}

try {
    $conn->exec("ALTER TABLE useraccounts ADD COLUMN account_status ENUM('Active', 'Blocked') DEFAULT 'Active'");
    echo "Added account_status to useraccounts.\n";
} catch (PDOException $e) {
    echo "account_status error: " . $e->getMessage() . "\n";
}

try {
    $conn->exec("ALTER TABLE transaction ADD COLUMN status ENUM('Success', 'Failed') DEFAULT 'Success'");
    echo "Added status to transaction.\n";
} catch (PDOException $e) {
    echo "transaction status error: " . $e->getMessage() . "\n";
}

echo "Migrations complete.\n";
