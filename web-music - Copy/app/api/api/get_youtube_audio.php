<?php
// backend/api/get_youtube_audio.php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

require_once __DIR__ . '/../../../config/youtube.php';
$apiKey = YOUTUBE_API_KEY;

function getVideoInfo($videoId) {
    global $apiKey;
    $url = "https://www.googleapis.com/youtube/v3/videos?part=snippet,contentDetails&id={$videoId}&key={$apiKey}";
    
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    curl_setopt($ch, CURLOPT_TIMEOUT, 10);
    
    $response = curl_exec($ch);
    curl_close($ch);
    
    $data = json_decode($response, true);
    
    if(isset($data['items'][0])) {
        $item = $data['items'][0];
        return [
            'success' => true,
            'title' => $item['snippet']['title'],
            'duration' => $item['contentDetails']['duration'],
            'thumbnail' => $item['snippet']['thumbnails']['high']['url']
        ];
    }
    
    return ['success' => false];
}

function searchVideo($query) {
    global $apiKey;
    $searchQuery = urlencode($query);
    $url = "https://www.googleapis.com/youtube/v3/search?part=snippet&q={$searchQuery}&type=video&maxResults=5&key={$apiKey}";
    
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    curl_setopt($ch, CURLOPT_TIMEOUT, 10);
    
    $response = curl_exec($ch);
    curl_close($ch);
    
    $data = json_decode($response, true);
    $results = [];
    
    if(isset($data['items'])) {
        foreach($data['items'] as $item) {
            $results[] = [
                'video_id' => $item['id']['videoId'],
                'title' => $item['snippet']['title'],
                'channel' => $item['snippet']['channelTitle'],
                'thumbnail' => $item['snippet']['thumbnails']['high']['url']
            ];
        }
    }
    
    return $results;
}

$action = isset($_GET['action']) ? $_GET['action'] : '';

switch($action) {
    case 'search':
        $query = isset($_GET['q']) ? $_GET['q'] : '';
        if($query) {
            $results = searchVideo($query);
            echo json_encode(['success' => true, 'results' => $results]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Query required']);
        }
        break;
        
    case 'info':
        $videoId = isset($_GET['video_id']) ? $_GET['video_id'] : '';
        if($videoId) {
            $info = getVideoInfo($videoId);
            echo json_encode($info);
        } else {
            echo json_encode(['success' => false, 'message' => 'Video ID required']);
        }
        break;
        
    default:
        echo json_encode(['success' => false, 'message' => 'Invalid action']);
}
?>
