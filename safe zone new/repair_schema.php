<?php
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

$servername = "127.0.0.1";
$username = "root";
$password = "";
$dbname = "safezone_db";
$port = 3307;

echo "<!DOCTYPE html><html lang='en'><head><title>SafeZone Database Repair</title>";
echo "<meta name='viewport' content='width=device-width, initial-scale=1'><style>";
echo "body { font-family: 'Segoe UI', system-ui, sans-serif; background: #0f172a; color: #f1f5f9; display: flex; justify-content: center; align-items: center; min-height: 100vh; margin: 0; }";
echo ".card { background: #1e293b; padding: 2rem; border-radius: 1rem; box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1); max-width: 500px; width: 100%; border: 1px solid #334155; }";
echo "h1 { color: #38bdf8; margin-top: 0; }";
echo ".status { padding: 1rem; border-radius: 0.5rem; margin: 1rem 0; font-weight: 600; }";
echo ".success { background: rgba(16, 185, 129, 0.2); color: #34d399; border: 1px solid rgba(16, 185, 129, 0.3); }";
echo ".info { background: rgba(56, 189, 248, 0.2); color: #38bdf8; border: 1px solid rgba(56, 189, 248, 0.3); }";
echo ".error { background: rgba(239, 68, 68, 0.2); color: #f87171; border: 1px solid rgba(239, 68, 68, 0.3); }";
echo ".btn { display: block; width: 100%; text-align: center; background: #3b82f6; color: white; padding: 0.75rem; border-radius: 0.5rem; text-decoration: none; font-weight: 600; margin-top: 1.5rem; transition: background 0.2s; }";
echo ".btn:hover { background: #2563eb; }";
echo "</style></head><body><div class='card'>";
echo "<h1>Database Repair</h1>";

try {
    $conn = new mysqli($servername, $username, $password, $dbname, $port);
    
    // Check evidence column
    $result = $conn->query("SHOW COLUMNS FROM incidents LIKE 'evidence'");
    if ($result->num_rows === 0) {
        // Add it
        $conn->query("ALTER TABLE incidents ADD COLUMN evidence VARCHAR(255) AFTER location");
        echo "<div class='status success'>✓ Fixed: Added missing 'evidence' column.</div>";
    } else {
        echo "<div class='status info'>✓ Database is already up to date.</div>";
    }
    
    echo "<p>The database schema is now correct. You can proceed with uploading images.</p>";
    echo "<a href='dashboards/member/report.php' class='btn'>Go Back to Report Page</a>";

} catch (Exception $e) {
    echo "<div class='status error'>Error: " . htmlspecialchars($e->getMessage()) . "</div>";
    echo "<p>Please ensure MySQL is running on port 3307.</p>";
}

echo "</div></body></html>";
?>
