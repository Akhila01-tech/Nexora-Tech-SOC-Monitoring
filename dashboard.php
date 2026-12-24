<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

include 'db.php';

$user_id = $_SESSION['user_id'];
$username = $_SESSION['username'];

/* Get user's activities */
$activities = $conn->query(
    "SELECT * FROM activities
     WHERE user_id='$user_id'
     ORDER BY created_at DESC
     LIMIT 10"
);

/* Get user's orders */
$orders = $conn->query(
    "SELECT * FROM orders
     WHERE user_id='$user_id'
     ORDER BY created_at DESC
     LIMIT 10"
);

/* Count user's orders */
$order_count = $conn->query(
    "SELECT COUNT(*) AS total FROM orders WHERE user_id='$user_id'"
)->fetch_assoc()['total'];

/* Get user's total spending */
$spending = $conn->query(
    "SELECT SUM(total) AS amount FROM orders
     WHERE user_id='$user_id' AND status != 'Cancelled'"
)->fetch_assoc()['amount'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>My Dashboard | NEXORA TECH</title>
<style>
*{margin:0;padding:0;box-sizing:border-box}
body{font-family:Arial,sans-serif;background:#080f1e;color:#f5f7fa}
nav{padding:20px 7%;display:flex;justify-content:space-between;align-items:center;border-bottom:1px solid #263750}
.logo{font-size:24px;font-weight:bold;color:#a3ff12}
nav a{color:#dce4ef;text-decoration:none;margin-left:20px}
nav a:hover{color:#a3ff12}
.container{max-width:1150px;margin:40px auto;padding:0 22px}
.welcome{margin-bottom:30px}
.welcome h1{font-size:32px;margin-bottom:10px}
.welcome p{color:#9eacc0}
.stats{display:grid;grid-template-columns:repeat(3,1fr);gap:20px;margin-bottom:28px}
.stat,.panel{background:#111d30;border:1px solid #263750;border-radius:13px;padding:23px}
.stat p{color:#9eacc0;font-size:14px}
.stat h2{color:#a3ff12;font-size:27px;margin-top:12px}
.panel{margin-bottom:25px}
.panel h2{font-size:21px;margin-bottom:20px}
table{width:100%;border-collapse:collapse;min-width:600px}
th,td{text-align:left;padding:14px;border-bottom:1px solid #263750}
th{color:#a3ff12}
td{color:#dce4ef;font-size:14px}
.table-wrap{overflow-x:auto}
.activity{padding:15px 0;border-bottom:1px solid #263750;color:#dce4ef}
.activity small{display:block;color:#8291a5;margin-top:7px}
.empty{color:#9eacc0;padding:15px 0}
.quick-links{display:flex;gap:12px;flex-wrap:wrap}
.quick-links a{padding:12px 18px;background:#203149;color:#fff;text-decoration:none;border-radius:8px}
.quick-links a:hover{background:#a3ff12;color:#101827}
footer{text-align:center;padding:25px;color:#78869a;margin-top:45px;border-top:1px solid #263750}
@media(max-width:700px){
 nav{padding:17px 5%}nav a{margin-left:9px;font-size:13px}
 .stats{grid-template-columns:1fr}
 .welcome h1{font-size:26px}
}
</style>
</head>
<body>

<nav>
    <div class="logo">NEXORA TECH</div>
    <div>
        <a href="index.php">Home</a>
        <a href="search.php">Products</a>
        <a href="cart.php">Cart</a>
        <a href="profile.php">Profile</a>
        <a href="logout.php">Logout</a>
    </div>
</nav>

<div class="container">

    <div class="welcome">
        <h1>Welcome, <?php echo htmlspecialchars($username); ?>!</h1>
        <p>Manage your account, orders and recent activities.</p>
    </div>

    <div class="stats">
        <div class="stat">
            <p>My Orders</p>
            <h2><?php echo $order_count; ?></h2>
        </div>
        <div class="stat">
            <p>Total Spending</p>
            <h2>₹<?php echo number_format((float)$spending, 2); ?></h2>
        </div>
        <div class="stat">
            <p>Account Type</p>
            <h2><?php echo htmlspecialchars($_SESSION['role']); ?></h2>
        </div>
    </div>

    <div class="panel">
        <h2>My Recent Orders</h2>
        <div class="table-wrap">
        <table>
            <tr>
                <th>Order ID</th>
                <th>Date</th>
                <th>Total</th>
                <th>Status</th>
            </tr>

            <?php if ($orders && $orders->num_rows > 0): ?>
                <?php while($order = $orders->fetch_assoc()): ?>
                <tr>
                    <td>#<?php echo $order['id']; ?></td>
                    <td><?php echo htmlspecialchars($order['created_at']); ?></td>
                    <td>₹<?php echo number_format($order['total'], 2); ?></td>
                    <td><?php echo htmlspecialchars($order['status']); ?></td>
                </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr><td colspan="4">You haven't placed any orders yet.</td></tr>
            <?php endif; ?>
        </table>
        </div>
    </div>

    <div class="panel">
        <h2>My Recent Activities</h2>

        <?php if ($activities && $activities->num_rows > 0): ?>
            <?php while($activity = $activities->fetch_assoc()): ?>
                <div class="activity">
                    <?php echo htmlspecialchars($activity['activity']); ?>
                    <small><?php echo htmlspecialchars($activity['created_at']); ?></small>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <p class="empty">No activities recorded yet.</p>
        <?php endif; ?>
    </div>

    <div class="panel">
        <h2>Quick Links</h2>
        <div class="quick-links">
            <a href="profile.php">My Profile</a>
            <a href="search.php">Explore Products</a>
            <a href="cart.php">Shopping Cart</a>
            <a href="comment.php">Leave a Comment</a>
        </div>
    </div>

</div>

<footer>© <?php echo date('Y'); ?> NEXORA TECH. All rights reserved.</footer>
</body>
</html>
