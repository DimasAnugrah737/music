<?php
// backend/api/get_youtube_cover.php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

$apiKey = 'AIzaSyB7zO0XRNdVahHK-kb8UyFLyDCBQMINDdI';

function getYouTubeThumbnail($query) {
    global $apiKey;
    
    $searchQuery = urlencode($query);
    $url = "https://www.googleapis.com/youtube/v3/search?part=snippet&q={$searchQuery}&type=video&maxResults=1&key={$apiKey}";
    
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    curl_setopt($ch, CURLOPT_TIMEOUT, 10);
    
    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    
    if($httpCode == 200) {
        $data = json_decode($response, true);
        
        if(isset($data['items'][0])) {
            $videoId = $data['items'][0]['id']['videoId'];
            $title = $data['items'][0]['snippet']['title'];
            $thumbnail = $data['items'][0]['snippet']['thumbnails']['high']['url'];
            $channelTitle = $data['items'][0]['snippet']['channelTitle'];
            
            return [
                'success' => true,
                'video_id' => $videoId,
                'title' => $title,
                'thumbnail' => $thumbnail,
                'thumbnail_medium' => $data['items'][0]['snippet']['thumbnails']['medium']['url'],
                'thumbnail_default' => $data['items'][0]['snippet']['thumbnails']['default']['url'],
                'channel' => $channelTitle
            ];
        }
    }
    
    return ['success' => false, 'message' => 'Video not found'];
}

function getTrendingMusic() {
    global $apiKey;
    $url = "https://www.googleapis.com/youtube/v3/videos?part=snippet,contentDetails,statistics&chart=mostPopular&videoCategoryId=10&regionCode=ID&maxResults=10&key={$apiKey}";
    
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    curl_setopt($ch, CURLOPT_TIMEOUT, 10);
    
    $response = curl_exec($ch);
    curl_close($ch);
    
    $data = json_decode($response, true);
    $videos = [];
    
    if(isset($data['items'])) {
        foreach($data['items'] as $item) {
            $videos[] = [
                'video_id' => $item['id'],
                'title' => $item['snippet']['title'],
                'channel' => $item['snippet']['channelTitle'],
                'thumbnail' => $item['snippet']['thumbnails']['high']['url'],
                'duration' => $item['contentDetails']['duration']
            ];
        }
    }
    
    return $videos;
}

$action = isset($_GET['action']) ? $_GET['action'] : '';

switch($action) {
    case 'search':
        $query = isset($_GET['q']) ? $_GET['q'] : '';
        if($query) {
            $result = getYouTubeThumbnail($query);
            echo json_encode($result);
        } else {
            echo json_encode(['success' => false, 'message' => 'Query required']);
        }
        break;
        
    case 'trending':
        $result = getTrendingMusic();
        echo json_encode(['success' => true, 'videos' => $result]);
        break;
        
    default:
        echo json_encode(['success' => false, 'message' => 'Invalid action']);
}
?>
