<?php
// Database credentials
$host = "localhost";        // usually localhost
$db_name = "mobile-store";  // tamara DB nu name
$db_user = "root";          // XAMPP ma default root
$db_pass = "";              // XAMPP ma default password khali

// Create connection
$conn = new mysqli($host, $db_user, $db_pass, $db_name);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Optional: set charset
$conn->set_charset("utf8");
?>
