<?php
session_start();
if (!isset($_SESSION['user_id'])) { header("Location: Login.php"); exit; }
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us</title>
     <link rel="stylesheet" href="navBar.css">
    <link rel="stylesheet" href="About_Us.css">
</head>

<body>
    <div class="heading">
        <h3>
            👋 About Website name
        </h3>
         <div id="navbar-placeholder"></div>
    </div>
    <div class="About">
        <p>
            Welcome to our Financial Literacy website — a space created to help you understand money better, make
            smarter decisions, and feel<br> confident about your financial future.

            We believe financial education should be for everyone, not just experts or adults. <br>That's why our
            contentis written in simple language, supported by real-life examples and interactive tools.
        </p>
    </div>
    <div class="mission">
        <h2>🎯 Our Mission</h2>
        Our mission is to make financial concepts clear, practical, and easy to apply in everyday life. Whether it's
        tracking expenses, understanding credit,<br> or planning savings — we're here to guide you every step of the
        way.
    </div>

    <div class="make_learn">
        <h2>💡 What Makes Us Different</h2>
        <p>
            ✅ Content explained in clear and relatable terms
        </p>
        <p>
            ✅ Visual tools like calculators and charts
        </p>
        <p>
            ✅ Topics that go beyond just theory — real actions you can tak
        </p>
        <p>
            ✅ Designed for students, first earners, and anyone curious about money
        </p>
    </div>

    <div class="make_learn">
        <h2>📚 What You'll Learn Here</h2>
        <p>
            How to budget your money without stress
        </p>
        <p>
            Smart ways to save and invest early
        </p>
        <p>
            Understanding loans, interest, credit and how to manage debt
        </p>
        <p>
            Using digital tools to handle money efficiently and safely
        </p>
        <p>
            Learning about freelancing, earning online, and student benefits
        </p>
    </div>

    <div class="meetOurTeam">
        <h2> 👤 Meet the Team
        </h2>
        <div class="box">
            <div class="info">Yashvi Bhadani
            <p class="resignation">2nd Year Student at Charusat</p>
            <p class="skills">Good public speaker, CEO and Founder of WEBSite NAME. </p>
            </div>

            <div class="info">
                Hitesh Sir
          
            <p class="resignation"> professior at Charusat.</p>
            <p class="skills">Web development course Spacialist,good Teaching Skills.</p>
              </div>

        </div>
    </div>
          <script src="nav2.js"></script>
</body>

</html>