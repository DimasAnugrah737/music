<?php
$apiKey = "AIzaSyB7zO0XRNdVahHK-kb8UyFLyDCBQMINDdI"; // GANTI!
$search = "love songs";

$url = "https://www.googleapis.com/youtube/v3/search?part=snippet&q=" . urlencode($search) . "&maxResults=5&type=video&key=" . $apiKey;

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

if ($httpCode == 200) {
    echo "✅ API KEY BERHASIL! Koneksi ke YouTube sukses.<br>";
    $data = json_decode($response, true);
    echo "Ditemukan " . count($data['items']) . " video:<br>";
    foreach($data['items'] as $video) {
        echo "- " . $video['snippet']['title'] . "<br>";
    }
} else {
    echo "❌ GAGAL! HTTP Error: " . $httpCode . "<br>";
    echo "Cek API Key kamu.";
}
?>
