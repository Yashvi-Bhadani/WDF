<?php
session_start();
require_once 'db_connect.php';

header('Content-Type: application/json');

// Check if the user is logged in.
if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'User not logged in.']);
    exit;
}

$userId = $_SESSION['user_id'];
$currentMonth = date('Y-m');

// Prepare the statement to retrieve the budget for the current month.
$stmt = $conn->prepare("SELECT amount FROM budgets WHERE user_id = ? AND month = ?");
$stmt->bind_param("is", $userId, $currentMonth);
$stmt->execute();
$result = $stmt->get_result();
$budget = $result->fetch_assoc();

$stmt->close();
$conn->close();

if ($budget) {
    // Return the existing budget amount.
    echo json_encode(['success' => true, 'amount' => $budget['amount']]);
} else {
    // No budget found for this month, return a success message with no amount.
    echo json_encode(['success' => false, 'message' => 'No budget found for this month.']);
}
?>