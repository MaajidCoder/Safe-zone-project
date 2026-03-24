<?php
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

$servername = "127.0.0.1";
$username = "root";
$password = "";
$dbname = "safezone_db";
$port = 3307;

echo "<!DOCTYPE html><html><head><title>Fixing Database...</title>";
echo "<style>body{font-family:sans-serif;padding:40px;background:#f0f2f5;color:#1e293b;}</style></head><body>";
echo "<h1>Database Repair Tool</h1>";
echo "<div style='background:white;padding:20px;border-radius:10px;box-shadow:0 4px 6px rgba(0,0,0,0.1);'>";

try {
    echo "<p>Connecting to database...</p>";
    $conn = new mysqli($servername, $username, $password, $dbname, $port);
    echo "<p style='color:green'>✓ Connected.</p>";

    // Check if column exists
    $result = $conn->query("SHOW COLUMNS FROM incidents LIKE 'evidence'");
    if ($result->num_rows > 0) {
        echo "<p style='color:blue'>ℹ Column 'evidence' already exists. You should be good to go!</p>";
    } else {
        echo "<p>Adding 'evidence' column...</p>";
        $conn->query("ALTER TABLE incidents ADD COLUMN evidence VARCHAR(255) AFTER location");
        echo "<p style='color:green;font-weight:bold;font-size:1.2em;'>✓ SUCCESS: Column 'evidence' added successfully.</p>";
    }
    
    echo "<br><a href='index.html' style='display:inline-block;padding:10px 20px;background:#3b82f6;color:white;text-decoration:none;border-radius:5px;'>Return to SafeZone</a>";

} catch (Exception $e) {
    echo "<p style='color:red;font-weight:bold;'>ERROR: " . $e->getMessage() . "</p>";
    echo "<p>Please ensure MySQL is running on port 3307.</p>";
}

echo "</div></body></html>";
?>
