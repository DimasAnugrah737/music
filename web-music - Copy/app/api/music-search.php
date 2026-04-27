<?php
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST");
header("Access-Control-Allow-Headers: Content-Type");

require_once __DIR__ . '/../../config/database.php'; 
require_once __DIR__ . '/../../config/youtube.php';

$action = $_GET['action'] ?? '';

if ($action == 'search') {
    searchMusic();
} elseif ($action == 'genre') {
    getMusicByGenre();
} else {
    echo json_encode(['success' => false, 'error' => 'Invalid action']);
}

function searchMusic() {
    $query = $_GET['q'] ?? '';
    $maxResults = $_GET['max'] ?? 20;
    
    if (empty($query)) {
        echo json_encode(['success' => false, 'error' => 'Query is required']);
        return;
    }
    
    // Music category ID = 10
    $url = "https://www.googleapis.com/youtube/v3/search?part=snippet"
         . "&q=" . urlencode($query)
         . "&type=video"
         . "&videoCategoryId=10"
         . "&maxResults=" . $maxResults
         . "&key=" . YOUTUBE_API_KEY;
    
    $data = fetchYouTubeAPI($url);
    
    if (!$data || isset($data['error_code'])) {
        $msg = 'Gagal menyambung ke API YouTube';
        if(isset($data['error_code'])) {
            $msg .= ' (Code: ' . $data['error_code'] . ')';
        }
        echo json_encode(['success' => false, 'error' => $msg, 'debug' => $data]);
        return;
    }
    
    $videos = [];
    if (isset($data['items'])) {
        foreach ($data['items'] as $item) {
            $videos[] = [
                'id' => $item['id']['videoId'],
                'title' => $item['snippet']['title'],
                'artist' => $item['snippet']['channelTitle'],
                'thumbnail' => $item['snippet']['thumbnails']['high']['url'] ?? $item['snippet']['thumbnails']['medium']['url'],
                'published' => $item['snippet']['publishedAt']
            ];
        }
    }
    
    echo json_encode([
        'success' => true,
        'data' => $videos,
        'total' => count($videos),
        'query' => $query
    ]);
}

function getMusicByGenre() {
    $genre = $_GET['genre'] ?? 'pop';
    
    $genreMap = [
        'rock' => 'rock music',
        'pop' => 'pop music',
        'jazz' => 'jazz music',
        'hiphop' => 'hip hop music',
        'dangdut' => 'dangdut music',
        'kpop' => 'kpop music',
        'indonesia' => 'musik indonesia'
    ];
    
    $query = $genreMap[$genre] ?? $genre . ' music';
    
    $url = "https://www.googleapis.com/youtube/v3/search?part=snippet"
         . "&q=" . urlencode($query)
         . "&type=video"
         . "&videoCategoryId=10"
         . "&maxResults=20"
         . "&key=" . YOUTUBE_API_KEY;
    
    $data = fetchYouTubeAPI($url);
    
    if (!$data) {
        echo json_encode(['success' => false, 'error' => 'Gagal terhubung ke YouTube API']);
        return;
    }
    
    $videos = [];
    if (isset($data['items'])) {
        foreach ($data['items'] as $item) {
            $videos[] = [
                'id' => $item['id']['videoId'],
                'title' => $item['snippet']['title'],
                'artist' => $item['snippet']['channelTitle'],
                'thumbnail' => $item['snippet']['thumbnails']['high']['url'] ?? $item['snippet']['thumbnails']['medium']['url']
            ];
        }
    }
    
    echo json_encode([
        'success' => true,
        'data' => $videos,
        'genre' => $genre
    ]);
}
?>
