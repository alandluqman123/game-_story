<?php
// Database Configuration
$servername = "localhost";
$username = "root";
$password = ""; // Enter your MySQL password if you have one
$database = "game_store_db";

// Create connection
$conn = new mysqli($servername, $username, $password, $database);

// Check connection
if ($conn->connect_error) {
    die(json_encode(['error' => "Connection failed: " . $conn->connect_error]));
}

// Set charset to UTF-8
$conn->set_charset("utf8");

// Enable error reporting
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

// Optional: Uncomment to test connection
// echo "Connected successfully to " . $database;
?>
