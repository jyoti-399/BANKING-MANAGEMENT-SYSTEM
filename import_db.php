<?php
$sName = "127.0.0.1;port=3307";
$uName = "root";
$pass = "";
$db_name = "charusat_bank";

try {
    $conn = new PDO("mysql:host=$sName", $uName, $pass);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $conn->exec("CREATE DATABASE IF NOT EXISTS `$db_name` COLLATE 'utf8mb4_general_ci'");
    echo "Database `$db_name` created or already exists.\n";
    $conn->exec("USE `$db_name` ");
    $sql = file_get_contents('charusat_bank.sql');
    $conn->exec($sql);
    echo "Database imported successfully.\n";
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
