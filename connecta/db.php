<?php

$host = 'localhost';
$db   = 'connecta';
$user = 'root';
$pass = 'Amahle00';
$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
