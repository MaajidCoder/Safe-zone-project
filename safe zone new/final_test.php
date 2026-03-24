<?php
$tests = [
    ['user' => 'root', 'pass' => '', 'port' => 3307],
    ['user' => 'root', 'pass' => 'root', 'port' => 3307],
];

foreach ($tests as $t) {
    echo "Testing User: {$t['user']}, Pass: [{$t['pass']}], Port: {$t['port']}... ";
    $conn = @mysqli_connect('127.0.0.1', $t['user'], $t['pass'], '', $t['port']);
    if ($conn) {
        echo "SUCCESS!\n";
        mysqli_close($conn);
    } else {
        echo "FAILED: " . mysqli_connect_error() . " (Code: " . mysqli_connect_errno() . ")\n";
    }
}
?>
