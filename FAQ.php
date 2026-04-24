<?php
session_start();
if (!isset($_SESSION['user_id'])) { header("Location: Login.php"); exit; }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FAQ</title>
      <link rel="stylesheet" href="navBar.css">
    <link rel="stylesheet" href="faq.css"> <!-- Fixed: was FAQ.css, actual file is faq.css -->
</head>

<body>
  <div class="heading">
    <div class="company-heading">
    <h2>Company name</h2>
    </div>
      </div>
        <div id="navbar-placeholder"></div>
    <div class="heading-faq">
      <p>Frequently Asked Questions</p>
    </div>

    <div class="question">
      <p class="bold">  1. What is investing? </p>
      <p class="ans">
        Investing means putting your money into something — like stocks, mutual funds, or real estate — with the goal of
        growing it over time. Unlike saving, investing involves risk, but it can give better returns in the long run.
      </p>
    </div>
    
    <div class="question">
      <p class="bold">  2. Is investing risky?</p>
      <p class="ans">
        Yes, all investments carry some level of risk. The value of investments can go up or down. But you can reduce
        risk by:
        <br>
        Investing for the long term
        <br>
        

        Diversifying (not putting all money in one place)
        <br>
        Understanding what you're investing in

      
     </div>
    <div class="question">
        <p class="bold">
      3. What is the best age to start investing?
    </p>
    
    <p class="ans">
       The earlier, the better! Thanks to compound interest, even small amounts invested early can grow a lot over time. You don't need to be rich or old — even students can start investing ₹100-D₹500 monthly via SIPs or digital apps.
    </p>
    </div>

    <div class="question">
        <p class="bold">
       4. Are digital payments safe to use?
    </p>
    <p class="ans">
       Yes — if you follow safety tips. Use trusted apps, don't share your PIN or OTP, avoid clicking unknown links, and always double-check merchant names before paying.
    </p>
    </div>

    <div class="question">
      <p class="bold"> 5.  What is financial literacy and why is it important?
    </p>
    <p class="ans">
       Financial literacy is the ability to understand and manage money wisely — including budgeting, saving, investing, and avoiding debt. It helps you make better decisions and stay financially healthy.
    </p>
    </div>

    <div class="question">
        <p class="bold">
       7.  Why is budgeting important even if I don't earn much?
    </p>
    <p class="ans">
       Budgeting helps you stay in control of your money, avoid unnecessary debt, and start saving early. Even ₹100 managed wisely is better than ₹1000 wasted unknowingly.
    </p>
    </div>

    <div class="question">
        <p class="bold">
       8.  How often should I review my expenses or budget?
    </p>
    <p class="ans">
      At least once a week. Set 5-10 minutes every Sunday to review what you spent, how much you saved, and where you can improve.

    </p>
    </div>

    <div class="question">
        <p class="bold">
       9.What is compound interest and why is it powerful?
    </p>
    <p class="ans">
     Compound interest means you earn interest on your interest too. Over time, your money grows faster. The earlier you start investing, the more compound growth you enjoy.
<br>
Example: ₹1,000 invested monthly for 5 years at 10% annual return = ~₹78,000
For 10 years? = ~₹2 lakh!
    </p>
    </div>
             <script src="nav2.js"></script>
    <script>
    // Toggle FAQ answer visibility
    document.querySelectorAll('.question').forEach(item => {
      item.addEventListener('click', () => {
        item.classList.toggle('open');
      });
    });
  </script>

</body>
</html>