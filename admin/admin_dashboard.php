<?php
session_start();
require_once 'db_connect.php';

// Check if the user is logged in AND is an admin
if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] !== 'Admin') {
    // If not an admin, redirect them to the login page
    header("Location: ../Login.php"); // Fixed: was login.php (wrong case — breaks on Linux)
    exit;
}

// Fetch all users and their latest session data
$stmt = $conn->prepare("
    SELECT
        u.id,
        u.fullname,
        u.email,
        u.mobile,
        u.user_type,
        s.login_time,
        s.logout_time
    FROM
        users u
    LEFT JOIN
        user_sessions s ON u.email = s.user_email
    ORDER BY
        s.login_time DESC, u.id DESC
");
$stmt->execute();
$result = $stmt->get_result();
$users = $result->fetch_all(MYSQLI_ASSOC);
$stmt->close();
$conn->close();

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="admin_dashboard.css">
    
</head>
<body>
    <div class="container">
        <h1>Admin Dashboard</h1>
        <a href="logout.php" class="logout-btn">Logout</a>
        <h2>User Management</h2>
        
        <?php if (!empty($users)): ?>
            <table>
                <thead>
                    <tr>
                        <th>Full Name</th>
                        <th>Email</th>
                        <th>Mobile</th>
                        <th>User Type</th>
                        <th>Last Login Time</th>
                        <th>Last Logout Time</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($users as $user): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($user['fullname']); ?></td>
                        <td><?php echo htmlspecialchars($user['email']); ?></td>
                        <td><?php echo htmlspecialchars($user['mobile']); ?></td>
                        <td><?php echo htmlspecialchars($user['user_type']); ?></td>
                        <td><?php echo htmlspecialchars($user['login_time'] ?? 'N/A'); ?></td>
                        <td><?php echo htmlspecialchars($user['logout_time'] ?? 'N/A'); ?></td>
                        <td class="action-btns">
                            <a href="update_user.php?id=<?php echo $user['id']; ?>" class="edit-btn">Edit</a>
                            <a href="delete_user.php?id=<?php echo $user['id']; ?>" class="delete-btn" onclick="return confirm('Are you sure you want to delete this user?');">Delete</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p>No users found.</p>
        <?php endif; ?>
    </div>
</body>
</html>