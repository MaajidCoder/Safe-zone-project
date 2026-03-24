<?php
$ports = [3306, 3307];
$users = ['root'];
$passes = ['', 'root', 'password', 'admin', '123456'];

echo "--- CREDENTIAL DISCOVERY START ---\n";

foreach ($ports as $port) {
    echo "Testing Port $port:\n";
    foreach ($users as $user) {
        foreach ($passes as $pass) {
            $displayPass = ($pass === '') ? '(empty)' : $pass;
            echo "  Trying $user : $displayPass ... ";
            
            $conn = @new mysqli('127.0.0.1', $user, $pass, '', $port);
            
            if ($conn->connect_error) {
                echo "FAIL (" . $conn->connect_error . ")\n";
            } else {
                echo "SUCCESS!\n";
                echo "\n*** WORKING CONFIG FOUND ***\n";
                echo "PORT: $port\n";
                echo "USER: $user\n";
                echo "PASS: $pass\n";
                echo "***************************\n";
                $conn->close();
                exit(0);
            }
        }
    }
}

echo "--- CREDENTIAL DISCOVERY END (No working config found) ---\n";
?>
