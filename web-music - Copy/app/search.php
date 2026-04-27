<?php
session_start();
require_once 'config/database.php';

$database = new Database();
$db = $database->getConnection();

// AMBIL SEMUA PARAMETER SEARCH
$search = isset($_GET['search']) ? $_GET['search'] : '';
$genre = isset($_GET['genre']) ? $_GET['genre'] : '';
$sort = isset($_GET['sort']) ? $_GET['sort'] : 'terbaru';

// 🔥 QUERY UNTUK TAMPIL SEMUA LAGU (TANPA KONDISI)
$query = "SELECT s.*, 
          a.name as artist_name, 
          al.title as album_title, 
          al.cover_image,
          g.name as genre_name 
          FROM songs s 
          LEFT JOIN artists a ON s.artist_id = a.id 
          LEFT JOIN albums al ON s.album_id = al.id 
          LEFT JOIN genres g ON s.genre_id = g.id 
          WHERE 1=1";  // 1=1 biar gampang nambah kondisi

$params = [];

// 🔍 TAMBAH KONDISI SEARCH (JIKA ADA)
if (!empty($search)) {
    $query .= " AND (s.title LIKE :search 
                    OR a.name LIKE :search 
                    OR al.title LIKE :search 
                    OR g.name LIKE :search)";
    $params[':search'] = "%$search%";
}

// 🎸 TAMBAH FILTER GENRE (JIKA ADA)
if (!empty($genre)) {
    $query .= " AND g.id = :genre";
    $params[':genre'] = $genre;
}

// 📊 SORTING
switch($sort) {
    case 'populer':
        $query .= " ORDER BY s.plays DESC";
        break;
    case 'judul_az':
        $query .= " ORDER BY s.title ASC";
        break;
    case 'judul_za':
        $query .= " ORDER BY s.title DESC";
        break;
    case 'lama':
        $query .= " ORDER BY s.created_at ASC";
        break;
    case 'terbaru':
    default:
        $query .= " ORDER BY s.created_at DESC";
        break;
}

$stmt = $db->prepare($query);

// Bind parameters
foreach($params as $key => $value) {
    $stmt->bindValue($key, $value);
}

$stmt->execute();
$songs = $stmt->fetchAll(PDO::FETCH_ASSOC);

// 📊 HITUNG TOTAL LAGU
$total_songs = count($songs);

// 🎸 AMBIL SEMUA GENRE UNTUK FILTER
$genres = $db->query("SELECT * FROM genres ORDER BY name")->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Search Music - <?php echo $total_songs; ?> Songs</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        /* SPOTIFY THEME - SIDEBAR & MAIN */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background: #000000;
            color: #ffffff;
        }

        .spotify-container {
            display: flex;
            height: 100vh;
            overflow: hidden;
        }

        /* SIDEBAR */
        .sidebar {
            width: 240px;
            background: #000000;
            padding: 24px 12px;
            display: flex;
            flex-direction: column;
            flex-shrink: 0;
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 0 12px;
            margin-bottom: 24px;
        }

        .logo i {
            font-size: 32px;
            color: #1DB954;
        }

        .logo span {
            font-size: 20px;
            font-weight: 700;
        }

        .nav-item {
            display: flex;
            align-items: center;
            gap: 16px;
            padding: 12px 16px;
            color: #b3b3b3;
            border-radius: 4px;
            transition: all 0.2s;
            text-decoration: none;
        }

        .nav-item i {
            font-size: 20px;
        }

        .nav-item span {
            font-size: 14px;
            font-weight: 600;
        }

        .nav-item:hover, .nav-item.active {
            color: #ffffff;
            background: rgba(255,255,255,0.1);
        }

        .playlists {
            margin-top: 24px;
            padding: 0 12px;
        }

        .playlists h3 {
            color: #b3b3b3;
            font-size: 12px;
            letter-spacing: 1px;
            margin-bottom: 16px;
        }

        .playlist-item {
            display: flex;
            align-items: center;
            gap: 16px;
            padding: 8px 16px;
            color: #b3b3b3;
            text-decoration: none;
            border-radius: 4px;
        }

        .playlist-item:hover {
            color: #ffffff;
            background: rgba(255,255,255,0.1);
        }

        /* MAIN CONTENT */
        .main-content {
            flex: 1;
            background: linear-gradient(180deg, #1a1e2a 0%, #121212 100%);
            overflow-y: auto;
        }

        /* HEADER */
        .spotify-header {
            position: sticky;
            top: 0;
            z-index: 100;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 16px 32px;
            background: rgba(0,0,0,0.5);
            backdrop-filter: blur(10px);
        }

        .nav-buttons {
            display: flex;
            gap: 16px;
        }

        .nav-btn {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            background: rgba(0,0,0,0.7);
            border: none;
            color: #ffffff;
            cursor: pointer;
        }

        .search-bar {
            flex: 0.5;
            display: flex;
            align-items: center;
            background: rgba(255,255,255,0.1);
            border-radius: 500px;
            padding: 6px 12px;
            border: 1px solid transparent;
        }

        .search-bar:hover {
            background: rgba(255,255,255,0.15);
        }

        .search-bar i {
            color: #b3b3b3;
            margin-right: 8px;
        }

        .search-bar input {
            flex: 1;
            background: transparent;
            border: none;
            color: #ffffff;
            font-size: 14px;
            outline: none;
        }

        .search-bar input::placeholder {
            color: #b3b3b3;
        }

        .user-menu {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .login-btn {
            color: #b3b3b3;
            font-weight: 600;
            font-size: 14px;
            padding: 8px 16px;
            text-decoration: none;
        }

        .signup-btn {
            background: #ffffff;
            color: #000000;
            font-weight: 600;
            font-size: 14px;
            padding: 8px 16px;
            border-radius: 500px;
            text-decoration: none;
        }

        /* CONTENT */
        .content {
            padding: 0 32px 100px 32px;
        }

        /* SEARCH HEADER */
        .search-header {
            margin: 24px 0 32px 0;
        }

        .search-header h1 {
            font-size: 48px;
            font-weight: 700;
            margin-bottom: 8px;
            background: linear-gradient(135deg, #fff, #1DB954);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .search-stats {
            color: #b3b3b3;
            font-size: 14px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .search-stats i {
            color: #1DB954;
        }

        /* FILTER SECTION */
        .filter-section {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 24px;
            flex-wrap: wrap;
            gap: 16px;
        }

        .genre-filters {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
        }

        .genre-btn {
            background: rgba(255,255,255,0.1);
            border: none;
            color: #ffffff;
            padding: 8px 16px;
            border-radius: 500px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s;
            text-decoration: none;
        }

        .genre-btn:hover {
            background: rgba(255,255,255,0.2);
        }

        .genre-btn.active {
            background: #1DB954;
            color: #000000;
        }

        .sort-select {
            background: rgba(255,255,255,0.1);
            border: none;
            color: #ffffff;
            padding: 8px 16px;
            border-radius: 500px;
            font-size: 14px;
            cursor: pointer;
            outline: none;
        }

        .sort-select option {
            background: #282828;
            color: #ffffff;
        }

        /* SONGS GRID */
        .songs-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(180px, 1fr));
            gap: 24px;
            margin-top: 20px;
        }

        .song-card {
            background: rgba(255,255,255,0.1);
            padding: 16px;
            border-radius: 6px;
            transition: all 0.3s;
            cursor: pointer;
            position: relative;
        }

        .song-card:hover {
            background: rgba(255,255,255,0.2);
        }

        .song-card:hover .play-btn {
            opacity: 1;
            transform: translateY(0);
        }

        .card-img {
            position: relative;
            margin-bottom: 16px;
        }

        .card-img img {
            width: 100%;
            aspect-ratio: 1;
            object-fit: cover;
            border-radius: 6px;
            box-shadow: 0 8px 24px rgba(0,0,0,0.5);
        }

        .play-btn {
            position: absolute;
            bottom: 8px;
            right: 8px;
            width: 48px;
            height: 48px;
            border-radius: 50%;
            background: #1DB954;
            border: none;
            color: #000000;
            font-size: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            opacity: 0;
            transform: translateY(8px);
            transition: all 0.3s;
            box-shadow: 0 8px 16px rgba(0,0,0,0.3);
        }

        .play-btn:hover {
            background: #1ed760;
            transform: scale(1.05);
        }

        .card-info h3 {
            font-size: 16px;
            font-weight: 600;
            margin-bottom: 4px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .card-info p {
            color: #b3b3b3;
            font-size: 14px;
            margin-bottom: 4px;
        }

        .card-info .genre-tag {
            display: inline-block;
            background: rgba(29, 185, 84, 0.2);
            color: #1DB954;
            padding: 2px 8px;
            border-radius: 500px;
            font-size: 12px;
            margin-top: 4px;
        }

        /* EMPTY STATE */
        .empty-state {
            text-align: center;
            padding: 60px 0;
            grid-column: 1/-1;
        }

        .empty-state i {
            font-size: 64px;
            color: #b3b3b3;
            margin-bottom: 16px;
        }

        .empty-state h2 {
            font-size: 24px;
            margin-bottom: 8px;
            color: #fff;
        }

        .empty-state p {
            color: #b3b3b3;
        }

        .clear-search {
            display: inline-block;
            margin-top: 16px;
            padding: 8px 24px;
            background: #1DB954;
            color: #000000;
            text-decoration: none;
            border-radius: 500px;
            font-weight: 600;
        }

        /* NOW PLAYING BAR */
        .now-playing-bar {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            height: 90px;
            background: #181818;
            border-top: 1px solid #282828;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 16px;
            z-index: 1000;
        }

        @media (max-width: 768px) {
            .sidebar { display: none; }
            .search-bar { width: 100%; }
            .songs-grid { grid-template-columns: repeat(2, 1fr); }
            .search-header h1 { font-size: 32px; }
        }
    </style>
</head>
<body>
    <div class="spotify-container">
        <!-- SIDEBAR -->
        <div class="sidebar">
            <div class="logo">
                <i class="fas fa-music"></i>
                <span>Web Music</span>
            </div>
            
            <div style="margin-top: 24px;">
                <a href="index.php" class="nav-item">
                    <i class="fas fa-home"></i>
                    <span>Home</span>
                </a>
                <a href="search.php" class="nav-item active">
                    <i class="fas fa-search"></i>
                    <span>Search</span>
                </a>
                <a href="#" class="nav-item">
                    <i class="fas fa-library"></i>
                    <span>Your Library</span>
                </a>
            </div>

            <div class="playlists">
                <h3>PLAYLISTS</h3>
                <a href="#" class="playlist-item">
                    <i class="fas fa-plus-circle"></i>
                    <span>Create Playlist</span>
                </a>
                <a href="#" class="playlist-item">
                    <i class="fas fa-heart"></i>
                    <span>Liked Songs</span>
                </a>
            </div>
        </div>

        <!-- MAIN CONTENT -->
        <div class="main-content">
            <!-- HEADER -->
            <header class="spotify-header">
                <div class="nav-buttons">
                    <button class="nav-btn" onclick="history.back()">
                        <i class="fas fa-chevron-left"></i>
                    </button>
                    <button class="nav-btn" onclick="history.forward()">
                        <i class="fas fa-chevron-right"></i>
                    </button>
                </div>
                
                <div class="search-bar">
                    <i class="fas fa-search"></i>
                    <form method="GET" action="" style="flex: 1;">
                        <input type="text" name="search" placeholder="Search songs, artists, albums..." 
                               value="<?php echo htmlspecialchars($search); ?>" autofocus>
                    </form>
                </div>

                <div class="user-menu">
                    <?php if(isset($_SESSION['user_id'])): ?>
                        <span style="color: #fff;">Hi, <?php echo $_SESSION['username']; ?></span>
                        <a href="admin/logout.php" class="login-btn">Logout</a>
                    <?php else: ?>
                        <a href="admin/login.php" class="login-btn">Log in</a>
                        <a href="register.php" class="signup-btn">Sign up</a>
                    <?php endif; ?>
                </div>
            </header>

            <!-- CONTENT -->
            <div class="content">
                <!-- SEARCH HEADER -->
                <div class="search-header">
                    <h1>
                        <?php if(!empty($search)): ?>
                            "<?php echo htmlspecialchars($search); ?>"
                        <?php elseif(!empty($genre)): ?>
                            <?php 
                                $genre_name = '';
                                foreach($genres as $g) {
                                    if($g['id'] == $genre) $genre_name = $g['name'];
                                }
                                echo $genre_name . ' Music';
                            ?>
                        <?php else: ?>
                            Browse All Songs
                        <?php endif; ?>
                    </h1>
                    <div class="search-stats">
                        <i class="fas fa-music"></i>
                        <span><?php echo $total_songs; ?> songs found</span>
                    </div>
                </div>

                <!-- FILTER SECTION -->
                <div class="filter-section">
                    <div class="genre-filters">
                        <a href="?<?php echo $search ? 'search='.urlencode($search).'&' : ''; ?>" 
                           class="genre-btn <?php echo empty($genre) ? 'active' : ''; ?>">
                            All
                        </a>
                        <?php foreach($genres as $g): ?>
                            <a href="?<?php 
                                echo $search ? 'search='.urlencode($search).'&' : '';
                                echo 'genre='.$g['id']; 
                                echo $sort ? '&sort='.$sort : '';
                            ?>" class="genre-btn <?php echo $genre == $g['id'] ? 'active' : ''; ?>">
                                <?php echo $g['name']; ?>
                            </a>
                        <?php endforeach; ?>
                    </div>

                    <form method="GET" action="" id="sortForm">
                        <?php if($search): ?>
                            <input type="hidden" name="search" value="<?php echo htmlspecialchars($search); ?>">
                        <?php endif; ?>
                        <?php if($genre): ?>
                            <input type="hidden" name="genre" value="<?php echo $genre; ?>">
                        <?php endif; ?>
                        <select name="sort" class="sort-select" onchange="this.form.submit()">
                            <option value="terbaru" <?php echo $sort == 'terbaru' ? 'selected' : ''; ?>>Terbaru</option>
                            <option value="populer" <?php echo $sort == 'populer' ? 'selected' : ''; ?>>Populer</option>
                            <option value="judul_az" <?php echo $sort == 'judul_az' ? 'selected' : ''; ?>>Judul A-Z</option>
                            <option value="judul_za" <?php echo $sort == 'judul_za' ? 'selected' : ''; ?>>Judul Z-A</option>
                            <option value="lama" <?php echo $sort == 'lama' ? 'selected' : ''; ?>>Terlama</option>
                        </select>
                    </form>
                </div>

                <!-- SONGS GRID - SEMUA LAGU MUNCUL DISINI -->
                <?php if($total_songs > 0): ?>
                    <div class="songs-grid">
                        <?php foreach($songs as $song): ?>
                            <div class="song-card" onclick="playSong('<?php echo $song['file_path']; ?>', '<?php echo addslashes($song['title']); ?>', '<?php echo addslashes($song['artist_name']); ?>')">
                                <div class="card-img">
                                    <img src="<?php echo $song['cover_image'] ?? 'https://images.unsplash.com/photo-1470225620780-dba8ba36b745?w=300&h=300&fit=crop'; ?>" 
                                         alt="<?php echo $song['title']; ?>">
                                    <button class="play-btn">
                                        <i class="fas fa-play"></i>
                                    </button>
                                </div>
                                <div class="card-info">
                                    <h3><?php echo htmlspecialchars($song['title']); ?></h3>
                                    <p><?php echo htmlspecialchars($song['artist_name']); ?></p>
                                    <?php if($song['genre_name']): ?>
                                        <span class="genre-tag"><?php echo $song['genre_name']; ?></span>
                                    <?php endif; ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <!-- EMPTY STATE -->
                    <div class="empty-state">
                        <i class="fas fa-search"></i>
                        <h2>No songs found</h2>
                        <p>Try another search or clear the filter</p>
                        <a href="search.php" class="clear-search">
                            <i class="fas fa-times"></i> Clear Search
                        </a>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- NOW PLAYING BAR -->
        <div class="now-playing-bar" id="nowPlayingBar" style="display: none;">
            <div style="display: flex; align-items: center; gap: 16px; width: 30%;">
                <div class="now-playing-img">
                    <img id="currentSongImg" src="https://images.unsplash.com/photo-1470225620780-dba8ba36b745?w=56&h=56&fit=crop" 
                         alt="Now playing" style="width: 56px; height: 56px; border-radius: 4px;">
                </div>
                <div style="display: flex; flex-direction: column;">
                    <span id="currentSongTitle" style="font-size: 14px; font-weight: 600;">Select a song</span>
                    <span id="currentSongArtist" style="font-size: 12px; color: #b3b3b3;">-</span>
                </div>
            </div>

            <div style="width: 40%; display: flex; flex-direction: column; align-items: center; gap: 8px;">
                <div style="display: flex; align-items: center; gap: 16px;">
                    <button class="control-btn" style="background: none; border: none; color: #b3b3b3; cursor: pointer;">
                        <i class="fas fa-random"></i>
                    </button>
                    <button class="control-btn" style="background: none; border: none; color: #b3b3b3; cursor: pointer;">
                        <i class="fas fa-step-backward"></i>
                    </button>
                    <button class="control-btn play-pause" id="playPauseBtn" 
                            style="background: none; border: none; color: white; font-size: 32px; cursor: pointer;">
                        <i class="fas fa-play-circle"></i>
                    </button>
                    <button class="control-btn" style="background: none; border: none; color: #b3b3b3; cursor: pointer;">
                        <i class="fas fa-step-forward"></i>
                    </button>
                    <button class="control-btn" style="background: none; border: none; color: #b3b3b3; cursor: pointer;">
                        <i class="fas fa-redo-alt"></i>
                    </button>
                </div>
                <div style="width: 100%; display: flex; align-items: center; gap: 8px;">
                    <span style="font-size: 12px; color: #b3b3b3;" id="currentTime">0:00</span>
                    <div style="flex: 1; height: 4px; background: #535353; border-radius: 2px; cursor: pointer;" 
                         onclick="seek(event)">
                        <div id="progress" style="height: 4px; background: #1DB954; border-radius: 2px; width: 0%;"></div>
                    </div>
                    <span style="font-size: 12px; color: #b3b3b3;" id="totalTime">0:00</span>
                </div>
            </div>

            <div style="width: 30%; display: flex; justify-content: flex-end; gap: 16px;">
                <button class="control-btn" style="background: none; border: none; color: #b3b3b3; cursor: pointer;">
                    <i class="fas fa-volume-up"></i>
                </button>
            </div>
        </div>
    </div>

    <audio id="audioPlayer" style="display: none;"></audio>

    <script>
        // AUDIO PLAYER FUNCTION
        let audioPlayer = document.getElementById('audioPlayer');
        let nowPlayingBar = document.getElementById('nowPlayingBar');
        let playPauseBtn = document.getElementById('playPauseBtn');
        let progress = document.getElementById('progress');
        let currentTimeSpan = document.getElementById('currentTime');
        let totalTimeSpan = document.getElementById('totalTime');
        let currentSongTitle = document.getElementById('currentSongTitle');
        let currentSongArtist = document.getElementById('currentSongArtist');

        // PLAY SONG FUNCTION
        function playSong(filePath, title, artist) {
            audioPlayer.src = filePath;
            audioPlayer.play();
            nowPlayingBar.style.display = 'flex';
            playPauseBtn.innerHTML = '<i class="fas fa-pause-circle"></i>';
            
            // Update now playing info
            currentSongTitle.textContent = title || 'Unknown Title';
            currentSongArtist.textContent = artist || 'Unknown Artist';
        }

        // PLAY/PAUSE TOGGLE
        playPauseBtn.addEventListener('click', function() {
            if (audioPlayer.paused) {
                audioPlayer.play();
                playPauseBtn.innerHTML = '<i class="fas fa-pause-circle"></i>';
            } else {
                audioPlayer.pause();
                playPauseBtn.innerHTML = '<i class="fas fa-play-circle"></i>';
            }
        });

        // UPDATE PROGRESS BAR
        audioPlayer.addEventListener('timeupdate', function() {
            if (audioPlayer.duration) {
                const percent = (audioPlayer.currentTime / audioPlayer.duration) * 100;
                progress.style.width = percent + '%';
                currentTimeSpan.textContent = formatTime(audioPlayer.currentTime);
                totalTimeSpan.textContent = formatTime(audioPlayer.duration);
            }
        });

        // SEEK FUNCTION
        function seek(e) {
            const container = e.currentTarget;
            const width = container.clientWidth;
            const clickX = e.offsetX;
            const duration = audioPlayer.duration;
            audioPlayer.currentTime = (clickX / width) * duration;
        }

        // FORMAT TIME
        function formatTime(seconds) {
            if (isNaN(seconds)) return '0:00';
            const mins = Math.floor(seconds / 60);
            const secs = Math.floor(seconds % 60);
            return `${mins}:${secs.toString().padStart(2, '0')}`;
        }

        // KEYBOARD SHORTCUT
        document.addEventListener('keydown', function(e) {
            if (e.code === 'Space' && e.target.tagName !== 'INPUT') {
                e.preventDefault();
                playPauseBtn.click();
            }
        });
    </script>
</body>
</html>
