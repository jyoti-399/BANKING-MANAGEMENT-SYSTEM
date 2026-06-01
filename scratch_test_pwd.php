<?php
$passwords = ["", "root", "admin", "password", "mysql"];
foreach ($passwords as $p) {
    try {
        $conn = new PDO("mysql:host=localhost", "root", $p);
        echo "Success with password: '$p'\n";
        exit(0);
    } catch (PDOException $e) {
        // failed
    }
}
echo "All failed\n";
