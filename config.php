<?php
// Database configuration
$host = "localhost";       // Server name (localhost for XAMPP)
$username = "root";        // MySQL username (default in XAMPP)
$password = "";            // MySQL password (default is empty in XAMPP)
$database = "kampusku";    // Database name

// Create connection
$conn = new mysqli($host, $username, $password, $database);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
} else {
    echo "Connected successfully to the database!";
}
?>
