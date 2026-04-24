<?php
session_start();
// FIX: Use localhost db_connect (admin/db_connect.php) instead of the remote
// InfinityFree one (db_connect.php). The remote connection was failing and
// returning an HTML error page, which broke JSON parsing in the frontend
// and caused: "Failed to execute 'text' on 'Response': body stream already read"
require_once 'admin/db_connect.php';
// Ensure every response from this file is always JSON, never raw PHP errors
header('Content-Type: application/json');

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'User not logged in.']);
    exit;
}

// Get form data
$userId = $_SESSION['user_id'];
// [CHANGE 1] Removed $budget — Monthly Budget field has been removed from the form
$date = $_POST['date'] ?? null;
$itemName = $_POST['itemName'] ?? null;
$amount = $_POST['amount'] ?? null;
$category = $_POST['category'] ?? null;

// Validate data
if (!$date || !$itemName || !$amount || !$category) {
    echo json_encode(['success' => false, 'message' => 'Please fill all required fields.']);
    exit;
}

// [CHANGE 1] Removed budget column from INSERT — no longer collected from the user
$stmt = $conn->prepare("INSERT INTO expenses (user_id, date, item_name, amount, category) VALUES (?, ?, ?, ?, ?)");
$stmt->bind_param("issds", $userId, $date, $itemName, $amount, $category);

if ($stmt->execute()) {
    echo json_encode(['success' => true, 'message' => 'Expense added successfully!']);
} else {
    echo json_encode(['success' => false, 'message' => 'Error: ' . $stmt->error]);
}

$stmt->close();
$conn->close();
?>