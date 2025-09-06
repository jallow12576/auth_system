<?php
session_start();
include 'db.php';

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

$username = $_SESSION['username'];
$sql = "SELECT * FROM users WHERE username='$username' LIMIT 1";
$result = $conn->query($sql);
$user = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Welcome</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="welcome-container">
        <h2>🎉 Welcome, <?php echo $user['username']; ?>!</h2>
        <p>Email: <?php echo $user['email']; ?></p>
        <p>Joined: <?php echo $user['created_at']; ?></p>
        <a href="logout.php">Logout</a>
    </div>
</body>
</html>
