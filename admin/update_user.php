<?php
session_start();
require_once 'db_connect.php';

// Check if the user is an admin
if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] !== 'Admin') {
    header("Location: ../Login.php"); // Fixed: was login.php (wrong case — breaks on Linux)
    exit;
}

$user_id = null;
$user = null;
$message = "";

// Part 1: Fetch user data for the form
if (isset($_GET['id'])) {
    $user_id = $_GET['id'];
    $stmt = $conn->prepare("SELECT fullname, email, mobile, user_type FROM users WHERE id = ?");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();
    $stmt->close();

    if (!$user) {
        $message = "User not found!";
    }
}

// Part 2: Handle form submission for updates
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['user_id'])) {
    $user_id = $_POST['user_id'];
    $fullname = $_POST['fullname'];
    $email = $_POST['email'];
    $mobile = $_POST['mobile'];
    $user_type = $_POST['user_type'];

    $stmt = $conn->prepare("UPDATE users SET fullname = ?, email = ?, mobile = ?, user_type = ? WHERE id = ?");
    $stmt->bind_param("ssisi", $fullname, $email, $mobile, $user_type, $user_id);

    if ($stmt->execute()) {
        $message = "User updated successfully! ✅";
        // Optionally, re-fetch user data to display the updated info
        $stmt_reload = $conn->prepare("SELECT fullname, email, mobile, user_type FROM users WHERE id = ?");
        $stmt_reload->bind_param("i", $user_id);
        $stmt_reload->execute();
        $result_reload = $stmt_reload->get_result();
        $user = $result_reload->fetch_assoc();
        $stmt_reload->close();
    } else {
        $message = "Error updating user: " . $stmt->error;
    }
    $stmt->close();
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update User</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f4f4; padding: 20px; }
        .container { max-width: 600px; margin: auto; background: #fff; padding: 20px; box-shadow: 0 0 10px rgba(0, 0, 0, 0.1); border-radius: 8px; }
        h1 { text-align: center; color: #333; }
        .back-link { display: block; text-align: center; margin-bottom: 20px; }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; font-weight: bold; }
        input[type="text"], input[type="email"], input[type="number"], select {
            width: 100%;
            padding: 8px;
            border: 1px solid #ccc;
            border-radius: 4px;
            box-sizing: border-box;
        }
        button {
            display: block;
            width: 100%;
            padding: 10px;
            background-color: #007bff;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
        }
        button:hover { background-color: #0056b3; }
        .message { text-align: center; margin-top: 15px; padding: 10px; border-radius: 4px; }
        .success { background-color: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        .error { background-color: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
    </style>
</head>
<body>
    <div class="container">
        <h1>Update User Details</h1>
        <a href="admin_dashboard.php" class="back-link">← Back to Dashboard</a>

        <?php if (!empty($message)): ?>
            <div class="message <?php echo strpos($message, 'successfully') !== false ? 'success' : 'error'; ?>">
                <?php echo $message; ?>
            </div>
        <?php endif; ?>

        <?php if ($user): ?>
        <form action="update_user.php" method="post">
            <input type="hidden" name="user_id" value="<?php echo htmlspecialchars($user_id); ?>">
            
            <div class="form-group">
                <label for="fullname">Full Name:</label>
                <input type="text" id="fullname" name="fullname" value="<?php echo htmlspecialchars($user['fullname']); ?>" required>
            </div>
            
            <div class="form-group">
                <label for="email">Email:</label>
                <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($user['email']); ?>" required>
            </div>
            
            <div class="form-group">
                <label for="mobile">Mobile Number:</label>
                <input type="number" id="mobile" name="mobile" value="<?php echo htmlspecialchars($user['mobile']); ?>" required>
            </div>
            
            <div class="form-group">
                <label for="user_type">User Type:</label>
                <select id="user_type" name="user_type" required>
                    <option value="User" <?php echo ($user['user_type'] === 'User') ? 'selected' : ''; ?>>User</option>
                    <option value="Admin" <?php echo ($user['user_type'] === 'Admin') ? 'selected' : ''; ?>>Admin</option>
                </select>
            </div>
            
            <button type="submit">Update User</button>
        </form>
        <?php endif; ?>
    </div>
</body>
</html>