<?php
session_start();
include "db.connect.php";
require_once "upload.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$userId = $_SESSION['user_id'];
$message = "";
$error = "";

// Get user data
$stmt = $conn->prepare("SELECT * FROM users WHERE id = ?");
$stmt->bind_param("i", $userId);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

if (!$user) {
    die("User not found.");
}

$stmt->close();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $result = uploadProfilePicture($_FILES['profile_picture']);

    if (isset($result['error'])) {
        $error = $result['error'];
    } else {

        // Delete old file
        if (!empty($user['profile_picture'])) {
            $oldFile = "uploads/profiles/" . $user['profile_picture'];
            if (file_exists($oldFile)) {
                unlink($oldFile);
            }
        }

        // Save new filename
        $newFilename = $result['filename'];

        $stmt = $conn->prepare("UPDATE users SET profile_picture = ? WHERE id = ?");
        $stmt->bind_param("si", $newFilename, $userId);
        if ($stmt->execute()) {
            $message = "Profile picture uploaded!";
            $user['profile_picture'] = $newFilename;
        } else {
            $error = "Failed to update profile picture in database.";
        }
        $stmt->close();
    }
}

// Profile image path
$profilePic = "uploads/profiles/" . $user['profile_picture'];

if (!$user['profile_picture'] || !file_exists($profilePic)) {
    $profilePic = "https://via.placeholder.com/150?text=No+Photo";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Profile</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h2>My Profile</h2>
        
        <div style="text-align: center; margin-bottom: 20px;">
            <img src="<?php echo $profilePic; ?>" alt="Profile Picture" style="width: 150px; height: 150px; border-radius: 50%; object-fit: cover;">
        </div>
        
        <p><strong>Username:</strong> <?php echo htmlspecialchars($user['username']); ?></p>
        <p><strong>Email:</strong> <?php echo htmlspecialchars($user['email']); ?></p>
        <p><strong>Role:</strong> <?php echo htmlspecialchars($user['role']); ?></p>
        
        <?php if ($message): ?>
            <p style="color: green;"><?php echo $message; ?></p>
        <?php endif; ?>
        
        <?php if ($error): ?>
            <p style="color: red;"><?php echo $error; ?></p>
        <?php endif; ?>
        
        <h3>Upload New Profile Picture</h3>
        <form method="POST" enctype="multipart/form-data">
            <input type="file" name="profile_picture" accept="image/*" required>
            <button type="submit">Upload</button>
        </form>
        
        <p><a href="dashboard.php">Back to Dashboard</a></p>
    </div>
</body>
</html>