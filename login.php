<?php
session_start();
require_once 'validate.php';
include "db.connect.php";

$errors = [];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $errors = validateLogin($_POST);
    
    if (empty($errors)) {
        $login = $_POST["login"];
        $password = $_POST["password"];
        
        $stmt = $conn->prepare("SELECT id, username, password_hash, role FROM users WHERE username=? OR email=?");
        $stmt->bind_param("ss", $login, $login);
        $stmt->execute();
        
        $result = $stmt->get_result();
        
        if ($result->num_rows === 1) {
            $user = $result->fetch_assoc();
            
            if (password_verify($password, $user["password_hash"])) {
                $_SESSION["user_id"] = $user["id"];
                $_SESSION["username"] = $user["username"];
                $_SESSION["role"] = $user["role"];
                
                // Redirect based on role
                if ($user["role"] === 'admin') {
                    header("Location: admin_dashboard.php");
                } else {
                    header("Location: dashboard.php");
                }
                exit();
            } else {
                $errors[] = "Invalid password.";
            }
        } else {
            $errors[] = "User not found.";
        }
        
        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Login</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
<h2>Login</h2>

<?php
if (!empty($errors)) {
    foreach ($errors as $error) {
        echo "<p style='color:red;'>$error</p>";
    }
}
?>

<form method="post" action="login.php">

<label>Username or Email</label>
<input type="text" name="login" required>

<label>Password</label>
<input type="password" name="password" required>

<button type="submit">Login</button>

</form>

<p>Don't have an account? <a href="register.php">Create one here</a></p>
</div>

</body>
</html>
