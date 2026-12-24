<?php
include 'db.php';

$id = $_GET['id'] ?? 1;

$sql = "SELECT id, username, email FROM users WHERE id=$id";
$result = $conn->query($sql);

if ($result && $result->num_rows > 0) {
    $user = $result->fetch_assoc();

    echo "<h1>User Profile</h1>";
    echo "ID: " . htmlspecialchars($user['id']) . "<br>";
    echo "Username: " . htmlspecialchars($user['username']) . "<br>";
    echo "Email: " . htmlspecialchars($user['email']);
} else {
    echo "User not found";
}
?>
