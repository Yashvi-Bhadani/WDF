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
               <?php
              echo "<pre>Request Method: ".htmlspecialchars($_SERVER['REQUEST_METHOD'])."</pre>";
              echo "<pre>POST Data: ".print_r($_POST, true)."</pre>";
              if($_SERVER['REQUEST_METHOD']=='POST'){
                $name=$_POST['Name'];
                $pass=$_POST['password'];
                $email=filter_var($_POST['mail'],FILTER_SANITIZE_EMAIL);
                $mobileNo=$_POST['MobileNO'];
                $type=$_POST['type'];


                if(!$email){
                    die("Email is invalid");
                }
                //line for text

                $dataline="Name: ".$name.", Email: ".$email.", Password: ".$pass.", Mobile Number: ".$mobileNo.", Login as: ".$type."\n";
            //create file
                $File='SignupData.txt';
                if(file_put_contents($File,$dataline,FILE_APPEND | LOCK_EX)!== false){
                    echo "Data recorded successfully<br>";
                    echo "<a href='Login.html'>Click here to Login</a>";
                }
                else{
                    echo "There is some error";
                }

              }
              else{
                echo "server not started";
              }

?>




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
            <p>Already have an account? <a href="Login.html">Sign in</a></p>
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