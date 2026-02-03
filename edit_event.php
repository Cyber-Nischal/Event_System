<?php
session_start();
// 1. Gatekeeper
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: index.php?error=unauthorized");
    exit();
}

require 'includes/db.php';
require 'includes/functions.php';

$id = $_GET['id'] ?? null;

// Fetch existing event data
$stmt = $pdo->prepare("SELECT * FROM events WHERE id = ?");
$stmt->execute([$id]);
$event = $stmt->fetch();

if (!$event) {
    die("Event not found.");
}

// Handle Update
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title']);
    $date  = $_POST['event_date'];
    $loc   = trim($_POST['location']);
    $cat   = $_POST['category_id'];

    $update = $pdo->prepare("UPDATE events SET title = ?, event_date = ?, location = ?, category_id = ? WHERE id = ?");
    if ($update->execute([$title, $date, $loc, $cat, $id])) {
        header("Location: index.php?msg=updated");
        exit();
    }
}

$categories = $pdo->query("SELECT * FROM categories")->fetchAll();
include 'includes/header.php';
?>

<div style="max-width: 500px; margin: auto; padding: 20px; border: 1px solid #ddd; border-radius: 8px;">
    <h2>Edit Event</h2>
    <form method="POST">
        <label>Title:</label><br>
        <input type="text" name="title" value="<?= e($event['title']) ?>" style="width:100%; padding:8px;" required><br><br>

        <label>Date:</label><br>
        <input type="date" name="event_date" value="<?= e($event['event_date']) ?>" style="width:100%; padding:8px;" required><br><br>

        <label>Location:</label><br>
        <input type="text" name="location" value="<?= e($event['location']) ?>" style="width:100%; padding:8px;"><br><br>

        <label>Category:</label><br>
        <select name="category_id" style="width:100%; padding:8px;">
            <?php foreach ($categories as $cat): ?>
                <option value="<?= $cat['id'] ?>" <?= $cat['id'] == $event['category_id'] ? 'selected' : '' ?>>
                    <?= e($cat['name']) ?>
                </option>
            <?php endforeach; ?>
        </select><br><br>

        <button type="submit" style="background:#007bff; color:white; padding:10px; width:100%; border:none; cursor:pointer;">Update Event</button>
        <p style="text-align:center;"><a href="index.php">Cancel</a></p>
    </form>
</div>

<?php include 'includes/footer.php'; ?>