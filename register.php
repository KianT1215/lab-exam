<?php
require_once "config.php";
require_once "classes/User.php";

$user = new User($pdo);
$message = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    if ($user->register($username, $password)) {
        $message = "✅ Registration successful. You can now <a href='login.php'>Login</a>.";
    } else {
        $message = "❌ Username already exists.";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Register</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="container">
        <h2>Register</h2>
        <?php if ($message): ?><div class="error"><?= $message ?></div><?php endif; ?>
        <form method="POST">
            <input type="text" name="username" placeholder="Username" required>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit">Register</button>
        </form>
        <a href="login.php" class="register-btn">Back to Login</a>
    </div>
</body>
</html>
