<?php
session_start();
require_once "connect/db.php";
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    
}

$id = $_SESSION['user_id'];


$sql = "SELECT * FROM users WHERE id = $id";
$result = mysqli_query($conn, $sql);
$user = mysqli_fetch_assoc($result); //load user in the label of edit

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['username']; 
    $password = $_POST['password'];

    
    if (!empty($password)) {
        $password = password_hash($password, PASSWORD_DEFAULT);
        $sql = "UPDATE users SET name='$name', password='$password' WHERE id=$id";
    } else {
        // تحديث الاسم فقط
        $sql = "UPDATE users SET name='$name' WHERE id=$id";
    }

    if (mysqli_query($conn, $sql)) {
        header("Location: profile.php");
        exit;
    } else {
        $error = "❌ Wrong: " . mysqli_error($conn);
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Profile</title>
    <link rel="stylesheet" href="style/main.css">
</head>
<body>

<!-- Navbar -->
<div class="navbar">
    <div class="logo">i<span>Logo</span></div>
    <ul class="nav-links">
        <li><a href="index.php">Home</a></li>
        <li><a href="profile.php">Profile</a></li>
        <li><a href="edit.php" class="active">Edit</a></li>
        <li><a href="destroy.php">Logout</a></li>
    </ul>
</div>

<!-- Form Box -->
<div class="form-container">
    <h2>Edit Profile</h2>

    <?php if (isset($error)): ?>
        <p style="color:red;"><?= $error ?></p>
    <?php endif; ?>

    <form method="post">
        <input type="text" name="username" value="<?= htmlspecialchars($user['name'] ?? '') ?>" 
        placeholder="Username" required><br> 

        <input type="password" name="password" placeholder="New password (leave empty if no change)"><br>

        <button type="submit">Save Changes</button>
    </form>
</div>

</body>
</html>
