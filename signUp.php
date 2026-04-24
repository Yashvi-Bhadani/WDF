<?php
// ===== Database Connection =====
$servername = "localhost";
$username   = "root";
$password   = "";
$dbname     = "adminpanel";
// $servername = "sql204.infinityfree.com";
// $username   = "if0_40114674";
// $password   = "RtgYkVHPToWEBRd";
// $dbname     = "if0_40114674_adminpanel";

$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// ===== Check if form is submitted =====
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['form_submitted'])) {

    // Collect & sanitize input
    $name     = trim($_POST['Name']);
    $email    = trim($_POST['mail']);
    $pass1    = $_POST['password'];
    $pass2    = $_POST['password2'];
    $mobile   = trim($_POST['MobileNO']);
    $type     = $_POST['type'];

    // Validation
    if ($pass1 !== $pass2) {
        die("Passwords do not match!");
    }

    // Hash password for security
    $hashedPassword = password_hash($pass1, PASSWORD_BCRYPT);

    // Prepare & execute SQL safely
    $stmt = $conn->prepare(
        "INSERT INTO users (fullname, email, password, mobile, user_type)
         VALUES (?, ?, ?, ?, ?)"
    );
    $stmt->bind_param("sssis", $name, $email, $hashedPassword, $mobile, $type);

    if ($stmt->execute()) {
         header("Location: Login.php");
       
    } else{
         echo "Error: " . $stmt->error;
       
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
    <title>Registration</title>
    <link rel="stylesheet" href="https://unpkg.com/flickity@2/dist/flickity.min.css">
    <link rel="stylesheet" href="signUp.css">
    <!-- <link rel="stylesheet" href="register.svg"> -->
</head>

<body>
    <div class="form">
        <div class="content">
            <!-- use method=post when backend attached -->
             

            <form action="signUp.php" method="post">
                <!-- <h2>Sign up</h2> -->
                <h4>Please fill Required fields given by *</h4>
                <p>Full Name</p>
                <input type="name" name="Name" id="Name" placeholder="First Middel Last" required>
                <p>Email*</p> <input type="email" name="mail" id="mail" placeholder="Email" required>
                <p>Password* </p>
                <input type="password" name="password" id="password" placeholder="Password" required>
                <p class="strength"></p>
                <p>Re-enter Password* </p> <input type="password" name="password2" id="password2" placeholder="Password"
                    required>
                <p class="isEqual"></p>

                <p>Mobile Number*</p> <input type="number" name="MobileNO" id="MobileNo" placeholder="Mobile Number"
                    required>
                <p>Select 
                    <select name="type" id="type" required>
                        <option value="">Select</option>
                        <option value="User">User</option>
                        <option value="Admin">Admin</option>
                    </select>
                </p>
                <input type="hidden" name="form_submitted" value="1">
                <button type="submit" class="btn">Submit</button>
            </form>
        </div>
        <div class="side">
            <div class="carousel" id="carousel">

                <div class="carousel-cell"> <p>“People have got to learn: if they don’t have cookies in the cookie jar, they
                    can’t eat cookies.”  <br><b> – Suze Orman</b></p>

                </div>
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
            <p>Already have an account? <a href="Login.php">Sign in</a></p>
        </div>
        
    </div>
    
    <script src="https://unpkg.com/flickity@2/dist/flickity.pkgd.min.js"></script>
    <script src="signUp.js"></script>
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