<?php
// ── HOW TO SET UP ─────────────────────────────────────────────────────────────
// 1. Copy this file and rename it to:  admin/db_connect.php
// 2. Fill in your local MySQL credentials below
// 3. Import the database schema from:  database/schema.sql  (see README.md)
// ─────────────────────────────────────────────────────────────────────────────

$servername = "localhost";
$username   = "root";       // your MySQL username
$password   = "";           // your MySQL password (blank for default XAMPP)
$dbname     = "adminpanel"; // your database name

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
