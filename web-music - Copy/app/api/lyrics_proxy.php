<?php
// File: app/api/lyrics_proxy.php
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");

$artist = $_GET['artist'] ?? '';
$title = $_GET['title'] ?? '';

if (empty($artist) || empty($title)) {
    echo json_encode(['success' => false, 'message' => 'Missing artist or title']);
    exit;
}

// Helper to clean names
function clean($str) {
    // Menghapus (FEAT. ...), (OFFICIAL VIDEO), dan sejenisnya agar pencarian akurat
    $str = preg_replace('/\s*[\(\[].*?[\)\]]/i', '', $str);
    $str = preg_replace('/\s+(feat|ft|featuring|remix|lyrics)\.?\s+.*$/i', '', $str);
    return trim($str);
}

$artist = clean($artist);
$title = clean($title);

$sources = [
    'LRCLibSearch' => function($a, $t) {
        // LRCLib: Sumber nomor satu untuk lirik Synced (berjalan sesuai lagu)
        $q = urlencode(trim("$a $t"));
        $url = "https://lrclib.net/api/search?q=" . $q;
        $res = @file_get_contents($url, false, stream_context_create(["http" => ["timeout" => 5]]));
        if ($res) {
            $data = json_decode($res, true);
            if (!empty($data) && is_array($data)) {
                // Cari hasil yang namanya paling cocok secara fuzzy atau ambil pertama
                $best = $data[0]; 
                if (!empty($best['syncedLyrics'])) return ['type' => 'synced', 'content' => $best['syncedLyrics'], 'source' => 'LRCLib Synced (' . $best['artistName'] . ')'];
                if (!empty($best['plainLyrics'])) return ['type' => 'plain', 'content' => $best['plainLyrics'], 'source' => 'LRCLib Database (' . $best['artistName'] . ')'];
            }
        }
        return null;
    },
    'GeniusSearch' => function($a, $t) {
        // Genius: Database lirik terbesar dan terupdate
        $q = urlencode("$a $t");
        $url = "https://genius.com/api/search/multi?q=$q";
        $res = @file_get_contents($url, false, stream_context_create(["http" => ["header" => "User-Agent: Mozilla/5.0\r\n", "timeout" => 5]]));
        if($res) {
            $json = json_decode($res, true);
            $sections = $json['response']['sections'] ?? [];
            foreach($sections as $sec) {
                if($sec['type'] === 'song') {
                    $songUrl = $sec['hits'][0]['result']['url'] ?? '';
                    if($songUrl) {
                        $html = @file_get_contents($songUrl, false, stream_context_create(["http" => ["timeout" => 5, "header" => "User-Agent: Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/91.0.4472.124 Safari/537.36\r\n"]]));
                        if($html) {
                            // Mencari lirik di div yang class-nya mengandung 'Lyrics__Container' atau sejenisnya
                            if(preg_match_all('/<div[^>]*class="Lyrics__Container[^"]*"[^>]*>(.*?)<\/div>/s', $html, $matches)) {
                                $content = implode("\n", array_map(fn($m) => strip_tags(str_replace('<br>', "\n", $m)), $matches[1]));
                                return ['type' => 'plain', 'content' => trim($content), 'source' => 'Genius.com'];
                            }
                        }
                    }
                }
            }
        }
        return null;
    },
    'GoogleScrape' => function($a, $t) {
        // Google Search Box Scraper (Fallback jika Genius/LRCLib gagal)
        $q = urlencode("$a $t lirik");
        $url = "https://www.google.com/search?q=$q&hl=id";
        $opts = ["http" => ["header" => "User-Agent: Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/91.4472.124 Safari/537.36\r\n", "timeout" => 5]];
        $html = @file_get_contents($url, false, stream_context_create($opts));
        if ($html) {
            // Pola 1: Lirik Google Box Modern
            if (preg_match('/<div[^>]*data-lyric-body="true"[^>]*>(.*?)<\/div>/s', $html, $matches)) {
                $content = strip_tags(preg_replace('/<br\s*\/?>/i', "\n", $matches[1]));
                return ['type' => 'plain', 'content' => trim($content), 'source' => 'Google Lyrics Box'];
            }
            // Pola 2: Versi lebih sederhana (class Bne71v S3v9rd dDoNo)
            if (preg_match('/<div[^>]*class="Bne71v s3v9rd AP7Wnd"[^>]*>(.*?)<\/div>/s', $html, $matches)) {
                 $content = strip_tags(preg_replace('/<br\s*\/?>/i', "\n", $matches[1]));
                 return ['type' => 'plain', 'content' => trim($content), 'source' => 'Google Search Result'];
            }
        }
        return null;
    }
];

foreach ($sources as $name => $fetch) {
    try {
        $result = $fetch($artist, $title);
        if ($result && !empty($result['content'])) {
            echo json_encode(['success' => true, 'data' => $result]);
            exit;
        }
    } catch (\Exception $e) {}
}

echo json_encode(['success' => false, 'message' => 'Lyrics not found in any source']);
