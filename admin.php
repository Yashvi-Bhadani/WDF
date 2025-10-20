<?php
session_start();

// ===== DB Connection =====
$servername = "sql204.infinityfree.com";
$username   = "if0_40114674";
$password   = "RtgYkVHPToWEBRd";
$dbname     = "if0_40114674_adminpanel";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// ===== Queries (now with session variable) =====
$totalUsers = $conn->query("SELECT COUNT(*) AS c FROM users")->fetch_assoc()['c'] ?? 0;

// ... other queries as before ...

// Use the logged-in user's name in the greeting
$userName = $_SESSION['name'];

?>

<!DOCTYPE html>
<html lang="en">
<head>
</head>
<body>
    <div class="sideBar">
        <h1>Admin Panel</h1>
        </div>

    <div class="main-content" id="Dashboard">
        <h1>Welcome <?php echo htmlspecialchars($userName); ?></h1>
        </div>
</body>
</html>

<?php $conn->close(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Panel</title>
<link rel="stylesheet" href="adminPanel.css">
</head>
<body>
    <div class="sideBar">
        <h1>Admin Panel</h1>
        <a href="#Dashboard">Dashboard</a>
        <a href="#mUser">Manage User</a>
        <a href="#mContent">Manage Content</a>
        <a href="#eFAQs">Edit FAQs</a>
        <a href="#contactMSG">Contact Messages</a>
        <a href="#editAdmin">Edit Admin</a>
        <a href="logout.php">Log out</a>
    </div>

    <div class="main-content" id="Dashboard">
        <h1>Welcome Admin</h1>
        <div class="card">
            <div class="info">
                <p>Total Users</p>
                <p><?php echo $totalUsers; ?></p>
            </div>
            <div class="info">
                 <p>Total Events</p>
                 <p><?php echo $totalEvents; ?></p>
            </div>
            <div class="info">
                 <p>New Messages (24h)</p>
                 <p><?php echo $newMessages; ?></p>
            </div>
            <div class="info">
                 <p>Last Login</p>
                 <p><?php echo $lastLogin; ?></p>
            </div>
        </div>

        <h2 style="margin-top:30px;">Latest 5 Events</h2>
        <ul>
            <?php while($row = $latestEvents->fetch_assoc()): ?>
                <li>
                    <?php echo htmlspecialchars($row['title']); ?> –
                    <?php echo htmlspecialchars($row['event_date']); ?>
                </li>
            <?php endwhile; ?>
        </ul>
    </div>
</body>
</html>
<?php $conn->close(); ?>
