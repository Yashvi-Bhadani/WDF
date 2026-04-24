<?php
session_start();
if (!isset($_SESSION['user_id'])) { header("Location: Login.php"); exit; }
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Investment Terms Glossary</title>
      <link rel="stylesheet" href="navBar.css">
    <link rel="stylesheet" href="investmentTerm.css">
</head>

<body>
    <div class="heading">Investment Terms </div>
     <div id="navbar-placeholder"></div>
    <div class="intro">
      
        <p>
            Investing doesn’t have to be scary or confusing. Before you start putting your money into mutual funds,
            stocks, or crypto, it’s important to understand a few basic terms. This glossary will help you build
            confidence and avoid common mistakes.</p>
    </div>
    <div class="iTerms"><p>Top 10 Investment Terms</p></div>
    <div class="glossary">
        
        <div class="card">
            <h3>📈 Investment</h3>
            <p>Putting money into something with the hope it grows over time</p>
            <img class="img" src="img/investment.png"  alt="">
        </div>
        <div class="card">
            <h3>💰 Return</h3>
            <p>The money you earn from your investment.</p>
            <img class="img" src="img/return-of-investment.png"  alt="">
        </div>
        <div class="card">
            <h3>Stocks / Shares</h3>
            <p>A small piece of a company you can own</p>
            <img class="img" src="img/stock-market.png"  alt="">
        </div>
        <div class="card">
            <h3>Mutual Fund</h3>
            <p>A group investment managed by experts</p>
            <img class="img" src="img/mutual-fund.png"  alt="">
        </div>
        <div class="card">
            <h3>SIP (Systematic Investment Plan)</h3>
            <p>Monthly investment in mutual funds</p>
            <img class="img" src="img/systematic-investment-plan-sip-slide2.png" style="border-radius: 50%;"  alt="">
        </div>
        <div class="card">
            <h3>FD (Fixed Deposit)</h3>
            <p>Bank savings that earn fixed interest</p>
            <img class="img" src="img/fd4.png" width="200" height="150" alt="">
        </div>
        <div class="card">
            <h3>Diversification</h3>
            <p>Spreading money across different types of investments</p>
            <img class="img" src="img/investment-diversification-icon.webp"  alt="">
        </div>
        <div class="card">
            <h3>Compound Interest</h3>
            <p>Earning interest on interest — your money grows faster</p>
            <img class="img" src="img/compound-interest.png"  alt="">
        </div>
        <div class="card">
            <h3>Inflation</h3>
            <p>The rise in prices over time — reduces money's value</p>
            <img class="img" src="img/inflation.png"  alt="">
        </div>
      
        
    </div>
      <div class="card-Example">
            <h3> Example:</h3>
            <p>If you invest ₹1000 in a SIP every month for 3 years and earn 10% return annually, your money could grow
                to over ₹40,000!</p>
        </div>
<div class="end">
    <div class="knowThisTerm">
        <h2> Why Knowing These Terms Matters</h2>
        <ul>
            <li>Helps you make smarter financial choices.</li>
            <li>Avoids confusion when reading bank/investment apps.</li>
            <li>Builds long-term habits of saving and growing money.</li>
            <li>Helps you ask the right questions before investing.</li>
             </div>
        </ul>
        <div class="knowThisTerm">
               <h2> Beginner's Mistakes</h2>
            <ul>
                  <li>Confusing saving with investing.</li>
                  <li>Confusing saving with investing.</li>
                  <li>Not checking risk levels.</li>
                  <li>Putting all money in one place (no diversification).</li>
            </ul>
        </div>
        </div>
      <script src="nav2.js"></script>

</body>

</html>