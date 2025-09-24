<?php
session_start();
require_once 'db_connect.php';

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email    = trim($_POST['email']);
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT id, fullname, password FROM users WHERE email=?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $row = $result->fetch_assoc();
        if (password_verify($password, $row['password'])) {

            // ---- Start PHP session ----
            $_SESSION['user_id']  = $row['id'];
            $_SESSION['fullname'] = $row['fullname'];
            $_SESSION['login_time'] = date("Y-m-d H:i:s");

            // ---- Insert into user_sessions ----
            $insert = $conn->prepare(
                "INSERT INTO user_sessions (user_id, login_time) VALUES (?, ?)"
            );
            $insert->bind_param("is", $row['id'], $_SESSION['login_time']);
            $insert->execute();

            // Save this session row’s ID so we can update later
            $_SESSION['session_row_id'] = $conn->insert_id;

            header("Location: dashboard.php");
            exit;
        }
    }
    $error = "Invalid email or password.";
}
?>
<!-- your existing HTML form stays same -->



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
                    <p>The number one problem in today's generation and economy is the lack of <b>financial
                            literacy.</b>
                        <br> -Alan Greenspan
                    </p>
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
            <p>Don't have an account? <a href="signUp.html">Sign up</a></a></p>
        </div>
        <div class="content">
            <form action="" id="form" method="post">

                <input type="email" placeholder="Email" name="email" id="mail" required>

                <input type="password" placeholder="Password" id="password" name="password" required>

                <a href="FORGOT_PASS.html">forgot password?</a>

                <button class="btn" >Sign in</button>
            </form>

        </div>
    </div>
    <script src="https://unpkg.com/flickity@2/dist/flickity.pkgd.min.js"></script>
    <script src="Login.js"></script>
    <script>
        var elem = document.querySelector('.carousel');
        var flkty = new Flickity(elem, {
            cellAlign: 'center',
            contain: true,
            autoPlay: 3000,
            wrapAround: true,
            prevNextButtons: true,  // ✅ Hides the left/right arrows
            pageDots: true          // (Optional) Hides bottom dots
        });
    </script>
</body>

</html>