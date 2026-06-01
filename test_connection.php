<?php
require_once 'includes/db_conn.php';
try {
    $stmt = $conn->query("SHOW TABLES");
    echo "Connection successful. Tables:\n";
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        echo "- " . reset($row) . "\n";
    }
} catch (PDOException $e) {
    echo "Connection failed: " . $e->getMessage();
}
