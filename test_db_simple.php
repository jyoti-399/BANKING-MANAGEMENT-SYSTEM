<?php
try {
    $conn = new PDO("mysql:host=127.0.0.1;port=3307", "root", "");
    echo "Connected successfully";
} catch (PDOException $e) {
    echo "Connection failed: " . $e->getMessage();
}
