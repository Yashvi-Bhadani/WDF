<?php
// New code for session_check.php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Set a timeout value in seconds (e.g., 30 minutes)
$timeout_duration = 1800; 

// Check for user login and last activity
if (isset($_SESSION['user_id']) && isset($_SESSION['last_activity'])) {
    $elapsed_time = time() - $_SESSION['last_activity'];
    
    if ($elapsed_time > $timeout_duration) {
        session_unset();
        session_destroy();
        header("Location: ../Login.php?timeout=1"); // Fixed: was login.php (wrong case)
        exit;
    }
    
    $_SESSION['last_activity'] = time();
} else {
    header("Location: ../Login.php"); // Fixed: was login.php (wrong case)
    exit;
}
?>