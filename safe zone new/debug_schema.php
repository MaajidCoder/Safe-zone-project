<?php
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

$servername = "127.0.0.1";
$username = "root";
$password = "";
$dbname = "safezone_db";
$port = 3307;

echo "Connecting to $servername:$port...\n";

try {
    $conn = new mysqli($servername, $username, $password, $dbname, $port);
    echo "Connected successfully.\n";

    echo "Columns in 'incidents' table:\n";
    $result = $conn->query("SHOW COLUMNS FROM incidents");
    if ($result) {
        while ($row = $result->fetch_assoc()) {
            echo " - " . $row['Field'] . " (" . $row['Type'] . ")\n";
        }
    } else {
        echo "Error showing columns.\n";
    }
    
    // Attempt to add it again if missing
    echo "\nAttempting to add column if missing...\n";
    try {
        $conn->query("ALTER TABLE incidents ADD COLUMN evidence VARCHAR(255) AFTER location");
        echo "SUCCESS: Column added.\n";
    } catch (mysqli_sql_exception $e) {
        echo "NOTICE: " . $e->getMessage() . "\n";
    }

} catch (Exception $e) {
    echo "FATAL ERROR: " . $e->getMessage() . "\n";
}
?>
