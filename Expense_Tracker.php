<?php
session_start();
// Guard: only logged-in users can access the expense tracker
if (!isset($_SESSION['user_id'])) {
    header("Location: Login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Expense Tracker</title>
    <link rel="stylesheet" href="navBar.css">
    <link rel="stylesheet" href="Expense_Tracker.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>

<body>
    <div>
        <h1 class="heading">Expense Tracker</h1>
    </div>
    <div id="navbar-placeholder"></div>

    <div class="intro">
        <p>Keeping track of your spending helps you avoid overspending and save smarter.
            <br> This simple tool lets you record your daily expenses and see how much you spend over time.
        </p>
    </div>

    <div class="form">
        <div class="head">
            <img src="img/Gemini_Generated_Image_y61heay61heay61h.png" width="450" height="700" alt="">
        </div>
        <form id="expenseForm">
            <p class="info">Enter Your Daily Expense Here</p>
            <h3>Please fill Required fields given by *</h3>
            <!-- [CHANGE 1] Removed Monthly Budget input field as per requirements -->
            <p>Enter Date*: <input type="date" name="date" id="date" required></p>
            <p>Item Name*: <input type="text" name="itemName" id="itemName" required placeholder="Snacks"> </p>
            <p>Amount*: <input type="number" name="amount" id="amount" required placeholder="$100"></p>
            <p>Category*: <select name="category" id="category" required>
                <option value="">---Select---</option>
                <option value="Food">Food & Drinks</option>
                <option value="Travel">Transport & Travel</option>
                <option value="Shopping">Shopping</option>
                <option value="Education">Education</option>
                <option value="Entertainment">Entertainment</option>
                <option value="Health">Health & Fitness</option>
                <option value="Mobile">Mobile & internet</option>
                <option value="Saving">Saving & Investments</option>
                <option value="Bills">Bills & Utilities</option>
                <option value="Other">Other Miscellaneous</option>
            </select></p>
            <button type="submit">Submit</button>
        </form>
    </div>
    
    <div class="table">
        <h2 class="text_of_expense">Your Expenses</h2>

        <!-- Chart filter: mode selector + dynamic date/month picker -->
        <div style="text-align:center; margin-bottom:15px; display:flex; justify-content:center; align-items:center; gap:12px; flex-wrap:wrap;">
            <label for="chartMode" style="font-size:18px; font-weight:bold;">View Chart By:</label>
            <!-- Mode selector: All / Daily / Monthly -->
            <select id="chartMode" style="font-size:16px; padding:6px 12px; border-radius:6px;">
                <option value="all" selected>All Expenses</option>
                <option value="daily">Daily (by Date)</option>
                <option value="monthly">Monthly (by Month)</option>
            </select>
            <!-- Dynamic picker: hidden by default, populated from real data -->
            <select id="chartPicker" style="font-size:16px; padding:6px 12px; border-radius:6px; display:none;">
            </select>
        </div>

        <div class="chart-container">
            <canvas id="expenseChart"></canvas>
        </div>
        <div id="expenseList"></div>
    </div>

    <!-- <div class="tExpense"> Today's Total Expense is: <span id="todayTotal">0</span></div> -->

    <div class="smartTips">
        <h1 class="Tips"> Smart Tips for Tracking Expenses</h1>
        <div class="mainBox">
            <div class="tipsBox">
                <p class="tips-text-head">Master Your Spending</p>
                <p class="tips-text">One of the best smart money moves is to decide to master your money instead of letting your money master you. Tracking your daily or monthly spending allows you to take control of your finances and inject financial autonomy into your life.</p>
            </div>
            <div class="tipsBox">
                <p class="tips-text-head">Retiring Early</p>
                <p class="tips-text">No one wants to work forever. With an acute understanding of where your money is going, you can start saving for an early retirement. This retirement savings strategy can help you travel more, change careers, and let you live the life you want.</p>
            </div>
            <div class="tipsBox">
                <p class="tips-text-head">ONE RULE FOR CONTROL SPENDING MONEY</p>
                <div class="tipSubBox"><p>Money Spent <= Money Earned</p></div>
            </div>
            <div class="tipsBox">
                <p class="tips-text-head">Start early</p>
                <p class="tips-text">Any good financial investor knows the value of compounding. Start saving and investing early, and it will cultivate a sense of order, discipline, and forethought while also snowballing your small investments into a significant sum.</p>
            </div>
        </div>
    </div>
    
    <script src="nav2.js"></script>
    <script src="expense_tracker.js"></script>
</body>

</html>