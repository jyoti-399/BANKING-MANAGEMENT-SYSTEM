<?php
include("includes/db_conn.php");

if($conn){
    echo "Database Connected Successfully";
} else {
    echo "Connection Failed";
}
?>