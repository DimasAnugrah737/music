<?php
// admin/dashboard.php
session_start();
require_once '../../../config/database.php';

if(!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$database = new Database();
$db = $database->getConnection();

// Get statistics
$stats = [];

// Total songs
$query = "SELECT COUNT(*) as total FROM songs";
$stmt = $db->prepare($query);
$stmt->execute();
$stats['songs'] = $stmt->fetch(PDO::FETCH_ASSOC)['total'];

// Total artists
$query = "SELECT COUNT(*) as total FROM artists";
$stmt = $db->prepare($query);
$stmt->execute();
$stats['artists'] = $stmt->fetch(PDO::FETCH_ASSOC)['total'];

// Total albums
$query = "SELECT COUNT(*) as total FROM albums";
$stmt = $db->prepare($query);
$stmt->execute();
$stats['albums'] = $stmt->fetch(PDO::FETCH_ASSOC)['total'];

// Total plays
$query = "SELECT SUM(plays) as total FROM songs";
$stmt = $db->prepare($query);
$stmt->execute();
$stats['plays'] = $stmt->fetch(PDO::FETCH_ASSOC)['total'] ?? 0;

// Get recent songs
$query = "SELECT s.*, a.name as artist_name 
          FROM songs s 
          LEFT JOIN artists a ON s.artist_id = a.id 
          ORDER BY s.created_at DESC LIMIT 5";
$stmt = $db->prepare($query);
$stmt->execute();
$recent_songs = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Web Music</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <header>
        <nav>
            <div class="logo">🎵 Web Music - Admin</div>
            <ul>
                <li><a href="../index.php">View Site</a></li>
                <li><a href="add_music.php">Add Music</a></li>
                <li><a href="logout.php">Logout</a></li>
            </ul>
        </nav>
    </header>

    <main>
        <div class="dashboard">
            <div class="dashboard-header">
                <h2>Welcome, <?php echo $_SESSION['username']; ?>!</h2>
                <a href="add_music.php" class="btn-add">+ Add New Music</a>
            </div>
            
            <div class="stats-grid">
                <div class="stat-card">
                    <h3>Total Songs</h3>
                    <p class="stat-number"><?php echo $stats['songs']; ?></p>
                </div>
                <div class="stat-card">
                    <h3>Total Artists</h3>
                    <p class="stat-number"><?php echo $stats['artists']; ?></p>
                </div>
                <div class="stat-card">
                    <h3>Total Albums</h3>
                    <p class="stat-number"><?php echo $stats['albums']; ?></p>
                </div>
                <div class="stat-card">
                    <h3>Total Plays</h3>
                    <p class="stat-number"><?php echo $stats['plays']; ?></p>
                </div>
            </div>
            
            <div class="recent-section">
                <h3>Recent Songs</h3>
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Title</th>
                            <th>Artist</th>
                            <th>Plays</th>
                            <th>Added</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($recent_songs as $song): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($song['title']); ?></td>
                            <td><?php echo htmlspecialchars($song['artist_name']); ?></td>
                            <td><?php echo $song['plays']; ?></td>
                            <td><?php echo date('Y-m-d', strtotime($song['created_at'])); ?></td>
                            <td>
                                <a href="edit_music.php?id=<?php echo $song['id']; ?>" class="btn-edit">Edit</a>
                                <a href="delete_music.php?id=<?php echo $song['id']; ?>" 
                                   class="btn-delete" 
                                   onclick="return confirm('Are you sure?')">Delete</a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>
</body>
</html>
