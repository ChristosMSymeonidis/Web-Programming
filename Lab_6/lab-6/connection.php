<?php
// Database connection settings
$servername = "localhost"; // Server name or IP address
$username = "root";        // MySQL username (default for phpMyAdmin is 'root')
$password = "";            // MySQL password (leave blank for default setup)
$dbname = "student_db";   // Database name

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}


?>