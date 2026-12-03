<?php
// Database configuration
define('DB_HOST', '127.0.0.1'); // or 'localhost'
define('DB_PORT', '3307');      // <-- updated port number
define('DB_USER', 'root');      // default XAMPP username
define('DB_PASS', '');          // default password is empty
define('DB_NAME', 'connecta_db'); // change to your database name

// Create connection
$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME, DB_PORT);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
