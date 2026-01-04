<?php
// This is a TEMPLATE file. Copy it to 'db_connect.php' and fill in YOUR real details below.

$host = 'localhost';     // Usually 'localhost' for local setup
$user = 'root';          // Your MySQL username (default is 'root' in XAMPP)
$pass = '';              // Your MySQL password (leave empty if none in XAMPP)
$database = 'cct_admission';  // Your database name

$conn = new mysqli($host, $user, $pass, $database);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$conn->set_charset("utf8");  // Ensures proper character encoding
?>