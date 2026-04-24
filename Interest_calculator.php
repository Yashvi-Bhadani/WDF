<?php
session_start();
if (!isset($_SESSION['user_id'])) { header("Location: Login.php"); exit; }
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Interest Calculator</title>
     <link rel="stylesheet" href="navBar.css">
    <link rel="stylesheet" href="Interest_calculator.css">
</head>
 
<body>
    <div >
        <h1 class="heading">Interest Calculator</h1>
    </div>
     <div id="navbar-placeholder"></div>
    <div class="intro-box">
        <p>
            Interest is the extra money earned or paid when you invest or borrow money. It’s what makes your savings
            grow in the bank or increases your loan repayment over time. Understanding interest helps you make smart
            financial decisions — whether it’s for saving, investing, or borrowing.
        </p>
    </div>
    <h3 class="type-of-interest"> Type of Interest</h3>
    <div class="smallInfo">

        <div class="interest">
            <h3>Simple Interest(SI)</h3>
            <p>Earned only on the original principal amount</p>
            <h4>SI = (P × R × T) / 100</h4>

        </div>
        <div class="interest">
            <h3> Compound Interest (CI) </h3>
            <p> Earned on principal plus past interest </p>
            <h4>CI = P(1 + R/100)^T – P
            </h4>

        </div>

    </div>
    <div class="interestEx">
        <h3> Example:</h3>
        <p>If you invest ₹10,000 at 10% for 2 years:</p>
        <p> <strong> SI: </strong> ₹2000</p>
        <p> <strong> CI: </strong> ₹2100 (because it earns on interest too)</p>
    </div>

    <div class="calculator">
        <h3> Interest Calculator </h3>
        <form action="">
            <p class="inputP">Principle Amount(P): <input required type="number" placeholder="100" id="principal"> </p>
            <p class="inputP"> Rate of Interest(R): <input required type="number" placeholder="2%" id="rate"></p>
            <p class="inputP"> Time(in Years): <input required type="number" name="time" id="time" placeholder="2" id="time"></p>
            <div class="radioType">
                <p>Type [Simple/Compound] :</p>
                <p> <input type="radio" name="calculator" id="simple" value="simple">Simple Interest</p>
                <p><input type="radio" name="calculator" id="Compound" value="Compound">Compound Interest</p>
            </div>
            <div class="frequency">
                 <p>Period Unit:</p>
                <select name="freq" id="freq-for-comp-cal">
                <option value="">Select</option>
                <option value="1">Years</option>
                <option value="4">Quaters</option>
                <option value="12">Months</option>
                <option value="52">Weeks</option>
                <option value="356">Days</option>
                </select>   
            </div>

            </p>

            <button class="btn">Submit</button>
            <div class="output">
                <p class="value"> Inerest Earned: <span id="interest-result">--</span></p>
                <p class="value"> Total Value: <span id="total-result">--</span> </p>
            </div>
        </form>
    </div>



    <div class="chart">

    </div>

    <div class="Fact">
        <h2>
            Albert Einstein once said:
        </h2>
       
    </div>
     <div class="quote">
            <p>
                “Compound interest is the 8th wonder of the world. He who understands it, earns it. <br> He who doesn't, pays
                it.”
            </p>
        </div>
              <script src="nav2.js"></script>
         <script src="Interest_calculator.js"></script>
  
</body>

</html>