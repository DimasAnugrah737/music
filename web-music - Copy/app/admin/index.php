<?php
// File: app/admin/index.php
session_start();

// Cek apakah user sudah login dan memiliki role admin
// Untuk kemudahan, saya biarkan akses terbuka dulu jika session belum diatur
$isAdmin = isset($_SESSION['user_id']) && ($_SESSION['role'] ?? '') === 'admin';
if (!$isAdmin) {
    // Silakan aktifkan ini jika sudah ada sistem login admin yang matang
    // header('Location: ../frontend/login.php');
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Web Music</title>
    <!-- Fonts & Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --primary: #9d4edd;
            --secondary: #7b2cbf;
            --bg-dark: #000000;
            --bg-card: #121212;
            --bg-sidebar: #050010;
            --text-main: #ffffff;
            --text-dim: #b3b3b3;
            --accent: #5a189a;
            --glass: rgba(255, 255, 255, 0.03);
            --border: rgba(255, 255, 255, 0.08);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Outfit', sans-serif;
        }

        body {
            background-color: var(--bg-dark);
            color: var(--text-main);
            overflow: hidden;
            display: flex;
        }

        /* Sidebar Styling */
        .sidebar {
            position: fixed;
            top: 12px;
            left: 12px;
            width: 260px;
            height: calc(100vh - 24px);
            background: rgba(10, 0, 20, 0.7);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid var(--border);
            border-radius: 24px;
            display: flex;
            flex-direction: column;
            padding: 32px 24px;
            z-index: 100;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 40px;
            text-decoration: none;
            color: var(--text-main);
        }

        .logo i {
            font-size: 2rem;
            color: var(--primary);
        }

        .logo span {
            font-size: 1.25rem;
            font-weight: 700;
            letter-spacing: -0.5px;
            background: linear-gradient(90deg, #ffffff, #c77dff);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .logo:hover i {
            transform: rotate(15deg) scale(1.1);
            filter: drop-shadow(0 0 8px var(--primary));
        }

        .logo i {
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        }

        .nav-menu {
            list-style: none;
            flex: 1;
        }

        .nav-item {
            margin-bottom: 8px;
        }

        .nav-link {
            display: flex;
            align-items: center;
            gap: 16px;
            padding: 12px 16px;
            border-radius: 12px;
            color: var(--text-dim);
            text-decoration: none;
            font-weight: 500;
            font-size: 0.9rem;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
        }

        .nav-link:hover {
            color: var(--text-main);
            background: rgba(255, 255, 255, 0.05);
            transform: translateX(5px);
        }

        .nav-link.active {
            background: linear-gradient(90deg, rgba(157, 78, 221, 0.2), transparent);
            color: var(--text-main);
            box-shadow: -4px 0 0 var(--primary);
        }

        .nav-link i {
            font-size: 1.2rem;
            width: 24px;
            transition: all 0.3s ease;
        }

        .nav-link.active i {
            color: var(--primary);
            text-shadow: 0 0 10px rgba(157, 78, 221, 0.5);
            transform: scale(1.1);
        }

        .sidebar-footer {
            margin-top: auto;
            border-top: 1px solid var(--border);
            padding-top: 20px;
        }

        /* Main Content */
        main {
            flex: 1;
            margin-left: 284px;
            height: 100vh;
            overflow-y: auto;
            padding: 40px;
            background: radial-gradient(circle at 0% 0%, rgba(157, 78, 221, 0.05) 0%, transparent 50%);
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 40px;
        }

        .header h1 {
            font-size: 1.5rem;
            font-weight: 700;
            letter-spacing: -0.5px;
        }

        .user-profile {
            display: flex;
            align-items: center;
            gap: 12px;
            background: var(--glass);
            padding: 8px 16px;
            border-radius: 50px;
            cursor: pointer;
            border: 1px solid var(--border);
        }

        /* Dashboard Stats */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 24px;
            margin-bottom: 40px;
        }

        .stat-card {
            background: var(--bg-card);
            padding: 24px;
            border-radius: 24px;
            border: 1px solid var(--border);
            position: relative;
            overflow: hidden;
            transition: all 0.3s ease;
        }

        .stat-card:hover {
            transform: translateY(-5px);
            background: rgba(255, 255, 255, 0.02);
            border-color: var(--primary);
        }

        .stat-icon {
            font-size: 2.5rem;
            color: var(--primary);
            opacity: 0.2;
            position: absolute;
            right: -10px;
            bottom: -10px;
            transform: rotate(-15deg);
        }

        .stat-label {
            color: var(--text-dim);
            font-size: 0.9rem;
            font-weight: 600;
            text-transform: uppercase;
            margin-bottom: 8px;
            display: block;
        }

        .stat-value {
            font-size: 1.85rem;
            font-weight: 700;
            color: var(--text-main);
        }

        /* Content Sections */
        .section {
            display: none;
            animation: fadeIn 0.5s ease;
        }

        .section.active {
            display: block;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(10px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Table Styling */
        .card {
            background: rgba(255, 255, 255, 0.02);
            border-radius: 24px;
            border: 1px solid var(--border);
            padding: 24px;
            backdrop-filter: blur(10px);
        }

        .data-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0 12px;
        }

        .data-table th {
            text-align: left;
            padding: 0 16px;
            color: var(--text-dim);
            font-weight: 600;
            font-size: 0.85rem;
            text-transform: uppercase;
        }

        .data-table tbody tr {
            background: rgba(255, 255, 255, 0.03);
            transition: all 0.3s;
        }

        .data-table tbody tr:hover {
            background: rgba(255, 255, 255, 0.08);
            transform: scale(1.005);
        }

        .data-table td {
            padding: 16px;
        }

        .data-table td:first-child {
            border-radius: 12px 0 0 12px;
        }

        .data-table td:last-child {
            border-radius: 0 12px 12px 0;
        }

        .song-thumb {
            width: 45px;
            height: 45px;
            border-radius: 8px;
            object-fit: cover;
        }

        .status-badge {
            padding: 4px 12px;
            border-radius: 50px;
            font-size: 0.75rem;
            font-weight: 700;
            background: var(--primary);
            color: #fff;
        }

        /* Buttons */
        .btn-add {
            background: var(--primary);
            color: #fff;
            border: none;
            padding: 12px 24px;
            border-radius: 12px;
            font-weight: 700;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 8px;
            transition: all 0.3s;
        }

        .btn-add:hover {
            transform: scale(1.05);
            background: var(--secondary);
        }

        .action-icon {
            cursor: pointer;
            width: 32px;
            height: 32px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 8px;
            background: var(--glass);
            transition: 0.3s;
        }

        .action-icon:hover {
            background: rgba(255, 107, 107, 0.2);
            color: #ff6b6b;
        }

        /* Form / Modal */
        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.8);
            backdrop-filter: blur(10px);
            z-index: 1000;
            align-items: center;
            justify-content: center;
        }

        .modal.active {
            display: flex;
        }

        .modal-content {
            background: var(--bg-card);
            border-radius: 24px;
            padding: 40px;
            width: 100%;
            max-width: 450px;
            border: 1px solid var(--border);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.5);
        }

        .input-group {
            margin-bottom: 24px;
        }

        .input-group label {
            display: block;
            margin-bottom: 8px;
            color: var(--text-dim);
            font-weight: 600;
        }

        .form-control {
            width: 100%;
            background: rgba(255, 255, 255, 0.05) !important;
            border: 1px solid var(--border);
            padding: 14px;
            border-radius: 12px;
            color: var(--text-main);
            outline: none;
            transition: all 0.3s;
        }

        .form-control:focus {
            border-color: var(--primary);
            background: rgba(255, 255, 255, 0.08) !important;
            box-shadow: 0 0 15px rgba(157, 78, 221, 0.2);
        }

        .form-control[type="number"]::-webkit-outer-spin-button,
        .form-control[type="number"]::-webkit-inner-spin-button {
            -webkit-appearance: none;
            margin: 0;
        }

        .form-control[type="number"] {
            -moz-appearance: textfield;
        }

        select.form-control {
            cursor: pointer;
            appearance: none;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' fill='%239d4edd' class='bi bi-chevron-down' viewBox='0 0 16 16'%3E%3Cpath fill-rule='evenodd' d='M1.646 4.646a.5.5 0 0 1 .708 0L8 10.293l5.646-5.647a.5.5 0 0 1 .708.708l-6 6a.5.5 0 0 1-.708 0l-6-6a.5.5 0 0 1 0-.708z'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 16px center;
            padding-right: 45px;
        }

        select.form-control option {
            background-color: #1a1a1a;
            color: white;
            padding: 12px;
        }

        /* Toast */
        #toast {
            position: fixed;
            bottom: 20px;
            right: 20px;
            background: var(--primary);
            color: #fff;
            padding: 16px 32px;
            border-radius: 12px;
            font-weight: 700;
            display: none;
            z-index: 2000;
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.2);
        }

        @media (max-width: 992px) {
            .sidebar {
                width: 80px;
                padding: 32px 10px;
                left: 8px;
                top: 8px;
                height: calc(100vh - 16px);
            }

            .logo span,
            .nav-link span {
                display: none;
            }

            main {
                margin-left: 96px;
                padding: 24px;
            }

            .header h1 {
                font-size: 1.25rem;
            }

            .stats-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>

    <div class="sidebar">
        <a href="../index.php" class="logo">
            <svg width="32" height="32" viewBox="0 0 40 40" fill="none" xmlns="http://www.w3.org/2000/svg">
                <line x1="2" y1="14" x2="38" y2="14" stroke="#9d4edd" stroke-width="1.2" stroke-linecap="round"
                    opacity="0.6" />
                <line x1="2" y1="20" x2="38" y2="20" stroke="#9d4edd" stroke-width="1.2" stroke-linecap="round"
                    opacity="0.6" />
                <line x1="2" y1="26" x2="38" y2="26" stroke="#9d4edd" stroke-width="1.2" stroke-linecap="round"
                    opacity="0.6" />
                <line x1="2" y1="32" x2="38" y2="32" stroke="#9d4edd" stroke-width="1.2" stroke-linecap="round"
                    opacity="0.6" />
                <path d="M14.5 31.5V13.5L29.5 9.5V27.5M14.5 18.5L29.5 14.5" stroke="white" stroke-width="2.5"
                    stroke-linecap="round" stroke-linejoin="round" />
                <circle cx="11.5" cy="31.5" r="4.5" fill="white" />
                <circle cx="26.5" cy="27.5" r="4.5" fill="white" />
            </svg>
            <span>ADMIN MUSIC</span>
        </a>

        <ul class="nav-menu">
            <li class="nav-item">
                <a href="#" class="nav-link active" onclick="showSection('dashboard')">
                    <i class="bi bi-grid-1x2-fill"></i>
                    <span>Dashboard</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="#" class="nav-link" onclick="showSection('songs')">
                    <i class="bi bi-music-note-list"></i>
                    <span>Manage Songs</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="#" class="nav-link" onclick="showSection('artists')">
                    <i class="bi bi-person-badge-fill"></i>
                    <span>Manage Artists</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="#" class="nav-link" onclick="showSection('genres')">
                    <i class="bi bi-tags-fill"></i>
                    <span>Manage Genres</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="#" class="nav-link" onclick="showSection('users')">
                    <i class="bi bi-people-fill"></i>
                    <span>Users</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="#" class="nav-link" onclick="showSection('reports')">
                    <i class="bi bi-file-earmark-bar-graph-fill"></i>
                    <span>Reports</span>
                </a>
            </li>
        </ul>

        <div class="sidebar-footer">
            <a href="../../frontend/logout.php" class="nav-link" style="color: #ff6b6b">
                <i class="bi bi-box-arrow-right"></i>
                <span>Logout</span>
            </a>
        </div>
    </div>

    <main>
        <div class="header">
            <h1 id="section-title">Dashboard</h1>
            <div class="user-profile">
                <i class="bi bi-person-circle"></i>
                <span>Administrator</span>
            </div>
        </div>

        <!-- Dashboard Section -->
        <div id="section-dashboard" class="section active">
            <div class="stats-grid">
                <div class="stat-card">
                    <span class="stat-label">Total Songs</span>
                    <div class="stat-value" id="stats-songs">0</div>
                    <i class="bi bi-music-note-list stat-icon"></i>
                </div>
                <div class="stat-card">
                    <span class="stat-label">Registered Users</span>
                    <div class="stat-value" id="stats-users">0</div>
                    <i class="bi bi-people-fill stat-icon"></i>
                </div>
                <div class="stat-card">
                    <span class="stat-label">Total Plays</span>
                    <div class="stat-value" id="stats-plays">0</div>
                    <i class="bi bi-play-circle-fill stat-icon"></i>
                </div>
            </div>

            <div class="card">
                <h3 style="margin-bottom: 20px;">Top Songs Ranking</h3>
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Rank</th>
                            <th>Title</th>
                            <th>Status</th>
                            <th>Plays</th>
                        </tr>
                    </thead>
                    <tbody id="ranking-list">
                        <!-- Data will be loaded via JS -->
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Songs Section -->
        <div id="section-songs" class="section">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px;">
                <h2>Music Library</h2>
                <button class="btn-add" onclick="toggleModal('add-song-modal')">
                    <i class="bi bi-plus-lg"></i> Add from YouTube Link
                </button>
            </div>

            <div class="card">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Cover</th>
                            <th>Song Title</th>
                            <th>Video ID</th>
                            <th>Plays</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody id="songs-list">
                        <!-- Data will be loaded via JS -->
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Artists Section -->
        <div id="section-artists" class="section">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px;">
                <h2>Artist Management</h2>
                <button class="btn-add" onclick="toggleModal('add-artist-modal')">
                    <i class="bi bi-plus-lg"></i> Add New Artist
                </button>
            </div>
            <div class="card">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Artist Name</th>
                            <th>Bio</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody id="artists-list">
                        <!-- Data will be loaded via JS -->
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Users Section -->

        <div id="section-users" class="section">
            <h2>User Management</h2>
            <div class="card" style="margin-top: 24px;">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Username</th>
                            <th>Role</th>
                            <th>Member Since</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody id="users-list">
                        <!-- Data will be loaded via JS -->
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Reports Section -->
        <div id="section-reports" class="section">
            <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom: 30px;">
                <h2>Music Analytics Report</h2>
                <button class="btn-add" onclick="window.print()" style="background:var(--accent); color:white;">
                    <i class="bi bi-download"></i> Export PDF
                </button>
            </div>

            <div class="stats-grid">
                <!-- Most Popular Genre Chart Card -->
                <div class="card" style="min-height: 400px; display:flex; flex-direction:column; align-items:center;">
                    <h4 style="margin-bottom: 20px; color: var(--text-dim); text-transform:uppercase;">Genre
                        Distribution</h4>
                    <div style="width: 100%; height: 300px;">
                        <canvas id="genreChart"></canvas>
                    </div>
                </div>

                <!-- Growth Chart Card -->
                <div class="card" style="min-height: 400px; display:flex; flex-direction:column; align-items:center;">
                    <h4 style="margin-bottom: 20px; color: var(--text-dim); text-transform:uppercase;">Content Growth
                    </h4>
                    <div style="width: 100%; height: 300px;">
                        <canvas id="growthChart"></canvas>
                    </div>
                </div>
            </div>

            <!-- Top Played Detail List -->
            <div class="card">
                <h3 style="margin-bottom: 20px;">Top Played Performance Details</h3>
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Rank</th>
                            <th>Song Title</th>
                            <th>Artist</th>
                            <th>Total Plays</th>
                            <th>Performance</th>
                        </tr>
                    </thead>
                    <tbody id="report-songs-list">
                        <!-- Loaded from JS -->
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Genres Section -->
        <div id="section-genres" class="section">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px;">
                <h2>Genre Management</h2>
                <button class="btn-add" onclick="toggleModal('add-genre-modal')">
                    <i class="bi bi-plus-lg"></i> Add New Genre
                </button>
            </div>
            <div class="card">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Genre Name</th>
                            <th>Description</th>
                            <th>Songs</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody id="genres-list">
                        <!-- Data will be loaded via JS -->
                    </tbody>
                </table>
            </div>
        </div>

    </main>
    <!-- Add Artist Modal -->
    <div class="modal" id="add-artist-modal">
        <div class="modal-content">
            <h2 style="margin-bottom: 24px;">Add New Artist</h2>
            <form id="add-artist-form" onsubmit="event.preventDefault(); addArtist();">
                <div class="input-group">
                    <label>Artist ID (Optional)</label>
                    <input type="number" id="art_id" class="form-control" placeholder="Biarkan Kosong Untuk ID Otomatis">
                </div>
                <div class="input-group">
                    <label>Artist Name</label>
                    <input type="text" id="art_name" class="form-control" placeholder="Nama Artist..." required>
                </div>
                <div class="input-group">
                    <label>Bio (Optional)</label>
                    <textarea id="art_bio" class="form-control" style="height: 100px;"></textarea>
                </div>
                <div class="input-group">
                    <label>Photo URL (Optional)</label>
                    <input type="text" id="art_photo" class="form-control" placeholder="https://example.com/image.jpg">
                </div>
                <div style="display: flex; gap: 12px;">
                    <button type="submit" class="btn-add" style="flex: 1; justify-content: center;">Save Artist</button>
                    <button type="button" class="btn-add" style="background: var(--glass); color: white; width: auto;" onclick="toggleModal('add-artist-modal')">Cancel</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Edit Artist Modal -->
    <div class="modal" id="edit-artist-modal">
        <div class="modal-content">
            <h2 style="margin-bottom: 24px;">Edit Artist</h2>
            <form id="edit-artist-form" onsubmit="event.preventDefault(); updateArtist();">
                <input type="hidden" id="old_art_id">
                <div class="input-group">
                    <label>Artist ID</label>
                    <input type="number" id="edit_art_id" class="form-control" required>
                </div>
                <div class="input-group">
                    <label>Artist Name</label>
                    <input type="text" id="edit_art_name" class="form-control" required>
                </div>
                <div class="input-group">
                    <label>Bio (Optional)</label>
                    <textarea id="edit_art_bio" class="form-control" style="height: 100px;"></textarea>
                </div>
                <div class="input-group">
                    <label>Photo URL (Optional)</label>
                    <input type="text" id="edit_art_photo" class="form-control" placeholder="https://example.com/image.jpg">
                </div>
                <div style="display: flex; gap: 12px;">
                    <button type="submit" class="btn-add" style="flex: 1; justify-content: center;">Update Artist</button>
                    <button type="button" class="btn-add" style="background: var(--glass); color: white; width: auto;" onclick="toggleModal('edit-artist-modal')">Cancel</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Form (Add Song) -->
    <div class="modal" id="add-song-modal">
        <div class="modal-content">
            <h2 style="margin-bottom: 24px;">Add New Song</h2>
            <form id="add-song-form" onsubmit="event.preventDefault(); addSongFromYT();">
                <div class="input-group">
                    <label>YouTube Link</label>
                    <input type="text" id="video_id" class="form-control"
                        placeholder="Paste link: https://youtube.com/watch?v=..." required>
                    <small style="color: var(--text-dim); display:block; margin-top: 8px;">Contoh:
                        https://www.youtube.com/watch?v=dQw4w9WgXcQ</small>
                </div>
                <div class="input-group">
                    <label>Pilih Artist</label>
                    <select id="song_artist_id" class="form-control" required>
                        <option value="1">YouTube Artist (Default)</option>
                    </select>
                </div>
                <div class="input-group">
                    <label>Pilih Genre</label>
                    <select id="song_genre_id" class="form-control">
                        <option value="1">Pop (Default)</option>
                    </select>
                </div>
                <div style="display: flex; gap: 12px;">
                    <button type="submit" class="btn-add" style="flex: 1; justify-content: center;">Add Song</button>
                    <button type="button" class="btn-add" style="background: var(--glass); color: white; width: auto;"
                        onclick="toggleModal('add-song-modal')">Cancel</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Edit Song Modal -->
    <div class="modal" id="edit-song-modal">
        <div class="modal-content">
            <h2 style="margin-bottom: 24px;">Edit Song Details</h2>
            <form id="edit-song-form" onsubmit="event.preventDefault(); updateSong();">
                <input type="hidden" id="edit_song_id">
                <div class="input-group">
                    <label>Judul Lagu</label>
                    <input type="text" id="edit_song_title" class="form-control" required>
                </div>
                <div class="input-group">
                    <label>Ganti Artist</label>
                    <select id="edit_song_artist_id" class="form-control" required>
                        <!-- Populated dynamically -->
                    </select>
                </div>
                <div class="input-group">
                    <label>Ganti Genre</label>
                    <select id="edit_song_genre_id" class="form-control">
                        <!-- Populated dynamically -->
                    </select>
                </div>
                <div style="display: flex; gap: 12px;">
                    <button type="submit" class="btn-add" style="flex: 1; justify-content: center;">Update Song</button>
                    <button type="button" class="btn-add" style="background: var(--glass); color: white; width: auto;" onclick="toggleModal('edit-song-modal')">Cancel</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Add Genre Modal -->
    <div class="modal" id="add-genre-modal">
        <div class="modal-content">
            <h2 style="margin-bottom: 24px;">Add New Genre</h2>
            <form id="add-genre-form" onsubmit="event.preventDefault(); addGenre();">
                <div class="input-group">
                    <label>Genre ID (Optional)</label>
                    <input type="number" id="genre_id" class="form-control" placeholder="Biarkan Kosong Untuk ID Otomatis">
                </div>
                <div class="input-group">
                    <label>Genre Name</label>
                    <input type="text" id="genre_name" class="form-control" placeholder="e.g. Pop, Rock, Jazz..." required>
                </div>
                <div class="input-group">
                    <label>Description (Optional)</label>
                    <textarea id="genre_description" class="form-control" style="height:80px;"></textarea>
                </div>
                <div style="display: flex; gap: 12px;">
                    <button type="submit" class="btn-add" style="flex: 1; justify-content: center;">Save Genre</button>
                    <button type="button" class="btn-add" style="background: var(--glass); color: white; width: auto;" onclick="toggleModal('add-genre-modal')">Cancel</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Edit Genre Modal -->
    <div class="modal" id="edit-genre-modal">
        <div class="modal-content">
            <h2 style="margin-bottom: 24px;">Edit Genre</h2>
            <form id="edit-genre-form" onsubmit="event.preventDefault(); updateGenre();">
                <input type="hidden" id="old_genre_id">
                <div class="input-group">
                    <label>Genre ID</label>
                    <input type="number" id="edit_genre_id" class="form-control" required>
                </div>
                <div class="input-group">
                    <label>Genre Name</label>
                    <input type="text" id="edit_genre_name" class="form-control" required>
                </div>
                <div class="input-group">
                    <label>Description (Optional)</label>
                    <textarea id="edit_genre_description" class="form-control" style="height:80px;"></textarea>
                </div>
                <div style="display: flex; gap: 12px;">
                    <button type="submit" class="btn-add" style="flex: 1; justify-content: center;">Update Genre</button>
                    <button type="button" class="btn-add" style="background: var(--glass); color: white; width: auto;" onclick="toggleModal('edit-genre-modal')">Cancel</button>
                </div>
            </form>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <div id="toast">Berhasil!</div>

    <script>
        const API_URL = '../api/admin/api.php';

        function showSection(name) {
            document.querySelectorAll('.section').forEach(s => s.classList.remove('active'));
            document.getElementById('section-' + name).classList.add('active');

            document.querySelectorAll('.nav-link').forEach(l => l.classList.remove('active'));
            document.querySelector(`[onclick="showSection('${name}')"]`).classList.add('active');

            document.getElementById('section-title').textContent = name.charAt(0).toUpperCase() + name.slice(1);

            if(name === 'dashboard') loadStats();
            if(name === 'songs') loadSongs();
            if(name === 'artists') loadArtists();
            if(name === 'users') loadUsers();
            if(name === 'genres') loadGenres();
        if(name === 'reports') loadReports();
        }

        function toggleModal(id) {
            document.getElementById(id).classList.toggle('active');
        }

        function showToast(msg) {
            const t = document.getElementById('toast');
            t.textContent = msg;
            t.style.display = 'block';
            setTimeout(() => t.style.display = 'none', 3000);
        }

        // --- API INTEGRATION ---

        async function loadStats() {
            try {
                const res = await fetch(`${API_URL}?action=stats`);
                const json = await res.json();
                if (json.success) {
                    document.getElementById('stats-songs').textContent = json.data.total_songs;
                    document.getElementById('stats-users').textContent = json.data.total_users;
                    document.getElementById('stats-plays').textContent = json.data.total_plays;

                    // Load Top Songs Table
                    const rankingList = document.getElementById('ranking-list');
                    if (json.data.top_songs && json.data.top_songs.length > 0) {
                        rankingList.innerHTML = json.data.top_songs.map((song, i) => `
                            <tr>
                                <td><span style="font-weight:700">#${i + 1}</span></td>
                                <td>${song.title}</td>
                                <td><span class="status-badge">Trending</span></td>
                                <td style="font-weight:700; color:var(--primary)">${song.plays} plays</td>
                            </tr>
                        `).join('');
                    } else {
                        rankingList.innerHTML = '<tr><td colspan="4" style="text-align:center">Belum ada lagu yang diputar</td></tr>';
                    }
                }
            } catch (err) { console.error(err); }
        }

        async function populateArtistSelect() {
            try {
                const res = await fetch(`${API_URL}?action=list_artists`);
                const json = await res.json();
                if(json.success) {
                    const opts = json.data.map(a => `<option value="${a.id}">${a.name}</option>`).join('');
                    const s1 = document.getElementById('song_artist_id');
                    const s2 = document.getElementById('edit_song_artist_id');
                    if(s1) s1.innerHTML = opts || '<option value="1">YouTube Artist (Default)</option>';
                    if(s2) s2.innerHTML = opts || '<option value="1">YouTube Artist (Default)</option>';
                }
            } catch(e){}
        }

        async function populateGenreSelect() {
            try {
                const res = await fetch(`${API_URL}?action=list_genres`);
                const json = await res.json();
                if(json.success) {
                    const opts = json.data.map(g => `<option value="${g.id}">${g.name}</option>`).join('');
                    const s1 = document.getElementById('song_genre_id');
                    const s2 = document.getElementById('edit_song_genre_id');
                    if(s1) s1.innerHTML = opts || '<option value="1">Pop (Default)</option>';
                    if(s2) s2.innerHTML = opts || '<option value="1">Pop (Default)</option>';
                }
            } catch(e){}
        }

        async function loadSongs() {
            populateArtistSelect();
            populateGenreSelect();
            const list = document.getElementById('songs-list');
            list.innerHTML = '<tr><td colspan="5" style="text-align:center;">Loading records...</td></tr>';

            try {
                const res = await fetch(`${API_URL}?action=list_songs`);
                const json = await res.json();
                if (json.success) {
                    list.innerHTML = json.data.map(song => `
                        <tr>
                            <td><img src="https://i.ytimg.com/vi/${song.youtube_video_id}/mqdefault.jpg" class="song-thumb"></td>
                            <td>
                                <div style="font-weight:600">${song.title}</div>
                                <div style="font-size:0.8rem; color:var(--text-dim)">${song.artist_name || 'YouTube Artist'} &bull; <span style="color:var(--primary)">${song.genre_name || 'Pop'}</span></div>
                            </td>
                            <td style="color:var(--primary); font-family:monospace;">${song.youtube_video_id}</td>
                            <td>${song.plays}</td>
                            <td>
                                <span class="action-icon" style="color:var(--primary); margin-right:8px;" onclick="openEditSong(${song.id}, '${song.title.replace(/'/g, "\\'")}', ${song.artist_id}, ${song.genre_id || 1})"><i class="bi bi-pencil-square"></i></span>
                                <span class="action-icon" onclick="deleteSong(${song.id})"><i class="bi bi-trash3-fill"></i></span>
                            </td>
                        </tr>
                    `).join('');
                }
            } catch (err) { console.error(err); }
        }

        async function loadUsers() {
            const list = document.getElementById('users-list');
            try {
                const res = await fetch(`${API_URL}?action=list_users`);
                const json = await res.json();
                if (json.success) {
                    list.innerHTML = json.data.map(user => `
                        <tr>
                            <td>${user.id}</td>
                            <td>${user.username}</td>
                            <td><span class="status-badge">${user.role}</span></td>
                            <td>${new Date(user.created_at).toLocaleDateString()}</td>
                            <td><span class="action-icon" style="color:#ff6b6b;" onclick="deleteUser(${user.id}, '${user.username}')"><i class="bi bi-trash3-fill"></i></span></td>
                        </tr>
                    `).join('');
                }
            } catch (err) { console.error(err); }
        }

        function openEditSong(id, title, artistId, genreId) {
            document.getElementById('edit_song_id').value = id;
            document.getElementById('edit_song_title').value = title;
            
            const editArtistSelect = document.getElementById('edit_song_artist_id');
            const mainArtistSelect = document.getElementById('song_artist_id');
            if(editArtistSelect && mainArtistSelect) {
                editArtistSelect.innerHTML = mainArtistSelect.innerHTML;
                editArtistSelect.value = artistId;
            }

            const editGenreSelect = document.getElementById('edit_song_genre_id');
            const mainGenreSelect = document.getElementById('song_genre_id');
            if(editGenreSelect && mainGenreSelect) {
                editGenreSelect.innerHTML = mainGenreSelect.innerHTML;
                editGenreSelect.value = genreId;
            }
            
            toggleModal('edit-song-modal');
        }

        async function updateSong() {
            const id = document.getElementById('edit_song_id').value;
            const title = document.getElementById('edit_song_title').value;
            const artistId = document.getElementById('edit_song_artist_id').value;
            const genreId = document.getElementById('edit_song_genre_id').value;
            const formData = new FormData();
            formData.append('id', id);
            formData.append('title', title);
            formData.append('artist_id', artistId);
            formData.append('genre_id', genreId);

            try {
                const res = await fetch(`${API_URL}?action=edit_song`, {
                    method: 'POST',
                    body: formData
                });
                const json = await res.json();
                if(json.success) {
                    showToast('Lagu Berhasil Diperbarui!');
                    toggleModal('edit-song-modal');
                    loadSongs();
                } else {
                    alert(json.message);
                }
            } catch (err) { console.error(err); }
        }

        async function addSongFromYT() {
            const videoId = document.getElementById('video_id').value;
            const artistId = document.getElementById('song_artist_id').value;
            const genreId = document.getElementById('song_genre_id').value;
            const formData = new FormData();
            formData.append('video_id', videoId);
            formData.append('artist_id', artistId);
            formData.append('genre_id', genreId);

            try {
                const res = await fetch(`${API_URL}?action=add_youtube`, {
                    method: 'POST',
                    body: formData
                });
                const json = await res.json();
                if (json.success) {
                    showToast('Lagu Berhasil Ditambahkan!');
                    toggleModal('add-song-modal');
                    loadSongs();
                    loadStats();
                    document.getElementById('add-song-form').reset();
                } else {
                    alert(json.message);
                }
            } catch (err) { console.error(err); }
        }

        async function deleteSong(id) {
            if (!confirm('Hapus lagu ini?')) return;
            try {
                const res = await fetch(`${API_URL}?action=delete_song&id=${id}`);
                const json = await res.json();
                if (json.success) {
                    showToast('Lagu Dihapus');
                    loadSongs();
                    loadStats();
                }
            } catch (err) { console.error(err); }
        }

        async function loadArtists() {
            const list = document.getElementById('artists-list');
            list.innerHTML = '<tr><td colspan="4" style="text-align:center">Loading artists...</td></tr>';
            try {
                const res = await fetch(`${API_URL}?action=list_artists`);
                const json = await res.json();
                if(json.success) {
                    list.innerHTML = json.data.map(artist => {
                        const hasPhoto = artist.photo && artist.photo.trim() !== '';
                        const initial = artist.name.charAt(0).toUpperCase();
                        const photoContent = hasPhoto 
                             ? `<img src="${artist.photo}" class="song-thumb" onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                                <div class="song-thumb" style="display:none; background:var(--primary); align-items:center; justify-content:center; color:white; font-weight:bold; font-size:1.2rem;">${initial}</div>`
                             : `<div class="song-thumb" style="background:var(--primary); display:flex; align-items:center; justify-content:center; color:white; font-weight:bold; font-size:1.2rem;">${initial}</div>`;

                        return `
                        <tr>
                            <td>${artist.id}</td>
                            <td style="display:flex; align-items:center; gap:12px;">
                               ${photoContent}
                               <div style="font-weight:600">${artist.name}</div>
                            </td>
                            <td><div style="font-size:0.85rem; color:var(--text-dim); max-width:400px; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;">${artist.bio || '-'}</div></td>
                            <td>
                                <span class="action-icon" style="color:var(--primary); margin-right:8px;" onclick="openEditArtist(${artist.id}, '${artist.name.replace(/'/g, "\\'")}', '${(artist.bio || '').replace(/'/g, "\\'").replace(/\n/g, "\\n")}', '${(artist.photo || '').replace(/'/g, "\\'")}')"><i class="bi bi-pencil-square"></i></span>
                                <span class="action-icon" style="color:#ff6b6b;" onclick="deleteArtist(${artist.id})"><i class="bi bi-trash3-fill"></i></span>
                            </td>
                        </tr>
                        `;
                    }).join('');
                }
            } catch (err) { console.error(err); }
        }

        async function addArtist() {
            const id = document.getElementById('art_id').value;
            const name = document.getElementById('art_name').value;
            const bio = document.getElementById('art_bio').value;
            const photo = document.getElementById('art_photo').value;
            const formData = new FormData();
            if(id) formData.append('id', id);
            formData.append('name', name);
            formData.append('bio', bio);
            formData.append('photo', photo);

            try {
                const res = await fetch(`${API_URL}?action=add_artist`, {
                    method: 'POST',
                    body: formData
                });
                const json = await res.json();
                if(json.success) {
                    showToast('Artis Berhasil Ditambahkan!');
                    toggleModal('add-artist-modal');
                    loadArtists();
                    populateArtistSelect();
                    document.getElementById('add-artist-form').reset();
                } else {
                    alert(json.message);
                }
            } catch (err) { console.error(err); }
        }

        function openEditArtist(id, name, bio, photo) {
            document.getElementById('old_art_id').value = id;
            document.getElementById('edit_art_id').value = id;
            document.getElementById('edit_art_name').value = name;
            document.getElementById('edit_art_bio').value = bio;
            document.getElementById('edit_art_photo').value = photo || '';
            toggleModal('edit-artist-modal');
        }

        async function updateArtist() {
            const oldId = document.getElementById('old_art_id').value;
            const id = document.getElementById('edit_art_id').value;
            const name = document.getElementById('edit_art_name').value;
            const bio = document.getElementById('edit_art_bio').value;
            const photo = document.getElementById('edit_art_photo').value;
            const formData = new FormData();
            formData.append('old_id', oldId);
            formData.append('id', id);
            formData.append('name', name);
            formData.append('bio', bio);
            formData.append('photo', photo);

            try {
                const res = await fetch(`${API_URL}?action=edit_artist`, {
                    method: 'POST',
                    body: formData
                });
                const json = await res.json();
                if(json.success) {
                    showToast('Artis Berhasil Diperbarui!');
                    toggleModal('edit-artist-modal');
                    loadArtists();
                    populateArtistSelect();
                } else {
                    alert(json.message);
                }
            } catch (err) { console.error(err); }
        }

        async function deleteArtist(id) {
            if(!confirm('Hapus artis ini? Ini tidak akan menghapus lagu mereka, tapi keterkaitan artis pada lagu akan hilang.')) return;
            try {
                const res = await fetch(`${API_URL}?action=delete_artist&id=${id}`);
                const json = await res.json();
                if(json.success) {
                    showToast('Artis Dihapus');
                    loadArtists();
                    populateArtistSelect();
                } else {
                    alert(json.message);
                }
            } catch (err) { console.error(err); }
        }

        // --- GENRE MANAGEMENT ---
        async function loadGenres() {
            const list = document.getElementById('genres-list');
            list.innerHTML = '<tr><td colspan="5" style="text-align:center">Loading genres...</td></tr>';
            try {
                const [genreRes, songRes] = await Promise.all([
                    fetch(`${API_URL}?action=list_genres`),
                    fetch(`${API_URL}?action=list_songs`)
                ]);
                const gJson = await genreRes.json();
                const sJson = await songRes.json();
                if(gJson.success) {
                    const songCount = {};
                    if(sJson.success) sJson.data.forEach(s => { songCount[s.genre_id] = (songCount[s.genre_id] || 0) + 1; });
                    list.innerHTML = gJson.data.map(genre => `
                        <tr>
                            <td>${genre.id}</td>
                            <td><div style="font-weight:600; color:var(--primary)">${genre.name}</div></td>
                            <td><div style="font-size:0.85rem; color:var(--text-dim); max-width:350px; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;">${genre.description || '-'}</div></td>
                            <td><span class="status-badge">${songCount[genre.id] || 0} lagu</span></td>
                            <td>
                                <span class="action-icon" style="color:var(--primary); margin-right:8px;" onclick="openEditGenre(${genre.id}, '${genre.name.replace(/'/g, "\\'")}', '${(genre.description||'').replace(/'/g, "\\'")}')"><i class="bi bi-pencil-square"></i></span>
                                <span class="action-icon" style="color:#ff6b6b;" onclick="deleteGenre(${genre.id})"><i class="bi bi-trash3-fill"></i></span>
                            </td>
                        </tr>
                    `).join('');
                }
            } catch (err) { console.error(err); }
        }

        async function addGenre() {
            const id = document.getElementById('genre_id').value;
            const name = document.getElementById('genre_name').value;
            const description = document.getElementById('genre_description').value;
            const formData = new FormData();
            if(id) formData.append('id', id);
            formData.append('name', name);
            formData.append('description', description);
            try {
                const res = await fetch(`${API_URL}?action=add_genre`, { method: 'POST', body: formData });
                const json = await res.json();
                if(json.success) {
                    showToast('Genre Berhasil Ditambahkan!');
                    toggleModal('add-genre-modal');
                    loadGenres();
                    populateGenreSelect();
                    document.getElementById('add-genre-form').reset();
                } else { alert(json.message); }
            } catch (err) { console.error(err); }
        }

        function openEditGenre(id, name, description) {
            document.getElementById('old_genre_id').value = id;
            document.getElementById('edit_genre_id').value = id;
            document.getElementById('edit_genre_name').value = name;
            document.getElementById('edit_genre_description').value = description;
            toggleModal('edit-genre-modal');
        }

        async function updateGenre() {
            const oldId = document.getElementById('old_genre_id').value;
            const id = document.getElementById('edit_genre_id').value;
            const name = document.getElementById('edit_genre_name').value;
            const description = document.getElementById('edit_genre_description').value;
            const formData = new FormData();
            formData.append('old_id', oldId);
            formData.append('id', id);
            formData.append('name', name);
            formData.append('description', description);
            try {
                const res = await fetch(`${API_URL}?action=edit_genre`, { method: 'POST', body: formData });
                const json = await res.json();
                if(json.success) {
                    showToast('Genre Berhasil Diperbarui!');
                    toggleModal('edit-genre-modal');
                    loadGenres();
                    populateGenreSelect();
                } else { alert(json.message); }
            } catch (err) { console.error(err); }
        }

        async function deleteGenre(id) {
            if(!confirm('Hapus genre ini?')) return;
            try {
                const res = await fetch(`${API_URL}?action=delete_genre&id=${id}`);
                const json = await res.json();
                if(json.success) {
                    showToast('Genre Dihapus');
                    loadGenres();
                    populateGenreSelect();
                } else { alert(json.message); }
            } catch (err) { console.error(err); }
        }

        async function deleteUser(id, name) {

            if (!confirm(`Hapus akun user "${name}" secara permanen?`)) return;
            try {
                const res = await fetch(`${API_URL}?action=delete_user&id=${id}`);
                const json = await res.json();
                if (json.success) {
                    showToast('User Berhasil Dihapus!');
                    loadUsers();
                    loadStats();
                } else {
                    alert(json.message);
                }
            } catch (err) { console.error(err); }
        }

        // --- REPORTING LOGIC ---
        let genreChart, growthChart;

        async function loadReports() {
            try {
                const res = await fetch(`${API_URL}?action=reports`);
                const json = await res.json();
                if (json.success) {
                    const data = json.data;

                    // Render Table
                    document.getElementById('report-songs-list').innerHTML = data.top_played.map((song, i) => `
                        <tr>
                            <td><span style="font-weight:700">#${i + 1}</span></td>
                            <td>${song.title}</td>
                            <td style="color:var(--text-dim)">${song.artist || 'Unknown'}</td>
                            <td style="font-weight:700; color:var(--primary)">${song.plays}</td>
                            <td>
                                <div style="width:100%; height:4px; background:rgba(255,255,255,0.05); border-radius:2px;">
                                    <div style="width:${Math.min(100, (song.plays / data.top_played[0].plays) * 100)}%; height:100%; background:var(--primary); box-shadow: 0 0 10px var(--primary);"></div>
                                </div>
                            </td>
                        </tr>
                    `).join('');

                    // Render Charts
                    renderGenreChart(data.genres);
                    renderGrowthChart(data.growth);
                }
            } catch (err) { console.error('Reporting Error:', err); }
        }

        function renderGenreChart(genres) {
            const ctx = document.getElementById('genreChart').getContext('2d');
            if (genreChart) genreChart.destroy();
            genreChart = new Chart(ctx, {
                type: 'doughnut',
                data: {
                    labels: genres.map(g => g.genre),
                    datasets: [{
                        data: genres.map(g => g.count),
                        backgroundColor: ['#9d4edd', '#7b2cbf', '#c77dff', '#5a189a', '#240046'],
                        borderWidth: 0
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { position: 'bottom', labels: { color: '#b3b3b3', padding: 20, font: { family: 'Outfit' } } }
                    }
                }
            });
        }

        function renderGrowthChart(growth) {
            const ctx = document.getElementById('growthChart').getContext('2d');
            if (growthChart) growthChart.destroy();
            growthChart = new Chart(ctx, {
                type: 'line',
                data: {
                    labels: growth.map(g => g.month),
                    datasets: [{
                        label: 'Lagu Ditambahkan',
                        data: growth.map(g => g.count),
                        borderColor: '#1ed760',
                        backgroundColor: 'rgba(30, 215, 96, 0.1)',
                        fill: true,
                        tension: 0.4
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {
                        y: { beginAtZero: true, grid: { color: 'rgba(255,255,255,0.05)' }, ticks: { color: '#b3b3b3' } },
                        x: { grid: { display: false }, ticks: { color: '#b3b3b3' } }
                    },
                    plugins: { legend: { display: false } }
                }
            });
        }

        // Also populate genre selects at startup
        window.onload = () => { loadStats(); populateGenreSelect(); };
    </script>
</body>

</html>