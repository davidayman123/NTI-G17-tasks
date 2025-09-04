<?php
session_start();
require_once "connect/db.php";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name  = $_POST['name'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $sms=$_POST['sms'];

    $sql = "INSERT INTO users (name, email, password,sms) VALUES ('$name','$email','$password','$sms')";
    if (mysqli_query($conn, $sql)) {
        header("Location: login.php");
        exit;
    } else {
        $error = "Error creating account!";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Sign Up</title>
    <link rel="stylesheet" href="style/main.css">
</head>
<body>

<!-- Navbar -->
<div class="navbar">
    <div class="logo">i<span>Logo</span></div>
    <ul class="nav-links">
        <li><a href="profil.php">Home</a></li>
        <li><a href="signup.php" class="active">Sign Up</a></li>
        <li><a href="login.php">Login</a></li>
    </ul>
</div>

<!-- Form Box -->
<div class="form-container">
    <h2>Sign Up</h2>
    <?php if (isset($error)): ?>
        <p style="color: red;"><?= $error ?></p>
    <?php endif; ?>
    <form method="POST">
        <input type="text" name="name" placeholder="Full Name" required><br>
        <input type="email" name="email" placeholder="Email" required><br>
        <input type="password" name="password" placeholder="Password" required><br>
        <input type="text" name="sms" placeholder="Your sms">
        <button type="submit">Sign Up</button>
    </form>
    <p>Already have an account? <a href="login.php">Login</a></p>
</div>

</body>
</html>
