<?php
require_once 'includes/db.php';
try {
    // Schema is already defined in updated db.php, so just requiring it might have triggered it pending the logic flow, 
    // but db.php code inside try-catch block executes immediately.
    // Let's explicitly check/create to be sure and output status.
    
    $conn->query("CREATE TABLE IF NOT EXISTS contacts (
        id INT(6) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        user_id INT(6) UNSIGNED,
        name VARCHAR(100) NOT NULL,
        phone VARCHAR(20) NOT NULL,
        relation VARCHAR(50),
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
    )");
    echo "Contacts table created successfully.";
} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}
?>
