<?php
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
$servername = "127.0.0.1";
$username = "root";
$password = "";
$port = 3307;

try {
    $conn = new mysqli($servername, $username, $password, "", $port);
    $conn->query("CREATE DATABASE IF NOT EXISTS safezone_db");
    echo "SUCCESS: safezone_db created or exists.\n";
    $conn->close();
} catch (Exception $e) {
    echo "ERROR: " . $e->getMessage() . "\n";
}
?>
