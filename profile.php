<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

include 'db.php';

$user_id = $_SESSION['user_id'];
$message = '';

/* Update profile */
if (isset($_POST['update_profile'])) {
    $username = $_POST['username'];
    $email = $_POST['email'];

    // Intentionally simple update query for local lab practice
    $sql = "UPDATE users
            SET username='$username', email='$email'
            WHERE id='$user_id'";

    if ($conn->query($sql)) {
        $_SESSION['username'] = $username;
        $_SESSION['email'] = $email;
        $message = "Profile updated successfully.";
    } else {
        $message = "Unable to update profile.";
    }
}

/* Get current user */
$result = $conn->query(
    "SELECT id, username, email, role
     FROM users WHERE id='$user_id'"
);

$user = $result->fetch_assoc();

/* User's order count */
$order_count = $conn->query(
    "SELECT COUNT(*) AS total FROM orders WHERE user_id='$user_id'"
)->fetch_assoc()['total'];

/* User's activities count */
$activity_count = $conn->query(
    "SELECT COUNT(*) AS total FROM activities WHERE user_id='$user_id'"
)->fetch_assoc()['total'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>My Profile | NEXORA TECH</title>
<style>
*{margin:0;padding:0;box-sizing:border-box}
body{font-family:Arial,sans-serif;background:#080f1e;color:#f5f7fa}
nav{padding:21px 8%;display:flex;justify-content:space-between;align-items:center;border-bottom:1px solid #263750}
.logo{font-size:24px;font-weight:bold;color:#a3ff12}
nav a{color:#dce4ef;text-decoration:none;margin-left:20px}
nav a:hover{color:#a3ff12}
.container{max-width:1000px;margin:45px auto;padding:0 22px}
.heading{margin-bottom:28px}
.heading h1{font-size:32px;margin-bottom:10px}
.heading p{color:#9eacc0}
.profile-layout{display:grid;grid-template-columns:300px 1fr;gap:22px}
.card{background:#111d30;border:1px solid #263750;border-radius:14px;padding:25px}
.avatar{
    width:85px;height:85px;border-radius:50%;background:#a3ff12;
    color:#101827;display:flex;align-items:center;justify-content:center;
    font-size:34px;font-weight:bold;margin-bottom:18px
}
.username{font-size:22px;margin-bottom:7px}
.role{color:#a3ff12;font-size:13px}
.details{margin-top:25px}
.detail{padding:15px 0;border-bottom:1px solid #263750}
.detail span{display:block;color:#8291a5;font-size:13px;margin-bottom:7px}
.detail strong{overflow-wrap:anywhere}
.stats{display:grid;grid-template-columns:1fr 1fr;gap:13px;margin-top:20px}
.stat{background:#17253a;border-radius:9px;padding:15px}
.stat p{color:#9eacc0;font-size:13px}
.stat h2{color:#a3ff12;margin-top:8px;font-size:24px}
h2.section-title{font-size:21px;margin-bottom:20px}
label{display:block;color:#dce4ef;margin:17px 0 8px;font-size:14px}
input{width:100%;padding:14px;background:#0a1425;border:1px solid #34465f;border-radius:8px;color:white;font-size:15px}
input:focus{outline:none;border-color:#a3ff12}
button{margin-top:23px;padding:14px 22px;background:#a3ff12;color:#101827;border:0;border-radius:8px;font-weight:bold;cursor:pointer}
.message{background:#183b2a;color:#b8ffca;padding:13px;border-radius:8px;margin-bottom:20px}
.links{margin-top:22px;display:flex;gap:15px;flex-wrap:wrap}
.links a{color:#a3ff12;text-decoration:none}
footer{text-align:center;padding:25px;color:#78869a;margin-top:50px;border-top:1px solid #263750}
@media(max-width:750px){
 .profile-layout{grid-template-columns:1fr}
 nav{padding:17px 5%}nav a{margin-left:9px;font-size:13px}
 .heading h1{font-size:27px}
}
</style>
</head>
<body>

<nav>
    <div class="logo">NEXORA TECH</div>
    <div>
        <a href="index.php">Home</a>
        <a href="search.php">Products</a>
        <a href="dashboard.php">Dashboard</a>
        <a href="logout.php">Logout</a>
    </div>
</nav>

<div class="container">

    <div class="heading">
        <h1>My Profile</h1>
        <p>View and manage your account information.</p>
    </div>

    <?php if ($message !== ''): ?>
        <div class="message"><?php echo htmlspecialchars($message); ?></div>
    <?php endif; ?>

    <div class="profile-layout">

        <div class="card">

            <div class="avatar">
                <?php echo strtoupper(substr($user['username'], 0, 1)); ?>
            </div>

            <div class="username">
                <?php echo htmlspecialchars($user['username']); ?>
            </div>

            <div class="role">
                <?php echo strtoupper(htmlspecialchars($user['role'])); ?> ACCOUNT
            </div>

            <div class="details">
                <div class="detail">
                    <span>Email Address</span>
                    <strong><?php echo htmlspecialchars($user['email'] ?? 'Not added'); ?></strong>
                </div>

                <div class="detail">
                    <span>Account ID</span>
                    <strong>#<?php echo $user['id']; ?></strong>
                </div>
            </div>

            <div class="stats">
                <div class="stat">
                    <p>My Orders</p>
                    <h2><?php echo $order_count; ?></h2>
                </div>
                <div class="stat">
                    <p>Activities</p>
                    <h2><?php echo $activity_count; ?></h2>
                </div>
            </div>

        </div>

        <div class="card">
            <h2 class="section-title">Edit Profile</h2>

            <form method="POST">
                <label>Username</label>
                <input type="text" name="username"
                       value="<?php echo htmlspecialchars($user['username']); ?>"
                       required>

                <label>Email Address</label>
                <input type="email" name="email"
                       value="<?php echo htmlspecialchars($user['email'] ?? ''); ?>"
                       required>

                <button type="submit" name="update_profile">
                    Save Changes
                </button>
            </form>

            <div class="links">
                <a href="dashboard.php">My Dashboard →</a>
                <a href="comment.php">My Feedback →</a>
                <?php if ($user['role'] === 'admin'): ?>
                    <a href="admin.php">Admin Panel →</a>
                <?php endif; ?>
            </div>
        </div>

    </div>
</div>

<footer>© <?php echo date('Y'); ?> NEXORA TECH. All rights reserved.</footer>
</body>
</html>
