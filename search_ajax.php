<?php
require 'includes/db.php';

$q = $_GET['q'] ?? '';

// Securely fetch titles that match the typing
$stmt = $pdo->prepare("SELECT title FROM events WHERE title LIKE ? LIMIT 5");
$stmt->execute(["%$q%"]);
$results = $stmt->fetchAll(PDO::FETCH_COLUMN);

// Send the results back to the JavaScript as JSON
header('Content-Type: application/json');
echo json_encode($results);