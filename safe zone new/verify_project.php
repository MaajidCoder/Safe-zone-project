<?php
$host = '127.0.0.1';
$user = 'root';
$pass = '';
$port = 3307;
$db   = 'safezone_db';

echo "Verifying Project Status...\n";

// Check Connection
try {
    $conn = new mysqli($host, $user, $pass, '', $port);
    if ($conn->connect_error) {
        die("❌ Connection Failed: " . $conn->connect_error . "\n");
    }
    echo "✅ Database Connection (Port 3307): OK\n";
} catch (Exception $e) {
    die("❌ Connection Exception: " . $e->getMessage() . "\n");
}

// Check Database Existence
if (!$conn->select_db($db)) {
    die("❌ Database '$db' NOT FOUND. Run setup_db.php first.\n");
}
echo "✅ Database '$db' Selected: OK\n";

// Check Tables
$tables = ['users', 'incidents'];
foreach ($tables as $table) {
    $result = $conn->query("SHOW TABLES LIKE '$table'");
    if ($result && $result->num_rows > 0) {
        echo "✅ Table '$table': FOUND\n";
    } else {
        echo "❌ Table '$table': MISSING\n";
    }
}

// Check Admin User
$result = $conn->query("SELECT email FROM users WHERE email='admin@safezone.com'");
if ($result && $result->num_rows > 0) {
    echo "✅ Admin User: FOUND\n";
} else {
    echo "⚠️ Admin User: MISSING (Run setup_db.php to create default admin)\n";
}

echo "Verification Complete.\n";
?>
