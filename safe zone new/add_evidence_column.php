<?php
require_once 'includes/db.php';

try {
    echo "Attempting to add 'evidence' column to 'incidents' table...\n";
    
    // check if column exists
    $check = $conn->query("SHOW COLUMNS FROM incidents LIKE 'evidence'");
    
    if ($check && $check->num_rows > 0) {
        echo "Column 'evidence' already exists.\n";
    } else {
        $sql = "ALTER TABLE incidents ADD COLUMN evidence VARCHAR(255) AFTER location";
        if ($conn->query($sql) === TRUE) {
            echo "Successfully added 'evidence' column.\n";
        } else {
            throw new Exception("Error adding column: " . $conn->error);
        }
    }
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
    exit(1);
}
?>
