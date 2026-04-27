<?php
// File: app/api/admin/api.php
header("Content-Type: application/json");
require_once __DIR__ . '/../../../config/database.php';
require_once __DIR__ . '/../../../config/youtube.php';

$action = $_GET['action'] ?? '';
$conn = getConnection();

function response($success, $data = null, $message = null) {
    echo json_encode(['success' => $success, 'data' => $data, 'message' => $message]);
    exit;
}

// Fungsi cerdas untuk extract ID dari URL YouTube (mendukung format ?si=...)
function getIDfromURL($url) {
    // Format: https://youtu.be/ic_Z3qZtKzI?si=eIJuaijaBvjbkGrm
    if (strpos($url, 'youtu.be/') !== false) {
        $parts = explode('/', $url);
        $id = end($parts);
        // Buang bagian ?si=... jika ada
        if (strpos($id, '?') !== false) {
            $id = explode('?', $id)[0];
        }
        return $id;
    }
    // Format: https://www.youtube.com/watch?v=ic_Z3qZtKzI&abc=...
    if (strpos($url, 'watch?v=') !== false) {
        parse_str(parse_url($url, PHP_URL_QUERY), $vars);
        return $vars['v'] ?? null;
    }
    // Format: https://www.youtube.com/embed/ic_Z3qZtKzI
    if (strpos($url, 'embed/') !== false) {
        $parts = explode('/', $url);
        $id = end($parts);
        if (strpos($id, '?') !== false) {
            $id = explode('?', $id)[0];
        }
        return $id;
    }
    return $url; // Jika sudah ID bersih, biarkan saja
}

switch($action) {
    case 'stats':
        $resSongs = $conn->query("SELECT COUNT(*) FROM songs");
        $resUsers = $conn->query("SELECT COUNT(*) FROM users");
        $resPlays = $conn->query("SELECT SUM(plays) FROM songs");
        
        // Ambil 5 lagu teratas
        $resTop = $conn->query("SELECT title, plays FROM songs ORDER BY plays DESC LIMIT 5");
        $topSongs = [];
        while($row = $resTop->fetch_assoc()) $topSongs[] = $row;

        response(true, [
            'total_songs' => (int)$resSongs->fetch_row()[0],
            'total_users' => (int)$resUsers->fetch_row()[0],
            'total_plays' => (int)$resPlays->fetch_row()[0] ?? 0,
            'top_songs' => $topSongs
        ]);
        break;

    case 'list_songs':
        $res = $conn->query("SELECT s.*, a.name as artist_name, g.name as genre_name FROM songs s LEFT JOIN artists a ON s.artist_id = a.id LEFT JOIN genres g ON s.genre_id = g.id ORDER BY s.created_at DESC");
        $songs = [];
        while($row = $res->fetch_assoc()) $songs[] = $row;
        response(true, $songs);
        break;

    case 'add_youtube':
        $urlInput = $_POST['video_id'] ?? '';
        if(!$urlInput) response(false, null, 'YouTube Link or ID required');

        $videoId = getIDfromURL($urlInput);
        if(!$videoId) response(false, null, 'Link tidak valid');

        $ytData = fetchYouTubeAPI("https://www.googleapis.com/youtube/v3/videos?part=snippet,contentDetails,statistics&id=$videoId");
        
        if($ytData && isset($ytData['items'][0])) {
            $item = $ytData['items'][0];
            $title = $conn->real_escape_string($item['snippet']['title']);
            $artist_id = (int)($_POST['artist_id'] ?? 1);
            $genre_id = (int)($_POST['genre_id'] ?? 1);
            
            $sql = "INSERT INTO songs (title, youtube_video_id, artist_id, genre_id, is_youtube, plays, created_at) 
                    VALUES ('$title', '$videoId', $artist_id, $genre_id, 1, 0, NOW())";
            
            if($conn->query($sql)) response(true, null, 'Lagu berhasil ditambahkan');
            else response(false, null, 'Database Error: ' . $conn->error);
        }
        response(false, null, 'Video ID tidak valid');
        break;

    case 'edit_song':
        $id = (int)($_POST['id'] ?? 0);
        $title = $conn->real_escape_string($_POST['title'] ?? '');
        $artist_id = (int)($_POST['artist_id'] ?? 1);
        $genre_id = (int)($_POST['genre_id'] ?? 0);
        
        if(!$id || !$title) response(false, null, 'ID and Title are required');
        
        $genre_sql = $genre_id ? ", genre_id = $genre_id" : "";
        $sql = "UPDATE songs SET title = '$title', artist_id = $artist_id$genre_sql WHERE id = $id";
        if($conn->query($sql)) response(true, null, 'Lagu berhasil diperbarui');
        response(false, null, 'Database Error: ' . $conn->error);
        break;

    case 'delete_song':
        $id = (int)($_GET['id'] ?? 0);
        if($conn->query("DELETE FROM songs WHERE id = $id")) response(true);
        response(false, null, 'Gagal menghapus');
        break;

    case 'list_users':
        $res = $conn->query("SELECT id, username, role, created_at FROM users ORDER BY created_at DESC");
        $users = [];
        while($row = $res->fetch_assoc()) $users[] = $row;
        response(true, $users);
        break;

    case 'delete_user':
        $id = (int)($_GET['id'] ?? 0);
        
        // Ambil role user dulu untuk proteksi
        $stmt = $conn->prepare("SELECT role FROM users WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $userRole = $stmt->get_result()->fetch_assoc()['role'] ?? '';

        if($id === (int)($_SESSION['user_id'] ?? 0)) {
            response(false, null, 'Keamanan: Anda tidak dapat menghapus akun Anda sendiri!');
        }
        
        if($conn->query("DELETE FROM users WHERE id = $id")) response(true, null, 'User berhasil dihapus');
        response(false, null, 'Gagal menghapus user');
        break;

    case 'list_artists':
        $res = $conn->query("SELECT * FROM artists ORDER BY id ASC");
        $artists = [];
        while($row = $res->fetch_assoc()) $artists[] = $row;
        response(true, $artists);
        break;

    case 'add_artist':
        $id = (int)($_POST['id'] ?? 0);
        $name = $conn->real_escape_string($_POST['name'] ?? '');
        $bio = $conn->real_escape_string($_POST['bio'] ?? '');
        $photo = $conn->real_escape_string($_POST['photo'] ?? '');
        if(!$name) response(false, null, 'Artist name is required');
        
        $sql = $id > 0 
            ? "INSERT INTO artists (id, name, bio, photo) VALUES ($id, '$name', '$bio', '$photo')"
            : "INSERT INTO artists (name, bio, photo) VALUES ('$name', '$bio', '$photo')";
            
        if($conn->query($sql)) response(true, ['id' => $conn->insert_id ?: $id], 'Artis berhasil ditambahkan');
        response(false, null, 'Database Error: ' . $conn->error);
        break;

    case 'edit_artist':
        $old_id = (int)($_POST['old_id'] ?? 0);
        $id = (int)($_POST['id'] ?? 0);
        $name = $conn->real_escape_string($_POST['name'] ?? '');
        $bio = $conn->real_escape_string($_POST['bio'] ?? '');
        $photo = $conn->real_escape_string($_POST['photo'] ?? '');
        if(!$old_id || !$name || !$id) response(false, null, 'ID and Name are required');
        
        $sql = "UPDATE artists SET id = $id, name = '$name', bio = '$bio', photo = '$photo' WHERE id = $old_id";
        if($conn->query($sql)) response(true, null, 'Artis berhasil diperbarui');
        response(false, null, 'Database Error: ' . $conn->error);
        break;

    case 'delete_artist':
        $id = (int)($_GET['id'] ?? 0);
        if($conn->query("DELETE FROM artists WHERE id = $id")) response(true);
        response(false, null, 'Gagal menghapus artis');
        break;

    case 'reports':
        // Top 10 Played Songs
        $resTop = $conn->query("SELECT s.title, s.plays, a.name as artist 
                              FROM songs s 
                              LEFT JOIN artists a ON s.artist_id = a.id 
                              ORDER BY s.plays DESC LIMIT 10");
        $topSongs = [];
        while($row = $resTop->fetch_assoc()) $topSongs[] = $row;

        // Genre Distribution
        $resGenre = $conn->query("SELECT g.name as genre, COUNT(s.id) as count 
                                FROM genres g 
                                LEFT JOIN songs s ON g.id = s.genre_id 
                                GROUP BY g.id ORDER BY count DESC LIMIT 5");
        $genres = [];
        while($row = $resGenre->fetch_assoc()) $genres[] = $row;

        // Artist Distribution
        $resArtist = $conn->query("SELECT a.name as artist, COUNT(s.id) as count 
                                 FROM artists a 
                                 LEFT JOIN songs s ON a.id = s.artist_id 
                                 GROUP BY a.id ORDER BY count DESC LIMIT 5");
        $artists = [];
        while($row = $resArtist->fetch_assoc()) $artists[] = $row;

        // Growth (Last 6 Months)
        $resGrowth = $conn->query("SELECT DATE_FORMAT(created_at, '%b %Y') as month, COUNT(id) as count 
                                 FROM songs 
                                 GROUP BY DATE_FORMAT(created_at, '%Y-%m') 
                                 ORDER BY created_at DESC LIMIT 6");
        $growth = [];
        while($row = $resGrowth->fetch_assoc()) $growth[] = $row;

        response(true, [
            'top_played' => $topSongs,
            'genres' => $genres,
            'artists' => $artists,
            'growth' => array_reverse($growth)
        ]);
        break;

    case 'list_genres':
        $res = $conn->query("SELECT * FROM genres ORDER BY id ASC");
        $genres = [];
        while($row = $res->fetch_assoc()) $genres[] = $row;
        response(true, $genres);
        break;

    case 'add_genre':
        $id = (int)($_POST['id'] ?? 0);
        $name = $conn->real_escape_string(trim($_POST['name'] ?? ''));
        $description = $conn->real_escape_string(trim($_POST['description'] ?? ''));
        if(!$name) response(false, null, 'Genre name is required');
        // Cek duplikat
        $exists = $conn->query("SELECT id FROM genres WHERE name = '$name'")->fetch_assoc();
        if($exists) response(false, null, 'Genre dengan nama ini sudah ada');
        
        $sql = $id > 0 
            ? "INSERT INTO genres (id, name, description) VALUES ($id, '$name', '$description')"
            : "INSERT INTO genres (name, description) VALUES ('$name', '$description')";
            
        if($conn->query($sql)) response(true, ['id' => $conn->insert_id ?: $id], 'Genre berhasil ditambahkan');
        response(false, null, 'Database Error: ' . $conn->error);
        break;

    case 'edit_genre':
        $old_id = (int)($_POST['old_id'] ?? 0);
        $id = (int)($_POST['id'] ?? 0);
        $name = $conn->real_escape_string(trim($_POST['name'] ?? ''));
        $description = $conn->real_escape_string(trim($_POST['description'] ?? ''));
        if(!$old_id || !$id || !$name) response(false, null, 'ID and name are required');
        $sql = "UPDATE genres SET id = $id, name = '$name', description = '$description' WHERE id = $old_id";
        if($conn->query($sql)) response(true, null, 'Genre berhasil diperbarui');
        response(false, null, 'Database Error: ' . $conn->error);
        break;

    case 'delete_genre':
        $id = (int)($_GET['id'] ?? 0);
        // Cek apakah genre masih dipakai
        $used = $conn->query("SELECT COUNT(*) FROM songs WHERE genre_id = $id")->fetch_row()[0];
        if($used > 0) response(false, null, "Genre ini masih digunakan oleh $used lagu. Pindahkan lagu terlebih dahulu.");
        if($conn->query("DELETE FROM genres WHERE id = $id")) response(true, null, 'Genre berhasil dihapus');
        response(false, null, 'Gagal menghapus genre');
        break;

    default:
        response(false, null, 'Action not found');
}
?>
