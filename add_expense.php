<?php
session_start();
require_once 'db_connect.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'User not logged in.']);
    exit;
}

// Get form data
$userId = $_SESSION['user_id'];
$budget = $_POST['budget'] ?? null;
$date = $_POST['date'] ?? null;
$itemName = $_POST['itemName'] ?? null;
$amount = $_POST['amount'] ?? null;
$category = $_POST['category'] ?? null;

// Validate data
if (!$date || !$itemName || !$amount || !$category) {
    echo json_encode(['success' => false, 'message' => 'Please fill all required fields.']);
    exit;
}

// Prepare and execute the SQL query to insert data
$stmt = $conn->prepare("INSERT INTO expenses (user_id, budget, date, item_name, amount, category) VALUES (?, ?, ?, ?, ?, ?)");
$stmt->bind_param("isssds", $userId, $budget, $date, $itemName, $amount, $category);

if ($stmt->execute()) {
    echo json_encode(['success' => true, 'message' => 'Expense added successfully!']);
} else {
    echo json_encode(['success' => false, 'message' => 'Error: ' . $stmt->error]);
}

$stmt->close();
$conn->close();
?>