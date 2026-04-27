<?php
// admin/add_music.php
session_start();
require_once '../../../config/database.php';

if(!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$database = new Database();
$db = $database->getConnection();

$message = '';
$error = '';

// Get artists, albums, genres for dropdowns
$artists = $db->query("SELECT * FROM artists ORDER BY name")->fetchAll(PDO::FETCH_ASSOC);
$albums = $db->query("SELECT * FROM albums ORDER BY title")->fetchAll(PDO::FETCH_ASSOC);
$genres = $db->query("SELECT * FROM genres ORDER BY name")->fetchAll(PDO::FETCH_ASSOC);

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = $_POST['title'];
    $artist_id = $_POST['artist_id'];
    $album_id = $_POST['album_id'];
    $genre_id = $_POST['genre_id'];
    $duration = $_POST['duration'];
    
    // Handle file upload
    $target_dir = "../uploads/";
    $file_name = time() . '_' . basename($_FILES["audio_file"]["name"]);
    $target_file = $target_dir . $file_name;
    
    if(move_uploaded_file($_FILES["audio_file"]["tmp_name"], $target_file)) {
        $query = "INSERT INTO songs (title, artist_id, album_id, genre_id, duration, file_path) 
                  VALUES (:title, :artist_id, :album_id, :genre_id, :duration, :file_path)";
        
        $stmt = $db->prepare($query);
        $stmt->bindParam(':title', $title);
        $stmt->bindParam(':artist_id', $artist_id);
        $stmt->bindParam(':album_id', $album_id);
        $stmt->bindParam(':genre_id', $genre_id);
        $stmt->bindParam(':duration', $duration);
        $stmt->bindParam(':file_path', $target_file);
        
        if($stmt->execute()) {
            $message = 'Music added successfully!';
        } else {
            $error = 'Error adding music!';
        }
    } else {
        $error = 'Error uploading file!';
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Music - Web Music</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <header>
        <nav>
            <div class="logo">🎵 Web Music - Admin</div>
            <ul>
                <li><a href="dashboard.php">Dashboard</a></li>
                <li><a href="../index.php">View Site</a></li>
            </ul>
        </nav>
    </header>

    <main>
        <div class="admin-login" style="max-width: 600px;">
            <h2>Add New Music</h2>
            
            <?php if($message): ?>
                <div class="success-message"><?php echo $message; ?></div>
            <?php endif; ?>
            
            <?php if($error): ?>
                <div class="error-message"><?php echo $error; ?></div>
            <?php endif; ?>
            
            <form method="POST" action="" enctype="multipart/form-data">
                <div class="form-group">
                    <label for="title">Song Title</label>
                    <input type="text" id="title" name="title" required>
                </div>
                
                <div class="form-group">
                    <label for="artist_id">Artist</label>
                    <select id="artist_id" name="artist_id" required>
                        <option value="">Select Artist</option>
                        <?php foreach($artists as $artist): ?>
                            <option value="<?php echo $artist['id']; ?>">
                                <?php echo htmlspecialchars($artist['name']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                
                <div class="form-group">
                    <label for="album_id">Album</label>
                    <select id="album_id" name="album_id">
                        <option value="">Select Album</option>
                        <?php foreach($albums as $album): ?>
                            <option value="<?php echo $album['id']; ?>">
                                <?php echo htmlspecialchars($album['title']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                
                <div class="form-group">
                    <label for="genre_id">Genre</label>
                    <select id="genre_id" name="genre_id">
                        <option value="">Select Genre</option>
                        <?php foreach($genres as $genre): ?>
                            <option value="<?php echo $genre['id']; ?>">
                                <?php echo htmlspecialchars($genre['name']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                
                <div class="form-group">
                    <label for="duration">Duration (seconds)</label>
                    <input type="number" id="duration" name="duration" required min="1">
                </div>
                
                <div class="form-group">
                    <label for="audio_file">Audio File (MP3)</label>
                    <input type="file" id="audio_file" name="audio_file" accept="audio/*" required>
                </div>
                
                <button type="submit" class="btn-submit">Add Music</button>
            </form>
        </div>
    </main>
    
    <script src="../js/script.js"></script>
</body>
</html>
