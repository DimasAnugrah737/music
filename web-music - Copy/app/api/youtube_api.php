<?php
// backend/api/youtube_api.php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

// YouTube API Key
require_once __DIR__ . '/../../config/youtube.php';

class YouTubeAPI {
    private $apiKey;
    
    public function __construct($apiKey) {
        $this->apiKey = $apiKey;
    }
    
    /**
     * Search YouTube for video by song title and artist
     */
    public function searchSong($title, $artist = '') {
        $searchQuery = urlencode($title . ' ' . $artist . ' official audio');
        $url = "https://www.googleapis.com/youtube/v3/search?part=snippet&q={$searchQuery}&type=video&maxResults=1&key={$this->apiKey}";
        
        $response = $this->makeRequest($url);
        
        if(isset($response['items']) && count($response['items']) > 0) {
            $video = $response['items'][0];
            $videoId = $video['id']['videoId'];
            
            // Get video details
            $details = $this->getVideoDetails($videoId);
            
            return [
                'success' => true,
                'video_id' => $videoId,
                'title' => $video['snippet']['title'],
                'thumbnail' => $video['snippet']['thumbnails']['high']['url'],
                'thumbnail_medium' => $video['snippet']['thumbnails']['medium']['url'],
                'thumbnail_default' => $video['snippet']['thumbnails']['default']['url'],
                'channel_title' => $video['snippet']['channelTitle'],
                'duration' => $details['duration'] ?? null,
                'view_count' => $details['viewCount'] ?? null
            ];
        }
        
        return ['success' => false, 'message' => 'Video not found'];
    }
    
    /**
     * Get video details by ID
     */
    public function getVideoDetails($videoId) {
        $url = "https://www.googleapis.com/youtube/v3/videos?part=contentDetails,statistics&id={$videoId}&key={$this->apiKey}";
        $response = $this->makeRequest($url);
        
        if(isset($response['items']) && count($response['items']) > 0) {
            $item = $response['items'][0];
            
            // Convert ISO 8601 duration to seconds
            $duration = $this->convertDuration($item['contentDetails']['duration']);
            
            return [
                'duration' => $duration,
                'duration_formatted' => $this->formatDuration($duration),
                'viewCount' => $item['statistics']['viewCount'] ?? 0,
                'likeCount' => $item['statistics']['likeCount'] ?? 0
            ];
        }
        
        return null;
    }
    
    /**
     * Get playlist from YouTube by keyword
     */
    public function searchPlaylist($query, $maxResults = 10) {
        $searchQuery = urlencode($query . ' playlist');
        $url = "https://www.googleapis.com/youtube/v3/search?part=snippet&q={$searchQuery}&type=playlist&maxResults={$maxResults}&key={$this->apiKey}";
        
        $response = $this->makeRequest($url);
        $playlists = [];
        
        if(isset($response['items'])) {
            foreach($response['items'] as $item) {
                $playlists[] = [
                    'id' => $item['id']['playlistId'],
                    'title' => $item['snippet']['title'],
                    'description' => $item['snippet']['description'],
                    'thumbnail' => $item['snippet']['thumbnails']['high']['url'],
                    'channel_title' => $item['snippet']['channelTitle']
                ];
            }
        }
        
        return $playlists;
    }
    
    /**
     * Get playlist items
     */
    public function getPlaylistItems($playlistId, $maxResults = 50) {
        $url = "https://www.googleapis.com/youtube/v3/playlistItems?part=snippet&playlistId={$playlistId}&maxResults={$maxResults}&key={$this->apiKey}";
        
        $response = $this->makeRequest($url);
        $items = [];
        
        if(isset($response['items'])) {
            foreach($response['items'] as $item) {
                $items[] = [
                    'video_id' => $item['snippet']['resourceId']['videoId'],
                    'title' => $item['snippet']['title'],
                    'thumbnail' => $item['snippet']['thumbnails']['high']['url'],
                    'channel_title' => $item['snippet']['channelTitle']
                ];
            }
        }
        
        return $items;
    }
    
    /**
     * Get trending music videos
     */
    public function getTrendingMusic($regionCode = 'ID', $maxResults = 10) {
        $url = "https://www.googleapis.com/youtube/v3/videos?part=snippet,contentDetails,statistics&chart=mostPopular&videoCategoryId=10&regionCode={$regionCode}&maxResults={$maxResults}&key={$this->apiKey}";
        
        $response = $this->makeRequest($url);
        $videos = [];
        
        if(isset($response['items'])) {
            foreach($response['items'] as $item) {
                $duration = $this->convertDuration($item['contentDetails']['duration']);
                
                $videos[] = [
                    'video_id' => $item['id'],
                    'title' => $item['snippet']['title'],
                    'channel_title' => $item['snippet']['channelTitle'],
                    'thumbnail' => $item['snippet']['thumbnails']['high']['url'],
                    'duration' => $duration,
                    'duration_formatted' => $this->formatDuration($duration),
                    'view_count' => $item['statistics']['viewCount'] ?? 0
                ];
            }
        }
        
        return $videos;
    }
    
    /**
     * Make HTTP request to YouTube API
     */
    private function makeRequest($url) {
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_TIMEOUT, 10);
        
        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);
        
        if($httpCode == 200) {
            return json_decode($response, true);
        }
        
        return null;
    }
    
    /**
     * Convert ISO 8601 duration to seconds
     */
    private function convertDuration($isoDuration) {
        $interval = new DateInterval($isoDuration);
        $seconds = 0;
        
        $seconds += $interval->h * 3600;
        $seconds += $interval->i * 60;
        $seconds += $interval->s;
        
        return $seconds;
    }
    
    /**
     * Format duration to MM:SS or HH:MM:SS
     */
    private function formatDuration($seconds) {
        if($seconds >= 3600) {
            $hours = floor($seconds / 3600);
            $minutes = floor(($seconds % 3600) / 60);
            $secs = $seconds % 60;
            return sprintf("%02d:%02d:%02d", $hours, $minutes, $secs);
        } else {
            $minutes = floor($seconds / 60);
            $secs = $seconds % 60;
            return sprintf("%02d:%02d", $minutes, $secs);
        }
    }
}

// Handle API requests
$action = isset($_GET['action']) ? $_GET['action'] : '';
$youtube = new YouTubeAPI(YOUTUBE_API_KEY);

switch($action) {
    case 'search':
        $title = isset($_GET['title']) ? $_GET['title'] : '';
        $artist = isset($_GET['artist']) ? $_GET['artist'] : '';
        
        if($title) {
            $result = $youtube->searchSong($title, $artist);
            echo json_encode($result);
        } else {
            echo json_encode(['success' => false, 'message' => 'Title required']);
        }
        break;
        
    case 'trending':
        $region = isset($_GET['region']) ? $_GET['region'] : 'ID';
        $limit = isset($_GET['limit']) ? intval($_GET['limit']) : 10;
        $result = $youtube->getTrendingMusic($region, $limit);
        echo json_encode(['success' => true, 'videos' => $result]);
        break;
        
    case 'playlist':
        $query = isset($_GET['q']) ? $_GET['q'] : '';
        if($query) {
            $result = $youtube->searchPlaylist($query);
            echo json_encode(['success' => true, 'playlists' => $result]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Query required']);
        }
        break;
        
    case 'playlist_items':
        $playlistId = isset($_GET['playlist_id']) ? $_GET['playlist_id'] : '';
        if($playlistId) {
            $result = $youtube->getPlaylistItems($playlistId);
            echo json_encode(['success' => true, 'items' => $result]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Playlist ID required']);
        }
        break;
        
    default:
        echo json_encode(['success' => false, 'message' => 'Invalid action']);
}
?>
