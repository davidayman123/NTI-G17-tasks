<?php
session_start();
require_once "connect/db.php";

// لو المستخدم بالفعل مسجل دخول
if (isset($_SESSION['user_id'])) {
    header("Location: profile.php");
    exit;
}

// لو تم إرسال النموذج
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = $_POST['email'];
    $password = $_POST['password'];

    // جلب المستخدم بناءً على البريد الإلكتروني فقط
    $sql    = "SELECT * FROM users WHERE email = '$email'";
    $result = mysqli_query($conn, $sql);
    $user   = mysqli_fetch_assoc($result);

    // التحقق من كلمة المرور (مشفرة)
    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id']  = $user['id'];
        $_SESSION['username'] = $user['name'];
        header("Location: profile.php");
        exit;
    } else {
        $error = "❌ Invalid email or password!";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Login</title>
    <link rel="stylesheet" href="style/main.css">
</head>
<body>

<!-- Navbar -->
<div class="navbar">
    <div class="logo">i<span>Logo</span></div>
    <ul class="nav-links">
        <li><a href="index.php">Home</a></li>
        <li><a href="signup.php">Sign Up</a></li>
        <li><a href="login.php" class="active">Login</a></li>
    </ul>
</div>

<!-- Form Box -->
<div class="form-container">
    <h2>Login</h2>
    <?php if (isset($error)): ?>
        <p style="color: red;"><?= $error ?></p>
    <?php endif; ?>

    <form method="POST">
        <input type="email" name="email" placeholder="Email" required><br>
        <input type="password" name="password" placeholder="Password" required><br>
        <button type="submit">Login</button>
    </form>

    <p>Don’t have an account? <a href="signup.php">Sign Up</a></p>
</div>

</body>
</html>
