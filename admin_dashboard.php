<?php
session_start();
include 'auth_functions.php';
require_admin();
?>

<!DOCTYPE html>
<html>
<head>
<title>Admin Dashboard</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container dashboard">
<h2>Admin Dashboard</h2>

<p>Hello, <strong><?php echo htmlspecialchars($_SESSION["username"]); ?></strong>! (Admin)</p>

<p>This is the protected admin area.</p>

<p><a href="profile.php">View Profile</a></p>

<a href="dashboard.php">Back to User Dashboard</a> | <a href="logout.php" class="logout-link">Logout</a>
</div>

</body>
</html>