
<?php
session_start();

include 'db.php';
require_once 'logger.php';

$error = '';

if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];
    // Intentionally vulnerable SQL query for local SQL injection practice
    $sql = "SELECT id, username, email, password, role
            FROM users
            WHERE username = '$username'
            AND password = '$password'
            LIMIT 1";

    $result = $conn->query($sql);

    if ($result && $result->num_rows > 0) {
        $user = $result->fetch_assoc();

        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['email'] = $user['email'];
        $_SESSION['role'] = $user['role'];

        writeLog(
    'LOGIN',
    'SUCCESS',
    'User: ' . $user['username'] .
    ' | Role: ' . $user['role'] .
    ' | Input Username: ' . $username .
    ' | Authentication: SUCCESS'
);

        if ($user['role'] === 'admin') {
    header("Location: admin.php");
} else {
    header("Location: dashboard.php");
}
exit;

} else {

    writeLog(
        'LOGIN',
        'FAILED',
        ' | Input Username: ' . $username
    );

    $error = "Invalid username or password.";
}
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login | NEXORA TECH</title>

<style>
*{box-sizing:border-box;margin:0;padding:0}
body{
    font-family:Arial,sans-serif;
    background:#080f1e;
    color:#f5f7fa;
    min-height:100vh;
    display:flex;
    flex-direction:column;
}
nav{
    padding:22px 8%;
    display:flex;
    justify-content:space-between;
    align-items:center;
    border-bottom:1px solid #1d2b40;
}
.logo{font-size:25px;font-weight:bold;color:#a3ff12}
nav a{color:#dce4ef;text-decoration:none;margin-left:22px}
nav a:hover{color:#a3ff12}
.container{
    flex:1;
    display:flex;
    justify-content:center;
    align-items:center;
    padding:45px 20px;
}
.login-box{
    width:100%;
    max-width:430px;
    background:#111d30;
    border:1px solid #263750;
    border-radius:18px;
    padding:38px;
    box-shadow:0 15px 45px rgba(0,0,0,.3);
    animation:appear .6s ease;
}
@keyframes appear{
    from{opacity:0;transform:translateY(20px)}
    to{opacity:1;transform:translateY(0)}
}
.login-box h1{font-size:30px;margin-bottom:10px}
.subtitle{color:#9eacc0;margin-bottom:28px;line-height:1.6}
label{display:block;margin:17px 0 8px;color:#dce4ef;font-size:14px}
input{
    width:100%;
    padding:14px;
    border:1px solid #34465f;
    border-radius:9px;
    background:#0a1425;
    color:white;
    outline:none;
    font-size:15px;
}
input:focus{border-color:#a3ff12}
button{
    width:100%;
    padding:14px;
    margin-top:25px;
    background:#a3ff12;
    color:#101827;
    border:0;
    border-radius:9px;
    font-weight:bold;
    font-size:16px;
    cursor:pointer;
    transition:.3s;
}
button:hover{background:#c0ff58;transform:translateY(-2px)}
.error{
    background:#421f2a;
    color:#ffb5c1;
    padding:12px;
    border-radius:8px;
    margin-bottom:18px;
}
.bottom-text{text-align:center;margin-top:23px;color:#aab6c7;font-size:14px}
.bottom-text a{color:#a3ff12;text-decoration:none}
footer{text-align:center;padding:20px;color:#78869a;border-top:1px solid #1d2b40;font-size:13px}
@media(max-width:500px){
    nav{padding:18px 5%}
    nav a{margin-left:10px;font-size:13px}
    .login-box{padding:27px 22px}
}
</style>
</head>

<body>

<nav>
    <div class="logo">NEXORA TECH</div>
    <div>
        <a href="index.php">Home</a>
        <a href="register.php">Register</a>
    </div>
</nav>

<div class="container">
    <div class="login-box">
        <h1>Welcome Back</h1>
        <p class="subtitle">Sign in to your NEXORA TECH account.</p>

        <?php if ($error !== ''): ?>
            <div class="error"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>

        <form method="POST" action="">
            <label>Username</label>
            <input type="text" name="username" placeholder="Enter your username" required>

            <label>Password</label>
            <input type="password" name="password" placeholder="Enter your password" required>

            <button type="submit" name="login">Login to Account</button>
        </form>

        <p class="bottom-text">
            Don't have an account?
            <a href="register.php">Create Account</a>
        </p>
    </div>
</div>

<footer>© <?php echo date('Y'); ?> NEXORA TECH. All rights reserved.</footer>

</body>
</html>

