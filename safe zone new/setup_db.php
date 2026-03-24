<?php
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

$servername = "127.0.0.1";
$username = "root";
$password = "";
$port = 3307;

echo "<!DOCTYPE html><html><head><title>SafeZone Setup</title>";
echo "<style>body { font-family: sans-serif; background: #f0f2f5; padding: 40px; } .card { background: white; padding: 30px; border-radius: 12px; box-shadow: 0 4px 12px rgba(0,0,0,0.1); max-width: 600px; margin: auto; } .success { color: #10b981; font-weight: bold; } .error { color: #ef4444; font-weight: bold; } h2 { margin-top: 0; } </style>";
echo "</head><body><div class='card'>";
echo "<h2>Database Setup</h2>";

try {
    // Create connection to MySQL
    $conn = new mysqli($servername, $username, $password, "", $port);
    echo "<p class='success'>✓ Connected to MySQL successfully.</p>";

    // Create database
    $sql = "CREATE DATABASE IF NOT EXISTS safezone_db";
    if ($conn->query($sql) === TRUE) {
        echo "<p class='success'>✓ Database 'safezone_db' created or already exists.</p>";
    }

    $conn->select_db("safezone_db");

    // Users table
    $sql = "CREATE TABLE IF NOT EXISTS users (
        id INT(6) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        first_name VARCHAR(30) NOT NULL,
        last_name VARCHAR(30) NOT NULL,
        email VARCHAR(50) NOT NULL UNIQUE,
        phone VARCHAR(20) NOT NULL,
        password VARCHAR(255) NOT NULL,
        address TEXT NOT NULL,
        role ENUM('member', 'admin', 'authority') DEFAULT 'member',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )";
    $conn->query($sql);
    echo "<p class='success'>✓ Table 'users' ready.</p>";

    // Create default admin user
    $admin_email = "admin@safezone.com";
    $password_hash = password_hash("admin123", PASSWORD_DEFAULT);
    $check_admin = $conn->prepare("SELECT id FROM users WHERE email = ?");
    $check_admin->bind_param("s", $admin_email);
    $check_admin->execute();
    if ($check_admin->get_result()->num_rows === 0) {
        $stmt = $conn->prepare("INSERT INTO users (first_name, last_name, email, phone, password, address, role) VALUES ('Super', 'Admin', ?, '0000000000', ?, 'System HQ', 'admin')");
        $stmt->bind_param("ss", $admin_email, $password_hash);
        $stmt->execute();
        echo "<p class='success'>✓ Default admin user created (admin@safezone.com / admin123).</p>";
    }

    // Incidents table
    $sql = "CREATE TABLE IF NOT EXISTS incidents (
        id INT(6) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        user_id INT(6) UNSIGNED,
        type VARCHAR(50) NOT NULL,
        description TEXT,
        location VARCHAR(100),
        evidence VARCHAR(255),
        status ENUM('pending', 'investigating', 'resolved', 'false_alarm') DEFAULT 'pending',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (user_id) REFERENCES users(id)
    )";
    $conn->query($sql);
    echo "<p class='success'>✓ Table 'incidents' ready.</p>";
    
    // Contacts table
    $sql = "CREATE TABLE IF NOT EXISTS contacts (
        id INT(6) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        user_id INT(6) UNSIGNED,
        name VARCHAR(100) NOT NULL,
        phone VARCHAR(20) NOT NULL,
        relation VARCHAR(50),
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
    )";
    $conn->query($sql);
    echo "<p class='success'>✓ Table 'contacts' ready.</p>";

    echo "<hr><p style='font-size: 1.2rem;'><strong>Setup completed successfully!</strong></p>";
    echo "<a href='index.html' style='display: inline-block; background: #0ea5e9; color: white; padding: 10px 20px; border-radius: 6px; text-decoration: none;'>Go to Home Page</a>";
    $conn->close();

} catch (Exception $e) {
    echo "<p class='error'>Error during setup: " . $e->getMessage() . "</p>";
    echo "<p>Please ensure MySQL is running on port 3307 in XAMPP.</p>";
}

echo "</div></body></html>";
?>
