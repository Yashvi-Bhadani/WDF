<?php
$servername = "sql204.infinityfree.com";
$username   = "if0_40114674";
$password   = "RtgYkVHPToWEBRd";
$dbname     = "if0_40114674_adminpanel";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
