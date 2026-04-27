<?php
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");

require_once __DIR__ . '/../../config/database.php'; 
require_once __DIR__ . '/../../config/youtube.php';

$region = $_GET['region'] ?? 'ID';
$maxResults = $_GET['max'] ?? 12;

$url = "https://www.googleapis.com/youtube/v3/videos?part=snippet,statistics"
     . "&chart=mostPopular"
     . "&videoCategoryId=10"
     . "&regionCode=" . $region
     . "&maxResults=" . $maxResults
     . "&key=" . YOUTUBE_API_KEY;

$data = fetchYouTubeAPI($url);

if (!$data) {
    echo json_encode(['success' => false, 'error' => 'Gagal mengambil trending music']);
    return;
}

$videos = [];
if (isset($data['items'])) {
    foreach ($data['items'] as $item) {
        $videos[] = [
            'id' => $item['id'],
            'title' => $item['snippet']['title'],
            'artist' => $item['snippet']['channelTitle'],
            'thumbnail' => $item['snippet']['thumbnails']['high']['url'] ?? $item['snippet']['thumbnails']['medium']['url'],
            'views' => number_format($item['statistics']['viewCount']),
            'likes' => number_format($item['statistics']['likeCount'] ?? 0)
        ];
    }
}

echo json_encode([
    'success' => true,
    'data' => $videos,
    'region' => $region
]);
?>
