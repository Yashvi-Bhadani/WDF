<?php
session_start();
if (!isset($_SESSION['user_id'])) { header("Location: Login.php"); exit; }
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Digital Payments</title>
   <link rel="stylesheet" href="navBar.css">
    <link rel="stylesheet" href="Digital_Payment.css">
</head>

<body>
    <h1 class="heading">Digital Payments</h1>
      <div id="navbar-placeholder"></div>
    <div class="intro">
        <p>
            What is a Digital Payment?
        </p>
    </div>
    <div class="text">
        <p>
            A digital payment is any payment made through a digital or online mode, without physical cash. It includes
            mobile apps, UPI, wallets, bank transfers, etc. <br>

        </p>
        <p class="ex"> Examples:</p>
        <ul>

            <li>
                <svg class="gpay" xmlns="http://www.w3.org/2000/svg" x="0px" y="0px" width="100" height="100"
                    viewBox="0 0 48 48">
                    <path fill="#ed5748"
                        d="M42.858,11.975c-4.546-2.624-10.359-1.065-12.985,3.481L23.25,26.927	c-1.916,3.312,0.551,4.47,3.301,6.119l6.372,3.678c2.158,1.245,4.914,0.506,6.158-1.649l6.807-11.789	C48.176,19.325,46.819,14.262,42.858,11.975z">
                    </path>
                    <path fill="#fcc60e"
                        d="M35.365,16.723l-6.372-3.678c-3.517-1.953-5.509-2.082-6.954,0.214l-9.398,16.275	c-2.624,4.543-1.062,10.353,3.481,12.971c3.961,2.287,9.024,0.93,11.311-3.031l9.578-16.59	C38.261,20.727,37.523,17.968,35.365,16.723z">
                    </path>
                    <path fill="#48b564"
                        d="M36.591,8.356l-4.476-2.585c-4.95-2.857-11.28-1.163-14.137,3.787L9.457,24.317	c-1.259,2.177-0.511,4.964,1.666,6.22l5.012,2.894c2.475,1.43,5.639,0.582,7.069-1.894l9.735-16.86	c2.017-3.492,6.481-4.689,9.974-2.672L36.591,8.356z">
                    </path>
                    <path fill="#2c85eb"
                        d="M19.189,13.781l-4.838-2.787c-2.158-1.242-4.914-0.506-6.158,1.646l-5.804,10.03	c-2.857,4.936-1.163,11.252,3.787,14.101l3.683,2.121l4.467,2.573l1.939,1.115c-3.442-2.304-4.535-6.92-2.43-10.555l1.503-2.596	l5.504-9.51C22.083,17.774,21.344,15.023,19.189,13.781z">
                    </path>
                </svg>
                Paying for coffee using Google Pay
            </li>
            <li>
                <svg class="gpay" xmlns="http://www.w3.org/2000/svg" x="0px" y="0px" width="100" height="100"
                    viewBox="0 0 48 48">
                    <path fill="#1565C0"
                        d="M18.7,13.767l0.005,0.002C18.809,13.326,19.187,13,19.66,13h13.472c0.017,0,0.034-0.007,0.051-0.006C32.896,8.215,28.887,6,25.35,6H11.878c-0.474,0-0.852,0.335-0.955,0.777l-0.005-0.002L5.029,33.813l0.013,0.001c-0.014,0.064-0.039,0.125-0.039,0.194c0,0.553,0.447,0.991,1,0.991h8.071L18.7,13.767z">
                    </path>
                    <path fill="#039BE5"
                        d="M33.183,12.994c0.053,0.876-0.005,1.829-0.229,2.882c-1.281,5.995-5.912,9.115-11.635,9.115c0,0-3.47,0-4.313,0c-0.521,0-0.767,0.306-0.88,0.54l-1.74,8.049l-0.305,1.429h-0.006l-1.263,5.796l0.013,0.001c-0.014,0.064-0.039,0.125-0.039,0.194c0,0.553,0.447,1,1,1h7.333l0.013-0.01c0.472-0.007,0.847-0.344,0.945-0.788l0.018-0.015l1.812-8.416c0,0,0.126-0.803,0.97-0.803s4.178,0,4.178,0c5.723,0,10.401-3.106,11.683-9.102C42.18,16.106,37.358,13.019,33.183,12.994z">
                    </path>
                    <path fill="#283593"
                        d="M19.66,13c-0.474,0-0.852,0.326-0.955,0.769L18.7,13.767l-2.575,11.765c0.113-0.234,0.359-0.54,0.88-0.54c0.844,0,4.235,0,4.235,0c5.723,0,10.432-3.12,11.713-9.115c0.225-1.053,0.282-2.006,0.229-2.882C33.166,12.993,33.148,13,33.132,13H19.66z">
                    </path>
                </svg>
                Sending money to a friend via PayPal
            </li>
            <li>
                <img class="gpay" width="50" height="50" src="https://img.icons8.com/ios-filled/50/bank-cards--v1.png"
                    alt="bank-cards--v1" />
                Tapping a contactless card in the UK
            </li>
        </ul>

    </div>

    <div class="paymentsMethod">

        <p class="pMethods">
            🌐 Popular Digital Payment Methods Around the World
        </p>
        <table class="methodTable">

            <tr>

                <th>Methods</th>
                <th>Example(Apps/Services)</th>
                <th>Regions Popular In</th>
            </tr>
            <tr>
                <td>Mobile Wallets</td>
                <td>Apple Pay, Google Pay, Samsung Pay</td>
                <td>USA, Europe, Japan</td>
            </tr>
            <tr>
                <td>UPI / Instant Bank Pay</td>
                <td>PhonePe, Paytm, GPay</td>
                <td>India, Singapore (PayNow), Brazil (PIX)</td>
            </tr>

            <tr>
                <td>
                    QR Code Payments
                </td>
                <td>Alipay, WeChat Pay </td>
                <td>China, Southeast Asia </td>
            </tr>

            <tr>
                <td>P2P Apps</td>
                <td>Venmo, Zelle, Cash App </td>
                <td>USA </td>
            </tr>

            <tr>
                <td>P2P Apple</td>
                <td>Venmo, Zelle, Cash App </td>
                <td>USA</td>
            </tr>

            <tr>
                <td>Buy Now, Pay Later (BNPL)</td>
                <td>Klarna, Afterpay, Affirm</td>
                <td>Australia, Europe, USA</td>
            </tr>
            <tr>
                <td>Cryptocurrency Bitcoin, Ethereum, USDT Global (experimental/advanced) </td>
                <td> Bitcoin, Ethereum, USDT Global </td>
                <td> Global (experimental/advanced) </td>
            </tr>
            <tr>
                <td>Contactless Cards </td>
                <td>Visa, Mastercard, Amex </td>
                <td>UK, Canada, Australia</td>
            </tr>

        </table>

    </div>

    <div class="benifits">
        <p class="headBeni"> 💡 Benefits of Digital Payments </p>
        <ul>

            <li>🕒 Instant transactions</li>

            <li>
                📲 Easy to use on phones, watches, or browsers
            </li>
            <li>
                📊 Trackable and paperless
            </li>
            <li>
                🔒 Often more secure than cash (if used carefully)
            </li>
            <li>
                🌱 Eco-friendly (less need for printed bills or coins)
            </li>

        </ul>

    </div>

    <div class="safety">
        <p class="sTips"> ⚠️ Digital Payment Safety Tips (For Everyone)</p>

        <div class="h">✅ DO</div>
       
            <ul>
                <li>
                    Use strong passwords and 2-factor authentication
                </li>
                <li>
                    Only use secure, trusted apps
                </li>
                <li>
                    Keep your device’s software updated
                </li>
            </ul>
       


        <p class="dh">🚫 DON'T </p>
        <div class="dont">
            <ul>
                <li>
                    Share OTPs, PINs, or banking passwords
                </li>
                <li>
                    Use public Wi-Fi for financial transactions
                </li>
                <li>
                    Click on suspicious links or scan random QR codes
                </li>
            </ul>
        </div>
    </div>

    <div class="globleFunFacts">

        <p class="DYK"> 🌍 Did You Know? (Global Fun Facts) </p>
        <p class="facts">

        <ul>

            <li>
                🇨🇳 China is nearly cashless — over 80% of daily payments happen via QR codes using Alipay or WeChat
                Pay.
            </li>
            <li>
                🇧🇷 Brazil's PIX system allows instant free bank transfers 24/7.
            </li>
            <li>
                🇸🇪 Sweden plans to go 100% cashless by 2030.
            </li>
            <li>
                🇳🇱 The Netherlands has more card and contactless payments than cash ones — even at local markets!
            </li>
            <li>
                🪙 El Salvador became the first country to accept Bitcoin as legal currency.
            </li>

        </ul>
        </p>

    </div>

      <script src="nav2.js"></script>


</body>

</html>