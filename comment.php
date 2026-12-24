<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

include 'db.php';

$message = '';

/* Submit comment */
if (isset($_POST['submit_comment'])) {
    $username = $_SESSION['username'];
    $comment = $_POST['comment'];

    if (trim($comment) !== '') {
        // Intentionally vulnerable comment insertion for local XSS lab practice
        $sql = "INSERT INTO comments (username, comment)
                VALUES ('$username', '$comment')";

        if ($conn->query($sql)) {
            $message = "Your comment has been submitted successfully.";

            $user_id = $_SESSION['user_id'];
            $conn->query(
                "INSERT INTO activities (user_id, activity)
                 VALUES ('$user_id', 'Submitted a comment')"
            );
        } else {
            $message = "Unable to submit your comment.";
        }
    } else {
        $message = "Please enter a comment.";
    }
}

/* Only admin can view all comments */
$comments = null;

if ($_SESSION['role'] === 'admin') {
    $comments = $conn->query(
        "SELECT * FROM comments ORDER BY created_at DESC"
    );
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Comments | NEXORA TECH</title>
<style>
*{margin:0;padding:0;box-sizing:border-box}
body{font-family:Arial,sans-serif;background:#080f1e;color:#f5f7fa}
nav{padding:21px 8%;display:flex;justify-content:space-between;align-items:center;border-bottom:1px solid #263750}
.logo{font-size:24px;font-weight:bold;color:#a3ff12}
nav a{color:#dce4ef;text-decoration:none;margin-left:20px}
nav a:hover{color:#a3ff12}
.container{max-width:900px;margin:45px auto;padding:0 22px}
h1{font-size:32px;margin-bottom:10px}
.subtitle{color:#9eacc0;margin-bottom:28px}
.panel{background:#111d30;border:1px solid #263750;border-radius:14px;padding:25px;margin-bottom:25px}
.panel h2{font-size:21px;margin-bottom:18px}
textarea{width:100%;min-height:130px;background:#0a1425;border:1px solid #34465f;border-radius:9px;padding:15px;color:white;font-size:15px;resize:vertical}
textarea:focus{outline:none;border-color:#a3ff12}
button{margin-top:17px;padding:13px 24px;background:#a3ff12;color:#101827;border:0;border-radius:8px;font-weight:bold;cursor:pointer}
.message{background:#183b2a;color:#b8ffca;padding:13px;border-radius:8px;margin-bottom:20px}
.comment{padding:18px 0;border-bottom:1px solid #263750}
.comment:last-child{border-bottom:0}
.comment-head{display:flex;justify-content:space-between;gap:12px;margin-bottom:10px}
.comment-head strong{color:#a3ff12}
.comment-head small{color:#8291a5}
.comment-text{color:#dce4ef;line-height:1.7;overflow-wrap:anywhere}
.notice{color:#9eacc0;line-height:1.7}
footer{text-align:center;padding:25px;color:#78869a;margin-top:50px;border-top:1px solid #263750}
@media(max-width:600px){
 nav{padding:17px 5%}nav a{margin-left:9px;font-size:13px}
 h1{font-size:27px}
 .comment-head{flex-direction:column}
}
</style>
</head>
<body>

<nav>
    <div class="logo">NEXORA TECH</div>
    <div>
        <a href="index.php">Home</a>
        <a href="dashboard.php">Dashboard</a>
        <a href="profile.php">Profile</a>
    </div>
</nav>

<div class="container">

    <h1>Customer Feedback</h1>
    <p class="subtitle">Share your experience with NEXORA TECH.</p>

    <?php if ($message !== ''): ?>
        <div class="message"><?php echo htmlspecialchars($message); ?></div>
    <?php endif; ?>

    <div class="panel">
        <h2>Write a Comment</h2>

        <form method="POST">
            <textarea name="comment" placeholder="Write your feedback here..." required></textarea>
            <button type="submit" name="submit_comment">Submit Comment</button>
        </form>
    </div>

    <?php if ($_SESSION['role'] === 'admin'): ?>

        <div class="panel">
            <h2>All Customer Comments</h2>

            <?php if ($comments && $comments->num_rows > 0): ?>
                <?php while($row = $comments->fetch_assoc()): ?>
                    <div class="comment">
                        <div class="comment-head">
                            <strong><?php echo htmlspecialchars($row['username']); ?></strong>
                            <small><?php echo htmlspecialchars($row['created_at']); ?></small>
                        </div>

                        <div class="comment-text">
                            <?php echo $row['comment']; ?>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <p class="notice">No comments submitted yet.</p>
            <?php endif; ?>
        </div>

    <?php else: ?>

        <div class="panel">
            <h2>Thank you for your feedback!</h2>
            <p class="notice">Your comment has been submitted. Customer feedback is reviewed by our administration team.</p>
        </div>

    <?php endif; ?>

</div>

<footer>© <?php echo date('Y'); ?> NEXORA TECH. All rights reserved.</footer>
</body>
</html>
