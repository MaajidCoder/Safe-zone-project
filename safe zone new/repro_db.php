<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

echo "Attempting to include db.php...\n";
try {
    require_once 'includes/db.php';
    echo "✅ Success: Included db.php and connected to database.\n";
    echo "Host Info: " . $conn->host_info . "\n";
} catch (Exception $e) {
    echo "❌ Error: " . $e->getMessage() . "\n";
}
?>
