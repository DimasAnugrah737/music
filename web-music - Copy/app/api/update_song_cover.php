<?php
// backend/api/update_song_cover.php
header('Content-Type: application/json');
include '../../../config/database.php';
include 'youtube_api.php';

$youtube = new YouTubeAPI('YOUTUBE_API_KEY');

$action = isset($_POST['action']) ? $_POST['action'] : '';

switch($action) {
    case 'update_cover':
        $songId = isset($_POST['song_id']) ? intval($_POST['song_id']) : 0;
        
        if(!$songId) {
            echo json_encode(['success' => false, 'message' => 'Song ID required']);
            exit();
        }
        
        // Get song details
        $sql = "SELECT s.title, a.name as artist_name 
                FROM songs s 
                LEFT JOIN artists a ON s.artist_id = a.id 
                WHERE s.id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $songId);
        $stmt->execute();
        $result = $stmt->get_result();
        $song = $result->fetch_assoc();
        
        if(!$song) {
            echo json_encode(['success' => false, 'message' => 'Song not found']);
            exit();
        }
        
        // Search YouTube for cover
        $youtubeResult = $youtube->searchSong($song['title'], $song['artist_name']);
        
        if($youtubeResult['success']) {
            // Update cover image in database
            $updateSql = "UPDATE songs SET cover_image = ?, youtube_video_id = ? WHERE id = ?";
            $updateStmt = $conn->prepare($updateSql);
            $coverUrl = $youtubeResult['thumbnail'];
            $videoId = $youtubeResult['video_id'];
            $updateStmt->bind_param("ssi", $coverUrl, $videoId, $songId);
            
            if($updateStmt->execute()) {
                echo json_encode([
                    'success' => true,
                    'cover_image' => $coverUrl,
                    'video_id' => $videoId,
                    'title' => $youtubeResult['title'],
                    'message' => 'Cover updated successfully'
                ]);
            } else {
                echo json_encode(['success' => false, 'message' => 'Failed to update database']);
            }
        } else {
            echo json_encode(['success' => false, 'message' => 'Song not found on YouTube']);
        }
        break;
        
    case 'batch_update':
        $sql = "SELECT s.id, s.title, a.name as artist_name 
                FROM songs s 
                LEFT JOIN artists a ON s.artist_id = a.id 
                WHERE s.cover_image IS NULL OR s.cover_image = '' OR s.cover_image = 'default-cover.jpg'";
        $result = $conn->query($sql);
        
        $updated = 0;
        $failed = 0;
        
        while($song = $result->fetch_assoc()) {
            $youtubeResult = $youtube->searchSong($song['title'], $song['artist_name']);
            
            if($youtubeResult['success']) {
                $updateSql = "UPDATE songs SET cover_image = ?, youtube_video_id = ? WHERE id = ?";
                $updateStmt = $conn->prepare($updateSql);
                $coverUrl = $youtubeResult['thumbnail'];
                $videoId = $youtubeResult['video_id'];
                $updateStmt->bind_param("ssi", $coverUrl, $videoId, $song['id']);
                
                if($updateStmt->execute()) {
                    $updated++;
                } else {
                    $failed++;
                }
            } else {
                $failed++;
            }
        }
        
        echo json_encode([
            'success' => true,
            'updated' => $updated,
            'failed' => $failed,
            'message' => "Updated $updated songs, failed $failed"
        ]);
        break;
        
    default:
        echo json_encode(['success' => false, 'message' => 'Invalid action']);
}
?>
