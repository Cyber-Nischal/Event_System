<?php
// We keep this check here as a safety net, 
// but the main pages (index, login) should handle session_start first.
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Event Management System</title>
    <link rel="stylesheet" href="assets/style.css">
    <style>
        /* Simple inline style to make the nav look better if CSS is missing */
        nav { background: #333; padding: 10px; border-radius: 5px; margin-bottom: 20px; }
        nav a { color: white; text-decoration: none; margin-right: 15px; font-weight: bold; }
        nav a:hover { color: #28a745; }
    </style>
</head>
<body>
    <nav>
        <a href="index.php">🏠 Home (View Events)</a>
        
        <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
            <a href="add_event.php">➕ Add New Event</a>
        <?php endif; ?>

        <?php if (isset($_SESSION['username'])): ?>
            <a href="logout.php" style="float: right; color: #ff4d4d;">Logout</a>
        <?php else: ?>
            <a href="login.php" style="float: right;">Login</a>
        <?php endif; ?>
    </nav>