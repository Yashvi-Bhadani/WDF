<?php
session_start();
require_once 'db_connect.php';

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    // Check if email exists
    $stmt = $conn->prepare("SELECT id, fullname, password, user_type FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $row = $result->fetch_assoc();
        if (password_verify($password, $row['password'])) {
            // Correct password → start session
            $_SESSION['user_id'] = $row['id'];
            $_SESSION['fullname'] = $row['fullname'];
            $_SESSION['user_type'] = $row['user_type']; // Store user type in session

            // --- FIX: Insert into user_sessions table with email ---
            $stmt_session = $conn->prepare("INSERT INTO user_sessions (user_email, login_time) VALUES (?, NOW())");
            $stmt_session->bind_param("s", $email);
            $stmt_session->execute();
            $stmt_session->close();
            // --- END FIX ---

            // --- FIX: Conditional redirection based on user type ---
            if ($row['user_type'] === 'Admin') {
                header("Location: admin/admin_dashboard.php");
            } else {
                header("Location: home.html");
            }
            exit;
            // --- END FIX ---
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
                    <p style="color: red;"><?php echo $error; ?></p>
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