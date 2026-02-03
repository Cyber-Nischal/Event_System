<?php
// 1. Security Gatekeeper - Must be at the very top
session_start();

// Requirement 4.7: Session-based authentication [cite: 171, 172]
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: index.php?error=unauthorized");
    exit();
}

require 'includes/db.php'; 
require 'includes/functions.php'; 

// 2. Handle Form Submission logic
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title']);
    $date  = $_POST['event_date'];
    $loc   = trim($_POST['location']);
    $cat   = $_POST['category_id'];
    // MODIFIED: Capture the new description field from the POST request
    $desc  = trim($_POST['description']); 

    if (!empty($title) && !empty($date)) {
        // MODIFIED: Added 'description' column and a 5th '?' placeholder
        // Requirement 4.2 & 4.4: Use prepared statements for security [cite: 59, 151, 159]
        $stmt = $pdo->prepare("INSERT INTO events (title, event_date, location, category_id, description) VALUES (?, ?, ?, ?, ?)");
        
        // MODIFIED: Added $desc to the execution array
        if ($stmt->execute([$title, $date, $loc, $cat, $desc])) {
            header("Location: index.php?msg=added");
            exit();
        }
    } else {
        $error = "Title and Date are required.";
    }
}

// 3. Fetch categories for the dropdown
$categories = $pdo->query("SELECT * FROM categories")->fetchAll();

include 'includes/header.php'; 
?>

<div style="max-width: 500px; margin: auto; padding: 20px; border: 1px solid #ddd; border-radius: 8px; background: #fff;">
    <h2>Add New Event</h2>
    
    <?php if(isset($error)) echo "<p style='color:red;'>$error</p>"; ?>

    <form method="POST">
        <label><strong>Event Title:</strong></label><br>
        <input type="text" name="title" style="width:100%; padding:8px; margin-bottom:15px;" required><br>

        <label><strong>Event Date:</strong></label><br>
        <input type="date" name="event_date" style="width:100%; padding:8px; margin-bottom:15px;" required><br>

        <label><strong>Location:</strong></label><br>
        <input type="text" name="location" style="width:100%; padding:8px; margin-bottom:15px;"><br>

        <label><strong>Category:</strong></label><br>
        <select name="category_id" style="width:100%; padding:8px; margin-bottom:15px;">
            <?php foreach ($categories as $cat): ?>
                <option value="<?= $cat['id'] ?>"><?= e($cat['name']) ?></option>
            <?php endforeach; ?>
        </select><br>

        <label><strong>Event Description:</strong></label><br>
        <textarea name="description" rows="5" style="width:100%; padding:8px; margin-bottom:15px; border: 1px solid #ccc; border-radius: 4px;" placeholder="Enter game details, rules, or prizes..."></textarea><br>

        <button type="submit" style="background:#28a745; color:white; padding:10px 20px; border:none; border-radius:5px; cursor:pointer; width:100%;">Save Event</button>
        <p style="text-align:center;"><a href="index.php">Cancel</a></p>
    </form>
</div>

<?php include 'includes/footer.php'; ?>