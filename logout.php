<?php
session_start();
require_once 'admin/db_connect.php'; // Fixed: was pointing to broken remote db_connect.php

if (isset($_SESSION['user_id']) && isset($_SESSION['fullname'])) {
    // Get the user's email to update the session record
    $email = $_SESSION['email']; // You must store email in the session at login

    // Update the logout_time for the most recent session
    $stmt = $conn->prepare("UPDATE user_sessions SET logout_time = NOW() WHERE user_email = ? ORDER BY login_time DESC LIMIT 1");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->close();
}

// Unset all session variables.
$_SESSION = array();

// Delete the session cookie.
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

// Destroy the session.
session_destroy();

// Redirect to the public home page.
header("Location: index.php");
exit;
?>