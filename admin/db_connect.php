<?php
// Database credentials
$servername = "sql204.infinityfree.com";
$username   = "if0_40114674";
$password   = "RtgYkVHPToWEBRd";
$dbname     = "if0_40114674_adminpanel";

// Create a new database connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>