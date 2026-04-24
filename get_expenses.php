<?php
session_start();
// FIX: Use localhost db_connect (admin/db_connect.php) — same fix as add_expense.php
require_once 'admin/db_connect.php';
header('Content-Type: application/json');

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'User not logged in.']);
    exit;
}

$userId = $_SESSION['user_id'];

// Prepare and execute the SQL query to fetch data
$stmt = $conn->prepare("SELECT date, item_name, amount, category FROM expenses WHERE user_id = ? ORDER BY date DESC");
$stmt->bind_param("i", $userId);
$stmt->execute();
$result = $stmt->get_result();
$expenses = $result->fetch_all(MYSQLI_ASSOC);

$stmt->close();
$conn->close();

echo json_encode(['success' => true, 'expenses' => $expenses]);
?>