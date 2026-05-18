<?php
require 'config.php';
if (isLoggedIn()) { header('Location: index.php'); exit(); }

$error = $success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'];

    if ($action === 'register') {
        $username = trim($_POST['username']);
        $email    = trim($_POST['email']);
        $password = $_POST['password'];
        $hash     = password_hash($password, PASSWORD_BCRYPT);

        $stmt = $conn->prepare("INSERT INTO users (username, email, password) VALUES (?, ?, ?)");
        $stmt->bind_param('sss', $username, $email, $hash);
        if ($stmt->execute()) {
            $success = "Account created! Please log in.";
        } else {
            $error = "Username or Email already taken.";
        }
    }

    if ($action === 'login') {
        $username = trim($_POST['username']);
        $password = $_POST['password'];

        $stmt = $conn->prepare("SELECT id, password FROM users WHERE username = ?");
        $stmt->bind_param('s', $username);
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc();
        if ($row && password_verify($password, $row['password'])) {
            $_SESSION['user_id']  = $row['id'];
            $_SESSION['username'] = $username;
            header('Location: index.php'); exit();
        } else {
            $error = "Wrong username or password.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login — Expense Tracker</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="box">
    <h1>Expense Tracker</h1>

    <?php if (!empty($error)): ?>
        <p class="msg error"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>

    <?php if (!empty($success)): ?>
        <p class="msg success"><?= htmlspecialchars($success) ?></p>
    <?php endif; ?>

    <div class="tabs">
        <button class="tab-btn active" onclick="switchTab('login', this)">Login</button>
        <button class="tab-btn" onclick="switchTab('register', this)">Register</button>
    </div>

    <form method="POST" id="login">
        <input type="hidden" name="action" value="login">
        <input type="text" name="username" placeholder="Username" required>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit">Login</button>
    </form>

    <form method="POST" id="register" style="display:none">
        <input type="hidden" name="action" value="register">
        <input type="text" name="username" placeholder="Choose a username" required>
        <input type="email" name="email" placeholder="Your Email Address" required>
        <input type="password" name="password" placeholder="Choose a password" required>
        <button type="submit">Create Account</button>
    </form>
</div>
<script src="script.js"></script>
</body>
</html>