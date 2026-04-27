<?php
header('Content-Type: application/json');
require_once (__DIR__ . '/../../config/database.php');

$song_id = isset($_GET['id']) ? $_GET['id'] : null;

if (!$song_id) {
    echo json_encode(['success' => false, 'message' => 'Missing Song ID']);
    exit;
}

$conn = getConnection();
$stmt = $conn->prepare("UPDATE songs SET plays = plays + 1 WHERE id = ?");
$stmt->bind_param("s", $song_id);

if ($stmt->execute()) {
    echo json_encode(['success' => true, 'message' => 'Play tracked']);
} else {
    echo json_encode(['success' => false, 'message' => 'Database error']);
}

$stmt->close();
$conn->close();
?>
