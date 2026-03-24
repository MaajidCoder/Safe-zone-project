<?php
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

$servername = "127.0.0.1";
$username = "root";
$password = "";
$dbname = "safezone_db";
$port = 3307;

try {
    // 1. Connect to MySQL Server (No Database selected yet)
    $conn = new mysqli($servername, $username, $password, "", $port);
    $conn->set_charset("utf8mb4");

    // 2. Create Database if it doesn't exist
    $conn->query("CREATE DATABASE IF NOT EXISTS $dbname");
    
    // 3. Select the Database
    $conn->select_db($dbname);

    // 4. Auto-Setup Tables (Self-Healing)
    
    // Users Table
    $conn->query("CREATE TABLE IF NOT EXISTS users (
        id INT(6) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        first_name VARCHAR(30) NOT NULL,
        last_name VARCHAR(30) NOT NULL,
        email VARCHAR(50) NOT NULL UNIQUE,
        phone VARCHAR(20) NOT NULL,
        password VARCHAR(255) NOT NULL,
        address TEXT NOT NULL,
        role ENUM('member', 'admin', 'authority', 'volunteer') DEFAULT 'member',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )");

    // Self-Healing: Check if 'role' column supports 'volunteer'
    $roleColumn = $conn->query("SHOW COLUMNS FROM users LIKE 'role'")->fetch_assoc();
    if (strpos($roleColumn['Type'], "'volunteer'") === false) {
        $conn->query("ALTER TABLE users MODIFY COLUMN role ENUM('member', 'admin', 'authority', 'volunteer') DEFAULT 'member'");
    }

    // Admin User (Targeting the exact issue user faced)
    $admin_email = "admin@safezone.com";
    $check = $conn->query("SELECT id FROM users WHERE email = '$admin_email'");
    if ($check->num_rows == 0) {
        $pass_hash = password_hash("admin123", PASSWORD_DEFAULT);
        $conn->query("INSERT INTO users (first_name, last_name, email, phone, password, address, role) 
                      VALUES ('Super', 'Admin', '$admin_email', '0000000000', '$pass_hash', 'System HQ', 'admin')");
    }

    // Incidents Table
    $conn->query("CREATE TABLE IF NOT EXISTS incidents (
        id INT(6) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        user_id INT(6) UNSIGNED,
        type VARCHAR(50) NOT NULL,
        description TEXT,
        location VARCHAR(100),
        evidence VARCHAR(255),
        status ENUM('pending', 'investigating', 'resolved', 'false_alarm') DEFAULT 'pending',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (user_id) REFERENCES users(id)
    )");

    // Contacts Table
    $conn->query("CREATE TABLE IF NOT EXISTS contacts (
        id INT(6) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        user_id INT(6) UNSIGNED,
        name VARCHAR(100) NOT NULL,
        phone VARCHAR(20) NOT NULL,
        relation VARCHAR(50),
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
    )");

    // Incident Notes Table
    $conn->query("CREATE TABLE IF NOT EXISTS incident_notes (
        id INT(6) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        incident_id INT(6) UNSIGNED,
        user_id INT(6) UNSIGNED,
        note TEXT NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (incident_id) REFERENCES incidents(id) ON DELETE CASCADE,
        FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
    )");

} catch (Exception $e) {
    // Determine the error message to display
    $errorMsg = "Database Connection Failed: " . $e->getMessage();
    
    // Check if it's a port issue
    if (strpos($e->getMessage(), 'Connection refused') !== false) {
        $errorMsg .= " (Is MySQL running on port $port?)";
    }

    // Return JSON if this was an AJAX request, or throw simple error
    if (isset($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest') {
        header('Content-Type: application/json');
        echo json_encode(['success' => false, 'message' => $errorMsg]);
        exit;
    } else {
        throw new Exception($errorMsg);
    }
}
?>
