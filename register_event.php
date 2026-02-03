<?php
require 'includes/db.php';
require 'includes/functions.php';
include 'includes/header.php';

$id = $_GET['id'] ?? null;
if (!$id) { header("Location: index.php"); exit(); }

$stmt = $pdo->prepare("SELECT title FROM events WHERE id = ?");
$stmt->execute([$id]);
$event = $stmt->fetch();
?>

<div style="max-width: 600px; margin: 30px auto; background: #fff; padding: 30px; border-radius: 8px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); font-family: Arial, sans-serif;">
    <h2 style="color: #333; text-align: center;">Register for: <?= e($event['title']) ?></h2>
    <p style="text-align: center; color: #666;">Enter the number of attendees to begin.</p>
    <hr style="border: 0; border-top: 1px solid #eee; margin: 20px 0;">

    <form action="process_registration.php" method="POST">
        <input type="hidden" name="event_id" value="<?= $id ?>">

        <label style="display: block; margin-bottom: 5px; font-weight: bold;">How many people are attending?</label>
        <input type="number" name="attendee_count" id="attendee_count" min="1" max="20" value="1" 
               oninput="updateNameFields()" 
               style="width: 100%; padding: 12px; margin-bottom: 25px; border: 2px solid #17a2b8; border-radius: 4px; font-size: 1.1em;">

        <div id="name_fields_container">
            <label style="display: block; margin-bottom: 5px; font-weight: bold;">Attendee 1 Name (Primary)</label>
            <input type="text" name="names[]" required style="width: 100%; padding: 10px; margin-bottom: 15px; border: 1px solid #ccc; border-radius: 4px;">
        </div>

        <label style="display: block; margin-bottom: 5px; font-weight: bold;">Email Address</label>
        <input type="email" name="email" required style="width: 100%; padding: 10px; margin-bottom: 20px; border: 1px solid #ccc; border-radius: 4px;">

        <label style="display: block; margin-bottom: 5px; font-weight: bold;">Phone Number</label>
        <input type="text" name="phone" required style="width: 100%; padding: 10px; margin-bottom: 20px; border: 1px solid #ccc; border-radius: 4px;">

        <button type="submit" style="width: 100%; padding: 15px; background: #28a745; color: white; border: none; border-radius: 5px; font-size: 1.1em; font-weight: bold; cursor: pointer; transition: 0.3s;">Confirm Registration</button>
    </form>
</div>

<script>
function updateNameFields() {
    const count = document.getElementById('attendee_count').value;
    const container = document.getElementById('name_fields_container');
    
    // Prevent errors if user clears the box or types 0
    if (count < 1) {
        container.innerHTML = '<p style="color:red;">Please enter at least 1 person.</p>';
        return;
    }

    let html = "";
    for (let i = 1; i <= count; i++) {
        html += `
            <label style="display: block; margin-bottom: 5px; font-weight: bold;">Attendee ${i} Name</label>
            <input type="text" name="names[]" required style="width: 100%; padding: 10px; margin-bottom: 15px; border: 1px solid #ccc; border-radius: 4px;">
        `;
    }
    container.innerHTML = html;
}
</script>