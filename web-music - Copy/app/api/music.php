<?php
// File: app/api/music.php
header("Content-Type: application/json");
require_once __DIR__ . '/../../config/database.php';

$action = $_GET['action'] ?? 'all';
$conn = getConnection();

if ($action === 'all') {
    // Ambil semua lagu dengan JOIN ke Artist & Genre agar datanya lengkap
    $sql = "SELECT s.youtube_video_id as id, s.title, s.plays, a.name as artist, g.name as category 
            FROM songs s
            LEFT JOIN artists a ON s.artist_id = a.id
            LEFT JOIN genres g ON s.genre_id = g.id
            ORDER BY s.created_at DESC";
    $result = $conn->query($sql);
    
    $songs = [];
    while($row = $result->fetch_assoc()) {
        // Thumbnail & ensure category exists
        $row['thumbnail'] = "https://i.ytimg.com/vi/" . $row['id'] . "/mqdefault.jpg";
        $row['category'] = $row['category'] ?? 'pop'; 
        $songs[] = $row;
    }
    
    echo json_encode(['success' => true, 'data' => $songs]);
} elseif ($action === 'increment_plays') {
    $id = $_GET['id'] ?? '';
    if ($id) {
        $stmt = $conn->prepare("UPDATE songs SET plays = plays + 1 WHERE youtube_video_id = ?");
        $stmt->bind_param("s", $id);
        $stmt->execute();
        echo json_encode(['success' => true, 'message' => 'Play count incremented']);
        $stmt->close();
    } else {
        echo json_encode(['success' => false, 'message' => 'Missing ID']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid action']);
}
?>
