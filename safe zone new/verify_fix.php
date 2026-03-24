<?php
require_once 'includes/db.php';
if ($conn) {
    echo "VERIFICATION SUCCESS: Connected to database '" . $dbname . "' on port " . $port . "\n";
} else {
    echo "VERIFICATION FAILED.\n";
}
?>
