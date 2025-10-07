<?php
// Database credentials
$servername = "localhost";
$username   = "root"; // Default XAMPP username
$password   = "";     // Default XAMPP password is blank
$dbname     = "adminpanel"; // Your database name

// Create a new database connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>