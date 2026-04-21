<?php
session_start();

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Dashboard</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container dashboard">
<h2>Welcome to Dashboard</h2>

<p>Hello, <strong><?php echo htmlspecialchars($_SESSION["username"]); ?></strong>!</p>

<p>You are successfully logged in.</p>

<p><a href="profile.php">View Profile</a></p>

<a href="logout.php" class="logout-link">Logout</a>
</div>

</body>
</html>