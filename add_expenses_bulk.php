<?php
session_start();
require_once 'db_connect.php';

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'User not logged in.']);
    exit;
}

// Get the raw JSON data from the request body
$json_data = file_get_contents('php://input');
$expenses = json_decode($json_data, true);

if (empty($expenses) || !is_array($expenses)) {
    echo json_encode(['success' => false, 'message' => 'No expense data received.']);
    exit;
}

$userId = $_SESSION['user_id'];
$successCount = 0;
$errorMessages = [];

// Prepare the statement outside the loop for efficiency
$stmt = $conn->prepare("INSERT INTO expenses (user_id, budget, date, item_name, amount, category) VALUES (?, ?, ?, ?, ?, ?)");
$stmt->bind_param("isssds", $userId, $budget, $date, $itemName, $amount, $category);

foreach ($expenses as $expense) {
    // Check if a budget is provided and use it, otherwise use null
    $budget = $expense['budget'] !== '' ? $expense['budget'] : null;
    $date = $expense['date'];
    $itemName = $expense['itemName'];
    $amount = $expense['amount'];
    $category = $expense['category'];
    
    // Execute the statement for each expense
    if ($stmt->execute()) {
        $successCount++;
    } else {
        $errorMessages[] = "Error for item '{$itemName}': " . $stmt->error;
    }
}

$stmt->close();
$conn->close();

if ($successCount > 0) {
    echo json_encode(['success' => true, 'message' => "Successfully added {$successCount} expense(s)."]);
} else {
    echo json_encode(['success' => false, 'message' => "Failed to add any expenses. " . implode('; ', $errorMessages)]);
}
?>