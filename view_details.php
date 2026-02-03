<?php
require 'includes/db.php';
require 'includes/functions.php';
include 'includes/header.php';

$id = $_GET['id'] ?? null;

if (!$id) {
    header("Location: index.php");
    exit();
}

// Fetch event details using a prepared statement for security [cite: 20, 59]
$stmt = $pdo->prepare("SELECT events.*, categories.name as cat_name 
                       FROM events 
                       LEFT JOIN categories ON events.category_id = categories.id 
                       WHERE events.id = ?");
$stmt->execute([$id]);
$event = $stmt->fetch();

if (!$event): ?>
    <p>Event not found. <a href="index.php">Return to directory</a></p>
<?php else: ?>
    <div style="max-width: 800px; margin: 20px auto; background: #fff; padding: 30px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
        <h1 style="color: #333; border-bottom: 2px solid #17a2b8; padding-bottom: 10px;"><?= e($event['title']) ?></h1>
        
        <div style="margin: 20px 0; color: #666; font-size: 1.1em;">
            <p><strong>Category:</strong> <?= e($event['cat_name']) ?></p>
            <p><strong>Date:</strong> <?= date("M d, Y", strtotime($event['event_date'])) ?></p>
            <p><strong>Location:</strong> <?= e($event['location']) ?></p>
        </div>

        <div style="margin: 30px 0; line-height: 1.6; color: #444;">
            <h3>About this Event</h3>
            <p><?= nl2br(e($event['description'] ?? 'Witness an exciting ANFA league clash between APF Football Club and Machhindra Club at the ANFA Complex. Join fellow football fans for a competitive match showcasing top-level domestic talent, teamwork, and high-energy action.')) ?></p>
        </div>

        <hr style="border: 0; border-top: 1px solid #eee; margin: 30px 0;">

        <div style="text-align: center;">
            <a href="index.php" style="color: #666; text-decoration: none; margin-right: 20px;">← Back to List</a>
            <a href="register_event.php?id=<?= $event['id'] ?>" style="background-color: #28a745; color: white; padding: 12px 30px; border-radius: 5px; text-decoration: none; font-weight: bold; font-size: 1.2em;">Register for Event Now</a>
        </div>
    </div>
<?php endif; ?>

<?php include 'includes/footer.php'; ?>