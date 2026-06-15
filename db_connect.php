<?php
// Database configuration
$servername = "localhost";
$username = "bday"; // Use your MySQL username
$password = "bday"; // Use your MySQL password
$dbname = "restaurant_management_system";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

?>
