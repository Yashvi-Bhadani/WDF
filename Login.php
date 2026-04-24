<?php
session_start();
require_once 'admin/db_connect.php';

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    // Check if email exists
    $stmt = $conn->prepare("SELECT id, fullname, password, user_type, email FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $row = $result->fetch_assoc();
        if (password_verify($password, $row['password'])) {

            // [FIX - Auth Error] Check if user already has an active session
            // Query user_sessions table to see if this email is already logged in
            $stmt_check = $conn->prepare("SELECT id FROM user_sessions WHERE user_email = ? AND logout_time IS NULL");
            $stmt_check->bind_param("s", $email);
            $stmt_check->execute();
            $session_result = $stmt_check->get_result();

            if ($session_result->num_rows > 0) {
                // Active session exists — show friendly error message
                $error = "This account is already signed in. Please log out from another device or try again later.";
                $stmt_check->close();
            } else {
                // No active session — proceed with login
                $stmt_check->close();

                // Correct password → start session
                $_SESSION['user_id'] = $row['id'];
                $_SESSION['fullname'] = $row['fullname'];
                $_SESSION['user_type'] = $row['user_type'];
                $_SESSION['email'] = $row['email']; // Store the user's email

                // Insert into user_sessions table with email
                $stmt_session = $conn->prepare("INSERT INTO user_sessions (user_email, login_time) VALUES (?, NOW())");
                $stmt_session->bind_param("s", $email);
                $stmt_session->execute();
                $stmt_session->close();

                // Conditional redirection based on user type
                if ($row['user_type'] === 'Admin') {
                    header("Location: admin/admin_dashboard.php");
                } else {
                    header("Location: Home.html");
                }
                exit;
            }
        } else {
            // Incorrect password
            $error = "Incorrect password!";
        }
    } else {
        // Email not found
        $error = "Email not registered!";
    }
    $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="https://unpkg.com/flickity@2/dist/flickity.min.css">
    <link rel="stylesheet" href="login.css">
</head>
<body>
    <div class="form">
        <div class="side">
            <div class="carousel" id="carousel">
                <div class="carousel-cell"><img src="register.svg" width="130" height="130" alt=""></div>
                <div class="carousel-cell">
                    <p>The number one problem in today's generation and economy is the lack of <b>financial literacy.</b><br> -Alan Greenspan</p>
                </div>
                <div class="carousel-cell"><img src="registration2.svg" width="130" height="130" alt=""></div>
                <div class="carousel-cell">
                    <p>Not wasting money is the best way to save money</p>
                </div>
                <div class="carousel-cell"><img src="img/1f4b0_color.png" width="100" height="100" alt=""></div>
                <div class="carousel-cell">
                    <p>Don't work for Money <br> make money work for you</p>
                </div>
            </div>
            <p>Don't have an account? <a href="signUp.php">Sign up</a></p>
        </div>
        <div class="content">
            <form action="Login.php" id="form" method="post">
                <?php if (!empty($error)): ?>
                    <!-- [FIX - Auth Error] Styled error box instead of raw red text -->
                    <p style="color:#721c24; background:#f8d7da; border:1px solid #f5c6cb; border-radius:6px; padding:10px 14px; font-size:14px; margin-bottom:10px;">
                        <?php echo htmlspecialchars($error); ?>
                    </p>
                <?php endif; ?>
                <input type="email" placeholder="Email" name="email" id="mail" required>
                <input type="password" placeholder="Password" id="password" name="password" required>
                <a href="FORGOT_PASS.html">forgot password?</a>
                <button class="btn">Sign in</button>
            </form>
        </div>
    </div>
    <script src="https://unpkg.com/flickity@2/dist/flickity.pkgd.min.js"></script>
    <script>
        var elem = document.querySelector('.carousel');
        var flkty = new Flickity(elem, {
            cellAlign: 'center',
            contain: true,
            autoPlay: 3000,
            wrapAround: true,
            prevNextButtons: true,
            pageDots: true
        });
    </script>
</body>
</html>