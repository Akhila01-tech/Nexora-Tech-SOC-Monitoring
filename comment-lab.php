<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

if (isset($_POST['submit'])) {
    $username = $_SESSION['username'];
    $comment = $_POST['comment'];

    // INTENTIONALLY VULNERABLE: SQL Injection
    $sql = "INSERT INTO comments (username, comment)
            VALUES ('$username', '$comment')";

    if ($conn->query($sql)) {
        echo "<script>alert('Comment saved!');</script>";
    }
}

$result = $conn->query("SELECT * FROM comments ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>VulnForge - Stored XSS Lab</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h1>Stored XSS Practice Lab</h1>

<form method="POST">
    <textarea name="comment" placeholder="Enter your comment..." required></textarea>
    <button type="submit" name="submit">Post Comment</button>
</form>

<h2>Comments</h2>

<?php while ($row = $result->fetch_assoc()) { ?>
    <div class="comment">
        <b><?php echo htmlspecialchars($row['username']); ?></b>
        <p><?php echo $row['comment']; ?></p>
    </div>
<?php } ?>

</body>
</html>

