<?php
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

$host = '127.0.0.1';
$user = 'root';
$pass = '';
$port = 3307;

echo "Starting DB Fix...\n";

try {
    // 1. Connect without DB
    $conn = new mysqli($host, $user, $pass, "", $port);
    echo "Connected to MySQL on $port.\n";

    // 2. Create DB
    $conn->query("CREATE DATABASE IF NOT EXISTS safezone_db");
    echo "Database created or exists.\n";

    // 3. Select DB
    $conn->select_db("safezone_db");
    
    // 4. Create Tables
    $conn->query("CREATE TABLE IF NOT EXISTS users (
        id INT(6) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        first_name VARCHAR(30) NOT NULL,
        last_name VARCHAR(30) NOT NULL,
        email VARCHAR(50) NOT NULL UNIQUE,
        phone VARCHAR(20) NOT NULL,
        password VARCHAR(255) NOT NULL,
        address TEXT NOT NULL,
        role ENUM('member', 'admin', 'authority') DEFAULT 'member',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )");
    echo "Users table check done.\n";

    $conn->query("CREATE TABLE IF NOT EXISTS incidents (
        id INT(6) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        user_id INT(6) UNSIGNED,
        type VARCHAR(50) NOT NULL,
        description TEXT,
        location VARCHAR(100),
        status ENUM('pending', 'investigating', 'resolved', 'false_alarm') DEFAULT 'pending',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (user_id) REFERENCES users(id)
    )");
    echo "Incidents table check done.\n";

    echo "FIX COMPLETE.\n";

} catch (Exception $e) {
    echo "ERROR: " . $e->getMessage() . "\n";
}
?>
