<?php
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");

require_once __DIR__ . '/../../config/database.php'; 
require_once __DIR__ . '/../../config/youtube.php';

$days = $_GET['days'] ?? 7;
$maxResults = $_GET['max'] ?? 12;

$publishedAfter = date('c', strtotime("-{$days} days"));

$url = "https://www.googleapis.com/youtube/v3/search?part=snippet"
     . "&type=video"
     . "&videoCategoryId=10"
     . "&order=date"
     . "&publishedAfter=" . urlencode($publishedAfter)
     . "&maxResults=" . $maxResults
     . "&key=" . YOUTUBE_API_KEY;

$data = fetchYouTubeAPI($url);

if (!$data) {
    echo json_encode(['success' => false, 'error' => 'Gagal mengambil new releases']);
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
            'published' => date('d M Y', strtotime($item['snippet']['publishedAt']))
        ];
    }
}

echo json_encode([
    'success' => true,
    'data' => $videos,
    'period' => "{$days} days"
]);
?>
