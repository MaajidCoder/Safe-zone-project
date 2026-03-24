<?php
$host = '127.0.0.1';
$user = 'root';
$pass = '';
$port = 3307;

$conn = new mysqli($host, $user, $pass, '', $port);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$result = $conn->query("SHOW DATABASES");
echo "Databases on port $port:\n";
while ($row = $result->fetch_assoc()) {
    echo "- " . $row['Database'] . "\n";
}
?>
