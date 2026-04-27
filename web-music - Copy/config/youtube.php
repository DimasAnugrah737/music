<?php
// YouTube API Configuration
define('YOUTUBE_API_KEY', 'AIzaSyB7zO0XRNdVahHK-kb8UyFLyDCBQMINDdI');

/**
 * Fetch data from YouTube API
 */
function fetchYouTubeAPI($url) {
    if (strpos($url, 'key=') === false) {
        $url .= (strpos($url, '?') === false ? '?' : '&') . 'key=' . YOUTUBE_API_KEY;
    }
    
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    curl_setopt($ch, CURLOPT_TIMEOUT, 30);
    // Add referer to avoid some restriction issues
    curl_setopt($ch, CURLOPT_REFERER, 'http://localhost/web-music/');
    
    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    
    $decoded = json_decode($response, true);
    
    if ($httpCode == 200) {
        return $decoded;
    }
    
    return [
        'error_code' => $httpCode, 
        'raw_response' => $response,
        'message' => $decoded['error']['message'] ?? 'Unknown Error'
    ];
}
?>
