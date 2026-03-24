<?php
$configs = [
    ['host' => 'localhost', 'user' => 'root', 'pass' => '', 'port' => 3306, 'name' => 'Default (No Pass)'],
    ['host' => 'localhost', 'user' => 'root', 'pass' => '', 'port' => 3307, 'name' => 'XAMPP Alternate (Port 3307)'],
    ['host' => '127.0.0.1', 'user' => 'root', 'pass' => '', 'port' => 3306, 'name' => '127.0.0.1 IP'],
    ['host' => 'localhost', 'user' => 'root', 'pass' => 'root', 'port' => 3306, 'name' => 'Password "root"'],
    ['host' => 'localhost', 'user' => 'pma', 'pass' => '', 'port' => 3306, 'name' => 'User "pma"'],
];

echo "Testing MySQL Connections...\n";

foreach ($configs as $cfg) {
    echo "Trying {$cfg['name']}... ";
    try {
        // Suppress warnings
        $conn = @new mysqli($cfg['host'], $cfg['user'], $cfg['pass'], '', $cfg['port']);
        
        if ($conn->connect_error) {
            echo "FAILED: " . $conn->connect_error . "\n";
        } else {
            echo "SUCCESS! \n";
            echo "FOUND WORKING CONFIG:\n";
            echo "Host: " . $cfg['host'] . "\n";
            echo "User: " . $cfg['user'] . "\n";
            echo "Pass: " . ($cfg['pass'] ? $cfg['pass'] : '(empty)') . "\n";
            echo "Port: " . $cfg['port'] . "\n";
            exit(0);
        }
    } catch (Exception $e) {
        echo "ERROR: " . $e->getMessage() . "\n";
    }
}

echo "All attempts failed.\n";
?>
