<?php
require 'includes/db.php';

try {
    // 1. Clear out any broken admin accounts
    $pdo->exec("DELETE FROM users WHERE username = 'admin'");

    // 2. Create a fresh admin with a clean hash
    // Password will be: admin123
    $password = 'admin123';
    $hashedPassword = password_hash($password, PASSWORD_BCRYPT);

    $stmt = $pdo->prepare("INSERT INTO users (username, password, role) VALUES (?, ?, ?)");
    $stmt->execute(['admin', $hashedPassword, 'admin']);

    echo "<h2>Success!</h2>";
    echo "<p>The admin user has been recreated with password: <strong>admin123</strong></p>";
    echo "<p><a href='login.php'>Click here to Login</a></p>";
} catch (Exception $e) {
    die("Error: " . $e->getMessage());
}
?>