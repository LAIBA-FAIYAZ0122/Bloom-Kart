<?php
// db.php — Database Connection File

$host = "localhost";     // Database host
$user = "root";          // Database username
$pass = "";              // Database password
$dbname = "bloom_scape"; // Database name

// Create connection
$conn = new mysqli($host, $user, $pass, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Optional: Set character set to UTF-8
$conn->set_charset("utf8mb4");
?>
