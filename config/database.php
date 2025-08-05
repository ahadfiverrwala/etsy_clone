<?php
// Database configuration
$host = 'localhost';
$dbname = 'dbchgw4vxgofpx';
$username = 'ux7p426rgegze';
$password = 'd14cdc)L61_$';

try {
    $conn = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    echo "Connection failed: " . $e->getMessage();
    die();
}
?> 