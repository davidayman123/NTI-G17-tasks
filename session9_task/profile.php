<?php
session_start();
require_once "connect/db.php";

if (isset($_SESSION['user_id'])) {
    $id = $_SESSION['user_id'];
    $sql = "SELECT id, name FROM users WHERE id = $id";
    $result = mysqli_query($conn, $sql);
    $user = mysqli_fetch_assoc($result);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Profile</title>
    <link rel="stylesheet" href="style/main.css"> 
</head>
<body>

<!-- Navbar -->
<div class="navbar">
    <div class="logo">i<span>Logo</span></div>
    <ul class="nav-links">
        <li><a href="#">Home</a></li>
        <li><a href="about.php">About</a></li>
        <li><a href="updates.php">Updates</a></li>
        <li><a href="contact.php">Contact</a></li>
        <?php if (isset($_SESSION['user_id'])): ?>
        <li><a href="profile.php" class="active">Profile</a></li>
        <li><a href="edit.php">Edit</a></li>
        <li><a href="destroy.php">Logout</a></li>
        <?php else: ?>
        <li><a href="login.php">Login</a></li>
        <li><a href="signup.php">Sign Up</a></li>
        <?php endif; ?>
    </ul>
</div>


<div class="form-container">
    <?php if (isset($_SESSION['user_id'])): ?>
        <h2>Welcome</h2>
        <p><strong>Your ID:</strong> <?= $user['id'] ?></p>
        <p><strong>Your Name:</strong> <?= $user['name'] ?></p>
    <?php else: ?>
        <p>Please <a href="login.php">login</a> to continue.</p>
    <?php endif; ?>
</div>

</body>
</html>
