<?php
$ports = [3306, 3307];
foreach ($ports as $port) {
    echo "Testing port $port... ";
    $conn = @fsockopen('127.0.0.1', $port, $errno, $errstr, 2);
    if ($conn) {
        echo "OPEN\n";
        fclose($conn);
    } else {
        echo "CLOSED ($errstr)\n";
    }
}
?>
