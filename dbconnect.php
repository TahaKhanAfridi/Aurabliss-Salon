<?php
// db.php (MySQLi version)

$host   = 'localhost';
$dbname = 'aurabliss_salon';
$user   = 'root';      // ← change if needed
$pass   = '';          // ← change if needed

// Create connection
$conn = new mysqli($host, $user, $pass, $dbname);

// Check connection
if ($conn->connect_error) {
    http_response_code(500);
    die("Database connection failed: " . $conn->connect_error);
}

// Set charset
$conn->set_charset("utf8mb4");
?>
