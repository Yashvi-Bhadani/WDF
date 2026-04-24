<?php
session_start();
if (!isset($_SESSION['user_id'])) { header("Location: Login.php"); exit; }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contect Us</title>
    <link rel="stylesheet" href="Contact_Us.css">
     <link rel="stylesheet" href="navBar.css">
</head>
<body>
    <div class="heading">
        <h1>Contact Us</h1>
    </div>
      <div id="navbar-placeholder"></div>
    <div class="contactInfo">
        <h3 class="text">Contact Info</h3>
        <div class="phone">
            <p class="info">PHONE</p>
            <p> (123)45-4789</p></div>
        <div class="info">
            <p class="contact">EMAIL</p>
            <p>info@FinancialLiteracy.com</p>
        </div>
        <div class="info">
            <p class="contact">ADDRESS</p>
            <p>5550 Tech hub,sector-5,gandhinagar </p>
        </div>

        
    </div>

    <div class="contactUsForm">
        <h3 class="text">Contact Us</h3>
        <form id="form" action="" method="post">
           <input  type="name" name="FUll Name" id="Name" rows="3" cols="80%" required placeholder="Full Name">
                    
           <input type="email" name="Email" id="mail" rows="3" cols="80%" required placeholder="Email Address">
           <br>
           <textarea name="Sub" id="Sub" rows="3" cols="80%" required placeholder="Subject"></textarea>
           <br>
           <textarea name="Msg" id="Msg" rows="10" cols="80%" required placeholder="Message"></textarea>
           <button class="btn">Submit</button>
        </form>
    </div>

    <div class="Services">
        <h3 class="text">Our Services</h3>
        <p class="serv">Interest Calculator</p>
        <p class="serv">Digital Payment</p>
        <p class="serv">Track Your Expense</p>
        <p class="serv">Wealth Managment</p>
    </div>
           <script src="nav2.js"></script>
           <script src="Contact_Us.js"></script>
</body>
</html>