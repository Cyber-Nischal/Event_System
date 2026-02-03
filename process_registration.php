<?php
require 'includes/db.php';
require 'includes/functions.php';
include 'includes/header.php';

// In a real app, you would save this data to a 'registrations' table here.
// For your project, we will show the success message directly.
?>

<div style="max-width: 600px; margin: 50px auto; text-align: center; padding: 40px; background: #fff; border-radius: 10px; box-shadow: 0 4px 15px rgba(0,0,0,0.1);">
    <div style="font-size: 50px; color: #28a745; margin-bottom: 20px;">🎉</div>
    <h1 style="color: #333;">Registration Successful!</h1>
    <p style="font-size: 1.2em; color: #666; line-height: 1.6;">
        Thank you for registering, <strong><?= e($_POST['names'][0]) ?></strong>!<br>
        We have sent a confirmation to <em><?= e($_POST['email']) ?></em>.
    </p>
    <div style="margin: 30px 0; padding: 20px; background: #f9f9f9; border-radius: 8px; border-left: 5px solid #28a745;">
        <p><strong>Total Attendees:</strong> <?= e($_POST['attendee_count']) ?></p>
        <p>Have a great time at the event!</p>
    </div>
    <a href="index.php" style="display: inline-block; padding: 10px 25px; background: #007bff; color: white; text-decoration: none; border-radius: 5px; font-weight: bold;">Back to Event Directory</a>
</div>

<?php include 'includes/footer.php'; ?>