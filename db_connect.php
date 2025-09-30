<?php
$servername = "localhost";   // XAMPP default
$username   = "root";        // default username
$password   = "";            // default password (leave empty unless you set one)
$database   = "campusconnect"; // your database name

// Create connection
$conn = new mysqli($servername, $username, $password, $database);

// Check connection
if ($conn->connect_error) {
    die(" Database connection failed: " . $conn->connect_error);
}
?>