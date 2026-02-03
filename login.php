<?php 
require 'includes/db.php';
require 'includes/functions.php';

// 1. Session must start before ANY output
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$remembered_user = isset($_COOKIE['remember_user']) ? $_COOKIE['remember_user'] : '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user_input = trim($_POST['username']);
    $pass_input = trim($_POST['password']);

    $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->execute([$user_input]);
    $user = $stmt->fetch();

    if ($user && password_verify($pass_input, $user['password'])) {
        // Logged in!
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['role'] = $user['role'];

        if (isset($_POST['remember'])) {
            setcookie("remember_user", $user['username'], time() + (86400 * 30), "/");
        } else {
            setcookie("remember_user", "", time() - 3600, "/");
        }

        // REDIRECT with JS fallback in case headers are already sent
        if (!headers_sent()) {
            header("Location: index.php");
            exit;
        } else {
            echo '<script>window.location.href="index.php";</script>';
            die();
        }
    } else {
        $error = "Invalid username or password!";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Login - Event Management System</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f7f6; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .login-box { background: #fff; padding: 40px; border-radius: 10px; box-shadow: 0 10px 25px rgba(0,0,0,0.1); width: 350px; }
        h2 { text-align: center; color: #333; }
        .error { color: #d9534f; background: #f2dede; padding: 10px; border-radius: 5px; text-align: center; margin-bottom: 15px; }
        input[type="text"], input[type="password"] { width: 100%; padding: 12px; margin: 10px 0; border: 1px solid #ddd; border-radius: 5px; box-sizing: border-box; }
        button { width: 100%; padding: 12px; background: #28a745; border: none; color: white; border-radius: 5px; cursor: pointer; font-size: 16px; font-weight: bold; }
        button:hover { background: #218838; }
        .remember-wrap { margin-bottom: 20px; font-size: 14px; color: #666; display: flex; align-items: center; gap: 5px; }
    </style>
</head>
<body>

<div class="login-box">
    <h2>Login</h2>
    
    <?php if(isset($error)): ?>
        <div class="error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="POST" action="login.php">
        <label>Username</label>
        <input type="text" name="username" value="<?= htmlspecialchars($remembered_user) ?>" required autofocus>
        
        <label>Password</label>
        <input type="password" name="password" required>
        
        <div class="remember-wrap">
            <input type="checkbox" name="remember" id="remember" <?= $remembered_user ? 'checked' : '' ?>>
            <label for="remember">Remember Me</label>
        </div>
        
        <button type="submit">Log In</button>
    </form>
    <p style="text-align:center; color:#888; font-size:12px; margin-top:20px;">Hint: admin / admin123</p>
</div>

</body>
</html>