<?php
session_start();
require_once('../config/database.php');

// Cek apakah user sudah login
$isLoggedIn = isset($_SESSION['user_id']);

// Jika tidak ada session, cek cookie
if (!$isLoggedIn && isset($_COOKIE['user_id'])) {
    $conn = getConnection();
    $stmt = $conn->prepare("SELECT id, username, nama, email, photo FROM users WHERE id = ?");
    $stmt->bind_param("i", $_COOKIE['user_id']);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($row = $result->fetch_assoc()) {
        $_SESSION['user_id'] = $row['id'];
        $_SESSION['username'] = $row['username'];
        $_SESSION['nama'] = $row['nama'];
        $_SESSION['email'] = $row['email'];
        $_SESSION['photo'] = $row['photo'];
        $isLoggedIn = true;
    }
    $stmt->close();
    $conn->close();
}

$username = $isLoggedIn ? $_SESSION['username'] : 'Guest';
$userNama = $isLoggedIn ? $_SESSION['nama'] : '';
$userPhoto = $isLoggedIn ? ($_SESSION['photo'] ?? null) : null;
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no">
    <title>Web Music</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">

    <style>
        /* ============================================
           WEB MUSIC PLAYER - MAIN STYLESHEET
           ============================================ */

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background: #000000;
            font-family: 'Outfit', sans-serif;
            color: #ffffff;
            overflow-x: hidden;
            letter-spacing: -0.01em;
        }

        .app-container {
            display: flex;
            min-height: 100vh;
            background: radial-gradient(circle at 0% 0%, rgba(157, 78, 221, 0.08) 0%, transparent 50%),
                radial-gradient(circle at 100% 100%, rgba(157, 78, 221, 0.05) 0%, transparent 50%);
        }

        /* Sidebar */
        .sidebar {
            position: fixed;
            top: 12px;
            left: 12px;
            width: 260px;
            height: calc(100vh - 24px);
            padding: 24px 12px 100px;
            background: rgba(15, 15, 15, 0.7);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.08);
            border-radius: 24px;
            overflow-y: auto;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            z-index: 100;
        }

        .sidebar::-webkit-scrollbar {
            width: 8px;
        }

        .sidebar::-webkit-scrollbar-track {
            background: transparent;
        }

        .sidebar::-webkit-scrollbar-thumb {
            background: #535353;
            border-radius: 4px;
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 0 12px 24px;
        }

        .logo i {
            font-size: 2rem;
            color: #9d4edd;
        }

        .logo span {
            font-size: 1.25rem;
            font-weight: 700;
            color: #ffffff;
            letter-spacing: -0.5px;
            background: linear-gradient(90deg, #ffffff, #c77dff);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .nav-main {
            margin-bottom: 24px;
        }

        .nav-link {
            display: flex;
            align-items: center;
            gap: 16px;
            padding: 12px 16px;
            color: #b3b3b3;
            border-radius: 16px;
            font-size: 0.9rem;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            z-index: 1;
        }

        .nav-link:hover {
            color: #ffffff;
            background: rgba(255, 255, 255, 0.05);
            transform: translateX(5px);
        }

        .nav-link.active {
            color: #ffffff;
            background: linear-gradient(90deg, rgba(157, 78, 221, 0.2), transparent);
            box-shadow: -4px 0 0 #9d4edd;
        }

        .nav-link i {
            font-size: 1.1rem;
            width: 20px;
            transition: all 0.3s ease;
        }

        .nav-link.active i {
            color: #9d4edd;
            text-shadow: 0 0 10px rgba(157, 78, 221, 0.5);
            transform: scale(1.1);
        }

        .playlist-section {
            padding: 16px 0;
            border-top: 1px solid #282828;
        }

        .playlist-title {
            padding: 8px 16px;
            color: #6b6b6b;
            font-size: 0.7rem;
            font-weight: 800;
            letter-spacing: 2px;
            text-transform: uppercase;
            margin-top: 10px;
            margin-bottom: 5px;
        }

        .playlist-item {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 10px 16px;
            color: #b3b3b3;
            border-radius: 12px;
            cursor: pointer;
            transition: all 0.3s ease;
            font-size: 0.85rem;
        }

        .playlist-item:hover {
            color: #ffffff;
            background: rgba(255, 255, 255, 0.05);
            transform: translateX(3px);
        }

        .playlist-item i {
            width: 20px;
            font-size: 0.9rem;
        }

        .playlist-item span {
            flex: 1;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .playlist-count {
            background: #282828;
            padding: 2px 8px;
            border-radius: 12px;
            font-size: 0.8rem;
            color: #b3b3b3;
        }

        .main-content {
            margin-left: 284px;
            padding: 100px 32px 120px; /* Ditambah padding-top untuk menampung top-bar fixed */
            min-height: 100vh;
            width: 100%;
            transition: all 0.4s ease;
        }

        .top-bar {
            display: flex !important;
            justify-content: space-between;
            align-items: center;
            padding: 16px 32px;
            position: fixed;
            top: 0;
            right: 0;
            left: 284px; /* Menyesuaikan lebar sidebar */
            background: rgba(0, 0, 0, 0.7);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            z-index: 9999;
            border-bottom: 1px solid rgba(255, 255, 255, 0.05);
            transition: all 0.4s ease;
        }

        @media (max-width: 1350px) {
            .top-bar {
                left: 0;
                padding: 12px 20px;
            }
        }

        /* Menu Toggle Mobile */
        .menu-toggle {
            display: none;
            background: rgba(255, 255, 255, 0.1);
            border: none;
            color: white;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            font-size: 1.2rem;
            margin-right: 15px;
        }

        .mobile-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, 0.7);
            z-index: 95;
            backdrop-filter: blur(4px);
        }

        .nav-arrows {
            display: flex;
            gap: 8px;
        }

        .nav-arrows button {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            background: rgba(0, 0, 0, 0.7);
            border: none;
            color: #ffffff;
            cursor: pointer;
        }

        .user-dropdown {
            display: flex;
            align-items: center;
            gap: 10px;
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.1);
            padding: 6px 16px 6px 6px;
            border-radius: 500px;
            cursor: pointer;
            position: relative;
            transition: all 0.3s ease;
        }

        .user-dropdown:hover {
            background: rgba(255, 255, 255, 0.1);
            transform: translateY(-2px);
        }

        .user-avatar {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            background: linear-gradient(135deg, #9d4edd, #c77dff);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #ffffff;
            font-weight: 700;
            box-shadow: 0 0 15px rgba(157, 78, 221, 0.4);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .user-name {
            color: #ffffff;
            font-weight: 600;
            font-size: 0.9rem;
        }

        .user-menu {
            position: absolute;
            top: calc(100% + 10px);
            right: 0;
            background: rgba(25, 25, 25, 0.98);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 16px;
            padding: 8px;
            min-width: 220px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.4);
            display: none;
            z-index: 1000;
            animation: slideDownFade 0.3s ease;
        }

        @keyframes slideDownFade {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .user-menu.show {
            display: block;
        }

        .user-menu a {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 16px;
            color: #e0e0e0;
            text-decoration: none;
            border-radius: 10px;
            transition: all 0.2s ease;
            font-weight: 500;
        }

        .user-menu a:hover {
            background: rgba(157, 78, 221, 0.2);
            color: #fff;
        }

        .content-section {
            display: none;
        }

        .content-section.active {
            display: block;
        }

        .hero-section {
            margin-bottom: 40px;
        }

        .hero-section h1 {
            font-size: 2.25rem;
            font-weight: 800;
            margin-bottom: 16px;
            letter-spacing: -1px;
            line-height: 1.2;
            background: linear-gradient(135deg, #ffffff 0%, #c77dff 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        @keyframes gradientShift {

            0%,
            100% {
                background-position: 0% 50%;
            }

            50% {
                background-position: 100% 50%;
            }
        }

        .search-container {
            display: flex;
            gap: 12px;
            max-width: 800px;
            margin-bottom: 16px;
        }

        .search-input {
            flex: 1;
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 500px;
            padding: 14px 24px;
            color: #ffffff;
            font-size: 0.95rem;
        }

        .search-input:focus {
            outline: none;
            border-color: #9d4edd;
            background: rgba(255, 255, 255, 0.15);
        }

        .search-btn {
            background: linear-gradient(135deg, #9d4edd, #7b2cbf);
            color: #ffffff;
            border: none;
            border-radius: 500px;
            padding: 14px 36px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            box-shadow: 0 10px 20px rgba(157, 78, 221, 0.3);
        }

        .search-btn:hover {
            transform: scale(1.05);
            background: #7b2cbf;
        }

        .category-pills {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
            margin: 24px 0;
        }

        .pill {
            background: rgba(255, 255, 255, 0.1);
            color: #ffffff;
            padding: 10px 24px;
            border-radius: 500px;
            font-size: 0.95rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        .pill:hover,
        .pill.active {
            background: #9d4edd;
            color: #ffffff;
            border-color: #9d4edd;
        }

        .scroll-section {
            margin-bottom: 40px;
        }

        .scroll-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 16px;
        }

        .scroll-header h2 {
            font-size: 1.25rem;
            font-weight: 700;
            color: #ffffff;
        }

        .scroll-header h2 i {
            color: #9d4edd;
            margin-right: 8px;
        }

        .scroll-controls {
            display: flex;
            gap: 12px;
        }

        .scroll-btn {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            background: rgba(0, 0, 0, 0.7);
            border: 1px solid rgba(255, 255, 255, 0.1);
            color: white;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .scroll-btn:hover {
            background: #9d4edd;
            color: #ffffff;
        }

        .nav-arrows button:hover {
            background: var(--primary, #9d4edd);
        }

        /* Genre Filter Pills */
        .genre-pill {
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.1);
            color: #b3b3b3;
            padding: 8px 18px;
            border-radius: 500px;
            cursor: pointer;
            font-size: 0.85rem;
            font-weight: 600;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 6px;
        }
        .genre-pill:hover {
            background: rgba(157, 78, 221, 0.15);
            border-color: rgba(157, 78, 221, 0.4);
            color: #c77dff;
        }
        .genre-pill.active {
            background: linear-gradient(135deg, #9d4edd, #c77dff);
            border-color: transparent;
            color: #fff;
            box-shadow: 0 4px 15px rgba(157, 78, 221, 0.35);
        }

        .scroll-container {
            overflow-x: auto;
            overflow-y: hidden;
            scroll-behavior: smooth;
            padding-bottom: 10px;
        }

        .scroll-container::-webkit-scrollbar {
            height: 8px;
        }

        .scroll-container::-webkit-scrollbar-track {
            background: rgba(255, 255, 255, 0.05);
            border-radius: 10px;
        }

        .scroll-container::-webkit-scrollbar-thumb {
            background: #535353;
            border-radius: 10px;
        }

        .scroll-container::-webkit-scrollbar-thumb:hover {
            background: #9d4edd;
        }

        .scroll-grid {
            display: flex;
            gap: 20px;
            min-width: min-content;
        }

        .scroll-grid .music-card {
            width: 190px;
            flex-shrink: 0;
        }

        .music-card {
            background: rgba(255, 255, 255, 0.03);
            border: 1px solid rgba(255, 255, 255, 0.05);
            border-radius: 24px;
            padding: 12px;
            width: 100%;
            max-width: 200px;
            flex-shrink: 0;
            cursor: pointer;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
        }

        .music-card:hover {
            background: rgba(255, 255, 255, 0.08);
            transform: translateY(-10px) scale(1.02);
            border-color: rgba(157, 78, 221, 0.3);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.4);
        }

        .card-image {
            position: relative;
            margin-bottom: 12px;
            border-radius: 18px;
            overflow: hidden;
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.4);
        }

        .card-image img {
            width: 100%;
            aspect-ratio: 16/9;
            object-fit: cover;
            transition: transform 0.5s ease;
        }

        .music-card:hover .card-image img {
            transform: scale(1.1);
        }

        .play-button {
            position: absolute;
            bottom: 12px;
            right: 12px;
            width: 48px;
            height: 48px;
            border-radius: 50%;
            background: #9d4edd;
            border: none;
            color: #ffffff;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            font-size: 1.4rem;
            opacity: 0;
            transform: translateY(10px) scale(0.8);
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            box-shadow: 0 8px 16px rgba(157, 78, 221, 0.4);
        }

        .playlist-song-item {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 10px;
            border-radius: 8px;
            cursor: pointer;
            transition: background 0.3s ease;
            border-bottom: 1px solid rgba(255, 255, 255, 0.05);
        }
        .playlist-song-item:last-child {
            border-bottom: none;
        }
        .playlist-song-item:hover {
            background: rgba(255, 255, 255, 0.08);
        }
        .playlist-song-item img {
            width: 48px;
            height: 48px;
            border-radius: 6px;
            object-fit: cover;
        }

        .playlist-song-info {
            flex: 1;
            overflow: hidden;
        }
        .playlist-song-title {
            color: #ffffff;
            font-size: 0.9rem;
            font-weight: 600;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            margin-bottom: 3px;
        }
        .playlist-song-artist {
            color: #b3b3b3;
            font-size: 0.8rem;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        /* Genre Collage Grid */
        .genre-collage {
            display: grid;
            grid-template-columns: 1fr 1fr;
            grid-template-rows: 1fr 1fr;
            aspect-ratio: 1;
            width: 100%;
            background: #282828;
            border-radius: 12px;
            overflow: hidden;
            margin-bottom: 16px;
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.4);
        }

        .genre-collage img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .genre-card {
            background: rgba(255, 255, 255, 0.03);
            border-radius: 16px;
            padding: 16px;
            transition: all 0.3s ease;
            cursor: pointer;
            width: 200px;
            flex-shrink: 0;
            border: 1px solid rgba(255, 255, 255, 0.05);
        }

        .genre-card:hover {
            background: rgba(255, 255, 255, 0.08);
            transform: translateY(-5px);
        }

        .genre-card .title {
            font-weight: 700;
            font-size: 1rem;
            margin-bottom: 4px;
            color: #fff;
        }

        .genre-card .subtitle {
            font-size: 0.8rem;
            color: #b3b3b3;
        }

        .music-card:hover .play-button {
            opacity: 1;
            transform: translateY(0);
        }

        .card-title {
            font-weight: 600;
            font-size: 0.95rem;
            margin-bottom: 4px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            color: #ffffff;
        }

        .card-subtitle {
            color: #a0a0a0;
            font-size: 0.8rem;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .card-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 12px;
        }

        .favorite-btn {
            background: none;
            border: none;
            color: #b3b3b3;
            font-size: 1rem;
            cursor: pointer;
            padding: 4px;
            transition: all 0.3s ease;
        }

        .favorite-btn:hover,
        .favorite-btn.active {
            color: #ff6b6b;
            transform: scale(1.2);
        }

        .search-grid {
            display: grid;
            grid-template-columns: repeat(6, 1fr);
            gap: 20px;
            margin-bottom: 48px;
        }

        /* Trending recommendations section inside search */
        .trending-recommendation {
            margin-bottom: 48px;
            margin-top: 24px;
        }

        .trending-badge {
            background: linear-gradient(135deg, #ff416c, #ff4b2b);
            display: inline-block;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: bold;
            margin-left: 12px;
            vertical-align: middle;
        }

        .trending-container {
            overflow-x: auto;
            padding-bottom: 16px;
        }

        .trending-flex {
            display: grid;
            grid-template-columns: repeat(6, 1fr);
            gap: 20px;
        }

        .search-results-container {
            max-height: 600px;
            overflow-y: auto;
            overflow-x: hidden;
            padding-right: 15px;
            margin-right: -15px;
        }

        .search-results-container::-webkit-scrollbar {
            width: 8px;
        }

        .search-results-container::-webkit-scrollbar-track {
            background: rgba(255, 255, 255, 0.05);
            border-radius: 10px;
        }

        .search-results-container::-webkit-scrollbar-thumb {
            background: #535353;
            border-radius: 10px;
        }

        .search-results-container::-webkit-scrollbar-thumb:hover {
            background: #9d4edd;
        }

        /* PREMIUM NOW PLAYING BAR */
        .now-playing-bar {
            position: fixed;
            bottom: 20px;
            left: 50%;
            transform: translateX(-50%);
            width: calc(100% - 40px);
            max-width: 1200px;
            height: 85px;
            background: rgba(20, 20, 25, 0.95);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 24px;
            display: none;
            justify-content: space-between;
            align-items: center;
            padding: 0 24px;
            z-index: 1000;
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.6);
            animation: slideUpFloating 0.6s cubic-bezier(0.23, 1, 0.32, 1);
        }

        @keyframes slideUpFloating {
            from {
                transform: translate(-50%, 100px);
                opacity: 0;
            }

            to {
                transform: translate(-50%, 0);
                opacity: 1;
            }
        }

        .now-playing-info {
            display: flex;
            align-items: center;
            gap: 16px;
            width: 30%;
            cursor: pointer;
        }

        .now-playing-info img {
            width: 56px;
            height: 56px;
            border-radius: 12px;
            object-fit: cover;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.5);
            background: #282828;
        }

        /* Prevent broken image icon */
        .now-playing-info img:not([src]),
        .now-playing-info img[src=""],
        .now-playing-info img[src="null"] {
            visibility: hidden;
        }

        .now-playing-info img[src]:not([src=""]) {
            visibility: visible;
        }

        /* Better container for thumb to show background */
        .now-playing-info {
            display: flex;
            align-items: center;
            gap: 16px;
            width: 30%;
            min-width: 200px;
            cursor: pointer;
        }

        .now-playing-thumb-container {
            width: 56px;
            height: 56px;
            flex-shrink: 0;
            background: #282828;
            border-radius: 8px;
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.5);
        }

        .now-playing-thumb-container i {
            color: #1ed760;
            font-size: 1.5rem;
        }

        .now-playing-text {
            overflow: hidden;
        }

        .now-playing-title {
            font-size: 0.9rem;
            font-weight: 600;
            color: #fff;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .now-playing-artist {
            font-size: 0.75rem;
            color: #b3b3b3;
            margin-top: 2px;
        }

        .player-controls-container {
            width: 40%;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 8px;
        }

        .player-buttons {
            display: flex;
            align-items: center;
            gap: 24px;
        }

        .player-buttons button {
            background: none;
            border: none;
            color: #b3b3b3;
            font-size: 1.2rem;
            cursor: pointer;
            transition: all 0.2s ease;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .player-buttons button:hover,
        .player-buttons button.active {
            color: #c77dff;
            transform: scale(1.1);
        }

        .play-pause-btn {
            width: 38px;
            height: 38px;
            background: #fff !important;
            color: #000 !important;
            border-radius: 50%;
            font-size: 1.4rem !important;
            box-shadow: 0 0 15px rgba(255, 255, 255, 0.2);
        }

        .play-pause-btn:hover {
            transform: scale(1.1) !important;
            box-shadow: 0 0 20px rgba(30, 215, 96, 0.4) !important;
        }

        .progress-bar-container {
            width: 100%;
            max-width: 500px;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .time-label {
            font-size: 0.75rem;
            color: #a7a7a7;
            min-width: 40px;
        }

        .progress-bar-bg {
            flex: 1;
            height: 4px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 2px;
            position: relative;
            cursor: pointer;
        }

        .progress-bar-bg:hover .progress-bar-fill {
            background: #9d4edd;
        }

        .progress-bar-bg:hover {
            height: 6px;
        }

        .progress-bar-fill {
            position: absolute;
            top: 0;
            left: 0;
            height: 100%;
            background: #fff;
            border-radius: 2px;
            width: 0%;
            transition: background 0.2s;
        }

        .volume-controls {
            width: 30%;
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 12px;
        }

        .volume-controls button {
            background: none;
            border: none;
            color: #b3b3b3;
            font-size: 1.2rem;
            cursor: pointer;
        }

        .volume-bar-bg {
            width: 100px;
            height: 4px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 2px;
            cursor: pointer;
            position: relative;
        }

        .volume-bar-fill {
            position: absolute;
            top: 0;
            left: 0;
            height: 100%;
            background: #fff;
            border-radius: 2px;
            width: 70%;
        }

        .volume-bar-bg:hover .volume-bar-fill {
            background: #9d4edd;
        }

        /* PREMIUM MODALS */
        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, 0.8);
            align-items: center;
            justify-content: center;
            z-index: 2000;
            animation: fadeIn 0.3s ease;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
            }

            to {
                opacity: 1;
            }
        }

        .modal.active {
            display: flex;
        }

        .modal-content {
            background: rgba(20, 20, 25, 0.98);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 32px;
            padding: 40px;
            width: 90%;
            max-width: 450px;
            box-shadow: 0 40px 100px rgba(0, 0, 0, 0.6);
            position: relative;
            transform: scale(0.9);
            transition: transform 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        }

        .modal.active .modal-content {
            transform: scale(1);
        }

        .modal-content h2 {
            font-size: 1.5rem;
            margin-bottom: 24px;
            text-align: center;
            font-weight: 700;
        }

        .input-group {
            margin-bottom: 20px;
        }

        .input-group label {
            display: block;
            margin-bottom: 8px;
            font-size: 0.85rem;
            color: #b3b3b3;
        }

        .form-control {
            width: 100%;
            background: rgba(255, 255, 255, 0.05);
            border: 2px solid transparent;
            border-radius: 12px;
            padding: 14px 18px;
            color: #fff;
            font-size: 1rem;
            transition: all 0.3s ease;
        }

        .form-control:focus {
            outline: none;
            background: rgba(255, 255, 255, 0.1);
            border-color: #9d4edd;
            box-shadow: 0 0 15px rgba(157, 78, 221, 0.2);
        }

        .btn-group {
            display: flex;
            gap: 12px;
            margin-top: 10px;
        }

        .btn-premium {
            flex: 1;
            padding: 14px 24px;
            border-radius: 500px;
            border: none;
            font-weight: 700;
            font-size: 0.95rem;
            cursor: pointer;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        .btn-primary {
            background: #9d4edd;
            color: #fff;
        }

        .btn-primary:hover {
            background: #7b2cbf;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(157, 78, 221, 0.3);
        }

        .btn-secondary {
            background: rgba(255, 255, 255, 0.1);
            color: #fff;
        }

        .btn-secondary:hover {
            background: rgba(255, 255, 255, 0.2);
        }

        /* PLAYLIST SELECTION LIST */
        .playlist-select-list {
            max-height: 300px;
            overflow-y: auto;
            margin: 0 -10px;
            padding: 0 10px;
        }

        .playlist-select-item {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px;
            border-radius: 12px;
            cursor: pointer;
            transition: all 0.2s ease;
            margin-bottom: 8px;
        }

        .playlist-select-item:hover {
            background: rgba(255, 255, 255, 0.1);
            transform: translateX(5px);
        }

        .playlist-select-item .icon-box {
            width: 48px;
            height: 48px;
            background: #282828;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
            color: #9d4edd;
        }

        .playlist-select-item .info {
            flex: 1;
        }

        .playlist-select-item .name {
            font-weight: 600;
            display: block;
        }

        .playlist-select-item .count {
            font-size: 0.75rem;
            color: #b3b3b3;
        }

        .modal-close {
            position: absolute;
            top: 20px;
            right: 20px;
            background: none;
            border: none;
            color: #b3b3b3;
            font-size: 1.2rem;
            cursor: pointer;
            transition: color 0.2s;
        }

        .modal-close:hover {
            color: #fff;
        }

        .modal-content[style*="max-width: 400px"] {
            max-width: 400px;
        }

        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 24px;
        }

        .modal-header h2 {
            font-size: 1.5rem;
        }

        .close-btn {
            background: none;
            border: none;
            color: #b3b3b3;
            font-size: 1.5rem;
            cursor: pointer;
        }

        .modal-player {
            position: relative;
            width: 100%;
            padding-top: 56.25%;
            background: #000;
            border-radius: 8px;
            overflow: hidden;
        }

        #youtube-player {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
        }

        .toast {
            position: fixed;
            bottom: 100px;
            left: 50%;
            transform: translateX(-50%);
            background: #282828;
            color: white;
            padding: 12px 24px;
            border-radius: 500px;
            display: none;
            z-index: 2000;
            animation: slideUp 0.3s ease;
        }

        .toast.show {
            display: block;
        }

        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translate(-50%, 20px);
            }

            to {
                opacity: 1;
                transform: translate(-50%, 0);
            }
        }

        .loading-spinner {
            text-align: center;
            padding: 40px;
        }

        .spinner {
            width: 40px;
            height: 40px;
            border: 3px solid #282828;
            border-top-color: #9d4edd;
            border-radius: 50%;
            animation: spin 1s linear infinite;
            margin: 0 auto 16px;
        }

        @keyframes spin {
            to {
                transform: rotate(360deg);
            }
        }

        .empty-state {
            text-align: center;
            padding: 60px;
            color: #b3b3b3;
        }

        @media (max-width: 1200px) {
            .search-grid {
                grid-template-columns: repeat(4, 1fr);
            }
        }

        @media (max-width: 992px) {
            .search-grid {
                grid-template-columns: repeat(3, 1fr);
            }
        }

        @media (max-width: 768px) {
            .search-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .scroll-controls {
                display: none;
            }
        }

        @media (max-width: 576px) {
            .search-grid {
                grid-template-columns: 1fr;
            }

            .scroll-grid .music-card {
                width: 140px;
            }

            .hero-section h1 {
                font-size: 1.8rem;
            }

            .search-container {
                flex-direction: column;
            }

            .category-pills {
                overflow-x: auto;
                flex-wrap: nowrap;
                padding-bottom: 10px;
                -webkit-overflow-scrolling: touch;
            }

            .pill {
                white-space: nowrap;
            }

            .scroll-grid {
                grid-template-columns: repeat(auto-fill, minmax(140px, 1fr));
                gap: 15px;
            }
        }

        /* =======================================================
           MASTER RESPONSIVE BREAKPOINTS
           ======================================================= */

        /* Tablet & Large Mobile: sidebar menjadi drawer */
        @media (max-width: 1350px) {
            .sidebar {
                position: fixed;
                left: -100%;
                width: 280px;
                transition: left 0.4s cubic-bezier(0.4, 0, 0.2, 1);
                box-shadow: 20px 0 60px rgba(0, 0, 0, 0.5);
                z-index: 1000;
            }

            .sidebar-active .sidebar {
                left: 0;
            }

            .main-content {
                margin-left: 0;
                padding: 0 20px 120px;
            }

            .menu-toggle {
                display: flex;
            }

            .sidebar-active .mobile-overlay {
                display: block;
                z-index: 900;
            }

            .top-bar {
                padding: 12px 0;
            }

            .hero-section h1 {
                font-size: 1.8rem;
            }

            /* --- Now Playing Bar: Tablet --- */
            .now-playing-bar {
                height: 80px;
                padding: 0 12px;
                background: rgba(15, 15, 15, 0.98);
                display: flex !important;
            }

            .now-playing-info {
                flex: 1;
                min-width: 0;
                width: auto;
                gap: 10px;
            }

            .now-playing-info img,
            .now-playing-thumb-container {
                width: 48px;
                height: 48px;
                border-radius: 6px;
            }

            .now-playing-title {
                font-size: 0.88rem;
                max-width: 150px;
            }

            .now-playing-artist {
                font-size: 0.75rem;
            }

            .player-controls-container {
                width: auto;
                flex-shrink: 0;
                display: flex;
                flex-direction: row;
                /* Horizontal on mobile for better space */
                align-items: center;
            }

            .player-buttons {
                gap: 12px;
            }

            .player-buttons button {
                font-size: 1.1rem;
            }

            .play-pause-btn {
                width: 42px !important;
                height: 42px !important;
                font-size: 1.4rem !important;
            }

            .progress-bar-container {
                position: absolute;
                top: 0;
                left: 0;
                right: 0;
                width: 100%;
                max-width: 100%;
                height: 4px;
                padding: 0;
                margin: 0;
                z-index: 10;
            }

            .progress-bar-bg {
                height: 100%;
                background: rgba(255, 255, 255, 0.1);
                border-radius: 0;
            }

            .time-label,
            .volume-controls {
                display: none;
            }
        }

        /* Mobile (<= 768px) */
        @media (max-width: 768px) {
            .now-playing-bar {
                height: 68px;
                padding: 0 12px;
            }

            .now-playing-info img {
                width: 42px;
                height: 42px;
                border-radius: 4px;
            }

            .now-playing-title {
                font-size: 0.85rem;
                max-width: 130px;
            }

            .now-playing-artist {
                font-size: 0.72rem;
            }

            .player-buttons {
                gap: 10px;
            }

            .player-buttons button {
                font-size: 1rem;
            }

            .play-pause-btn {
                width: 36px !important;
                height: 36px !important;
                font-size: 1.2rem !important;
            }
        }

        /* Small Mobile (<= 480px) */
        @media (max-width: 480px) {
            .main-content {
                padding: 0 12px 110px;
            }

            .hero-section h1 {
                font-size: 1.5rem;
            }

            .search-container {
                flex-direction: column;
            }

            .search-btn {
                width: 100%;
            }

            .scroll-grid .music-card {
                width: 140px;
            }

            /* Now Playing: Ultra compact */
            .now-playing-bar {
                height: 64px;
                padding: 0 10px;
            }

            .now-playing-info img {
                width: 38px;
                height: 38px;
            }

            .now-playing-title {
                font-size: 0.82rem;
                max-width: 110px;
            }

            .now-playing-artist {
                display: none;
            }

            /* Sembunyikan shuffle & repeat di HP kecil */
            #shuffleBtn,
            #repeatBtn {
                display: none;
            }

            .player-buttons {
                gap: 8px;
            }

            .play-pause-btn {
                width: 34px !important;
                height: 34px !important;
                font-size: 1.1rem !important;
            }
        }
    </style>
</head>

<body>
    <div class="app-container" id="appContainer">
        <div class="mobile-overlay" id="mobileOverlay" onclick="toggleSidebar()"></div>
        <aside class="sidebar" id="mainSidebar">
            <div class="logo">
                <svg width="40" height="40" viewBox="0 0 40" fill="none" xmlns="http://www.w3.org/2000/svg"
                    style="flex-shrink:0;">
                    <!-- Staff Lines (Accent Purple) -->
                    <line x1="2" y1="14" x2="38" y2="14" stroke="#9d4edd" stroke-width="1.2" stroke-linecap="round"
                        opacity="0.6" />
                    <line x1="2" y1="20" x2="38" y2="20" stroke="#9d4edd" stroke-width="1.2" stroke-linecap="round"
                        opacity="0.6" />
                    <line x1="2" y1="26" x2="38" y2="26" stroke="#9d4edd" stroke-width="1.2" stroke-linecap="round"
                        opacity="0.6" />
                    <line x1="2" y1="32" x2="38" y2="32" stroke="#9d4edd" stroke-width="1.2" stroke-linecap="round"
                        opacity="0.6" />

                    <!-- Beamed Note (Brilliant White) -->
                    <path d="M14.5 31.5V13.5L29.5 9.5V27.5M14.5 18.5L29.5 14.5" stroke="white" stroke-width="2.5"
                        stroke-linecap="round" stroke-linejoin="round" />
                    <circle cx="11.5" cy="31.5" r="4.5" fill="white" />
                    <circle cx="26.5" cy="27.5" r="4.5" fill="white" />
                </svg>
                <span> Ngadangu Music</span>
            </div>
            <div class="nav-main">
                <div class="nav-link active" data-section="home"><i class="bi bi-house-fill"></i><span>Home</span></div>
                <div class="nav-link" data-section="search"><i class="bi bi-search"></i><span>Search</span></div>
                <div class="nav-link" data-section="channels"><i class="bi bi-mic"></i><span>Channels</span></div>
                <div class="nav-link" data-section="history"><i class="bi bi-clock-history"></i><span>History</span>
                </div>
                <div class="nav-link" data-section="favorites"><i class="bi bi-heart"></i><span>Favorites</span></div>
            </div>
            <div class="playlist-section">
                <div class="playlist-title">MY PLAYLISTS</div>
                <div class="playlist-item" onclick="showCreatePlaylistModal()"><i
                        class="bi bi-plus-square"></i><span>Buat Playlist</span></div>
                <div id="userPlaylists"></div>
            </div>

        </aside>

        <main class="main-content">
            <div class="top-bar">
                <div style="display:flex; align-items:center;">
                    <button class="menu-toggle" onclick="toggleSidebar()"><i class="bi bi-list"></i></button>
                    <div class="nav-arrows" style="display:none;"><button onclick="history.back()"><i
                                class="bi bi-chevron-left"></i></button><button onclick="history.forward()"><i
                                class="bi bi-chevron-right"></i></button></div>

                </div>
                <div class="user-dropdown" onclick="toggleUserMenu()">
                    <div id="headerUserAvatar" class="user-avatar" style="overflow:hidden; display:flex; align-items:center; justify-content:center;">
                        <?php if(!empty($userPhoto)): ?>
                            <img src="<?php echo htmlspecialchars($userPhoto); ?>" style="width:100%; height:100%; object-fit:cover;" onerror="this.style.display='none'; this.nextElementSibling.style.display='block';">
                            <i class="bi bi-person" style="display:none;"></i>
                        <?php else: ?>
                            <i class="bi bi-person"></i>
                        <?php endif; ?>
                    </div>
                    <span class="user-name"><?php echo htmlspecialchars($username); ?></span>
                    <i class="bi bi-chevron-down"></i>

                    <div class="user-menu" id="userMenu">
                        <?php if ($isLoggedIn): ?>
                            <a href="javascript:void(0)" onclick="showSection('profile')">
                                <i class="bi bi-person-circle"></i> Profil Saya
                            </a>
                            <a href="logout.php" style="color: #ff6b6b;">
                                <i class="bi bi-box-arrow-right"></i> Logout
                            </a>
                        <?php else: ?>
                            <a href="login.php"><i class="bi bi-box-arrow-in-right"></i> Login</a>
                            <a href="register.php"><i class="bi bi-person-plus"></i> Register</a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <div id="home-section" class="content-section active">
                <div class="hero-section">
                    <h1>Dengarkan Musik Favoritmu</h1>
                    <p style="color:#b3b3b3; margin-top:-15px; margin-bottom:25px;">Temukan koleksi musik terbaik dan putar kapan saja secara gratis.</p>
                </div>
                <div class="scroll-section">
                    <div class="scroll-header">
                        <h2><i class="bi bi-fire"></i> Lagu Sedang Hits</h2>
                    </div>
                    <div class="scroll-container" id="trendingScroll">
                        <div class="scroll-grid" id="trendingGrid">
                            <div class="loading-spinner" style="margin: 0 auto;">
                                <div class="spinner"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- SEARCH SECTION -->
            <div id="search-section" class="content-section">
                <div class="hero-section">
                    <h1>Search Music</h1>
                    <div class="search-container">
                        <input type="text" id="searchInput" class="search-input"
                            placeholder="Cari lagu, artis, atau album...">
                        <button class="search-btn" onclick="performSearch()"><i class="bi bi-search"></i> Cari</button>
                    </div>
                </div>

                <!-- GENRE FILTER PILLS -->
                <div id="genreFilterBar" style="display:flex; flex-wrap:wrap; gap:10px; margin-bottom:28px;">
                    <button class="genre-pill active" data-genre="all" onclick="filterByGenre('all', this)"><i class="bi bi-music-note-list"></i> Semua</button>
                    <!-- Genre pills dimuat dinamis oleh JS -->
                </div>

                <!-- TRENDING RECOMMENDATION SECTION (HITS TERBARU) -->
                <div class="trending-recommendation" id="searchDefaultContent">
                    <div class="scroll-header">
                        <h2><i class="bi bi-fire"></i> Sedang Hits & Rekomendasi</h2>
                    </div>
                    <div class="search-results-container">
                        <div id="trendingRecommendationsGrid" class="search-grid"></div>
                    </div>
                </div>

                <div class="search-results-container">
                    <div id="searchResultsGrid" class="search-grid"></div>
                </div>
            </div>

            <div id="history-section" class="content-section">...</div>
            <div id="favorites-section" class="content-section">...</div>
            
            <!-- CHANNELS SECTION -->
            <div id="channels-section" class="content-section">
                <div class="hero-section">
                    <h1>Channels (Artists)</h1>
                    <p style="color:#b3b3b3; margin-top:-15px; margin-bottom:25px;">Follow artis favorit Anda untuk terus mendapat update lagu-lagunya.</p>
                </div>
                <div class="search-results-container">
                    <div id="channelsGrid" class="search-grid">
                        <div class="loading-spinner" style="margin: 0 auto; grid-column: 1 / -1;">
                            <div class="spinner"></div>
                        </div>
                    </div>
                </div>
            </div>


            <!-- PROFILE SECTION -->
            <div id="profile-section" class="content-section">
                <div class="hero-section" style="display:flex; align-items:center; gap:30px; padding: 40px; background: linear-gradient(135deg, rgba(157, 78, 221, 0.2), #000); border-radius: 24px; margin-bottom: 40px; border: 1px solid rgba(255,255,255,0.05);">
                    <div id="profileDisplayAvatar" class="profile-avatar-large" style="width: 150px; height: 150px; border-radius: 50%; background: linear-gradient(135deg, var(--primary), var(--secondary)); display:flex; align-items:center; justify-content:center; font-size: 4rem; color: white; border: 4px solid rgba(255,255,255,0.1); box-shadow: 0 20px 40px rgba(0,0,0,0.5); overflow: hidden;">
                        <?php if(!empty($userPhoto)): ?>
                            <img src="<?php echo htmlspecialchars($userPhoto); ?>" style="width:100%; height:100%; object-fit:cover;" onerror="this.style.display='none'; this.nextElementSibling.style.display='block';">
                            <i class="bi bi-person" style="display:none;"></i>
                        <?php else: ?>
                            <i class="bi bi-person"></i>
                        <?php endif; ?>
                    </div>
                    <div style="flex:1;">
                        <h1 id="profileDisplayName" style="margin:0; font-size: 2.5rem; letter-spacing: -1px;"><?php echo htmlspecialchars($username); ?></h1>
                        <p style="color:var(--text-dim); margin-top:5px; font-size: 1.1rem;"><i class="bi bi-star-fill" style="color:#ffc107;"></i> Music Enthusiast</p>
                        <div style="display:flex; gap:15px; margin-top:20px;">
                            <button onclick="showProfileEditModal()" class="btn-premium btn-primary" style="padding: 10px 20px; font-size: 0.9rem;">
                                <i class="bi bi-pencil-square"></i> Perbarui Profil
                            </button>
                        </div>
                    </div>
                </div>

                <div class="profile-content-grid" style="display: grid; grid-template-columns: 1fr; gap: 40px;">
                    <!-- Followed Artists -->
                    <div class="followed-artists-container">
                        <div class="scroll-header" style="margin-bottom: 25px;">
                            <h2 style="font-size: 1.6rem;"><i class="bi bi-mic-fill" style="color:var(--primary);"></i> Channel Diikuti</h2>
                            <p style="color:#b3b3b3; font-size: 0.9rem;">Artis-artis favorit yang Anda ikuti.</p>
                        </div>
                        <div id="followedArtistsGrid" class="search-grid">
                            <!-- Populated via JS -->
                            <div class="empty-state">Memuat channel diikuti...</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- ARTIST DETAIL SECTION -->
            <div id="artist-detail-section" class="content-section">
                <div class="hero-section" id="artistDetailHero" style="display:flex; align-items:center; gap:30px; padding: 40px; background: linear-gradient(to bottom, rgba(157, 78, 221, 0.2), transparent); border-radius: 24px; margin-bottom: 30px;">
                    <div id="artistDetailAvatar" style="width: 150px; height: 150px; border-radius: 50%; overflow: hidden; border: 4px solid var(--primary); box-shadow: 0 15px 35px rgba(0,0,0,0.5); background: var(--glass); flex-shrink:0;">
                    </div>
                    <div>
                        <button onclick="showSection('channels')" style="background:rgba(255,255,255,0.05); border:1px solid rgba(255,255,255,0.1); color:white; padding: 6px 12px; border-radius: 20px; cursor:pointer; margin-bottom:15px; display:inline-flex; align-items:center; gap:6px; font-size: 0.85rem; transition: 0.3s;">
                            <i class="bi bi-arrow-left"></i> Kembali ke Channel
                        </button>
                        <h1 id="artistDetailName" style="margin:0; font-size: 2.8rem; letter-spacing: -1px;">-</h1>
                        <p id="artistDetailBio" style="color:#b3b3b3; margin-top:10px; max-width: 600px; line-height: 1.6; margin-bottom: 20px;">-</p>
                        <button onclick="playArtistSongs()" class="btn-premium btn-primary" style="padding: 12px 28px; font-weight:700; border-radius:50px; display:inline-flex; align-items:center; gap:10px; box-shadow: 0 10px 20px rgba(157, 78, 221, 0.4);">
                            <i class="bi bi-play-circle-fill" style="font-size: 1.4rem;"></i> Putar Semua
                        </button>
                    </div>
                </div>
                <div class="scroll-section">
                    <div class="scroll-header">
                        <h2 style="font-size: 1.5rem;"><i class="bi bi-music-note-list" style="color:var(--primary);"></i> Diskografi</h2>
                    </div>
                    <div class="search-results-container">
                        <div id="artistSongsGrid" class="search-grid"></div>
                    </div>
                </div>
            </div>
    </div>
    </div>

    <!-- PREMIUM NOW PLAYING BAR -->
    <div class="now-playing-bar" id="nowPlayingBar" style="display: none;">
        <div class="now-playing-info" onclick="openPlayerDetail()">
            <div class="now-playing-thumb-container">
                <img src="" id="nowPlayingThumbnail"
                    onerror="this.style.display='none'; this.parentElement.querySelector('i').style.display='block';">
                <i class="bi bi-music-note-beamed" style="display: none;"></i>
            </div>
            <div class="now-playing-text">
                <div class="now-playing-title" id="nowPlayingTitle">Pilih Lagu...</div>
                <div class="now-playing-artist" id="nowPlayingChannel">Memuat data musik</div>
            </div>
        </div>

        <div class="player-controls-container">
            <div class="player-buttons">
                <button id="shuffleBtn" onclick="toggleShuffle()" title="Shuffle"><i class="bi bi-shuffle"></i></button>
                <button onclick="previousTrack()" title="Lagu Sebelumnya"><i class="bi bi-skip-start-fill"></i></button>
                <button class="play-pause-btn" id="playPauseBtn" onclick="togglePlayPause()" title="Play/Pause"><i
                        class="bi bi-play-fill"></i></button>
                <button onclick="nextTrack()" title="Lagu Berikutnya"><i class="bi bi-skip-end-fill"></i></button>
                <button id="repeatBtn" onclick="toggleRepeat()" title="Repeat"><i class="bi bi-repeat"></i></button>
            </div>
            <div class="progress-bar-container">
                <span class="time-label" id="currentTime">0:00</span>
                <div class="progress-bar-bg" onclick="seekTo(event)">
                    <div class="progress-bar-fill" id="progressFilled"></div>
                </div>
                <span class="time-label" id="totalTime">0:00</span>
            </div>
        </div>

        <div class="volume-controls">
            <i class="bi bi-clock-history" style="margin-right: 15px; cursor:pointer;" onclick="showSection('history')"
                title="Buka Riwayat"></i>
            <button onclick="toggleMute()"><i class="bi bi-volume-up" id="volumeIcon"></i></button>
            <div class="volume-bar-bg" onclick="changeVolume(event)">
                <div class="volume-bar-fill" id="volumeFilled"></div>
            </div>
        </div>
    </div>

    <!-- PLAYER MODAL (YOUTUBE CONTAINER) -->
    <div class="modal" id="playerModal">
        <div class="modal-content player-modal-content" style="max-width: 800px !important;">
            <button class="modal-close" onclick="closePlayerDetail()"><i class="bi bi-x-lg"></i></button>
            <div class="modal-player">
                <div id="youtube-player"></div>
            </div>
        </div>
    </div>

    <!-- MODAL BUAT PLAYLIST -->
    <div class="modal" id="createPlaylistModal">
        <div class="modal-content">
            <button class="modal-close" onclick="closeCreatePlaylistModal()"><i class="bi bi-x-lg"></i></button>
            <h2 style="margin-bottom: 24px; display: flex; align-items: center; justify-content: center; gap: 12px;">
                <i class="bi bi-music-note-list" style="color: #9d4edd;"></i>
                Buat Playlist
            </h2>
            <div class="input-group">
                <label style="font-weight: 600; color: #ffffff;">Nama Playlist</label>
                <input type="text" id="newPlaylistName" class="form-control" placeholder="Misal: Chill Vibes ✨"
                    style="padding: 16px 20px;">
            </div>
            <div class="btn-group" style="margin-top: 24px;">
                <button class="btn-premium btn-primary" onclick="createPlaylist()">
                    <i class="bi bi-plus-lg"></i> Buat Sekarang
                </button>
                <button class="btn-premium btn-secondary" onclick="closeCreatePlaylistModal()">
                    Batal
                </button>
            </div>
        </div>
    </div>

    <!-- MODAL EDIT PLAYLIST -->
    <div class="modal" id="editPlaylistModal">
        <div class="modal-content">
            <button class="modal-close" onclick="closeEditPlaylistModal()"><i class="bi bi-x-lg"></i></button>
            <h2 style="margin-bottom: 24px; display: flex; align-items: center; justify-content: center; gap: 12px;">
                <i class="bi bi-pencil-square" style="color: #c77dff;"></i>
                Edit Nama Playlist
            </h2>
            <input type="hidden" id="editPlaylistId">
            <div class="input-group">
                <label style="font-weight: 600; color: #ffffff;">Nama Baru</label>
                <input type="text" id="editPlaylistName" class="form-control" placeholder="Masukkan nama baru..."
                    style="padding: 16px 20px;">
            </div>
            <div class="btn-group" style="margin-top: 24px;">
                <button class="btn-premium btn-primary" onclick="updatePlaylist()">
                    <i class="bi bi-check2-circle"></i> Simpan Nama
                </button>
                <button class="btn-premium btn-secondary" onclick="closeEditPlaylistModal()">
                    Batal
                </button>
            </div>
        </div>
    </div>

    <!-- MODAL TAMBAH KE PLAYLIST -->
    <div class="modal" id="addToPlaylistModal">
        <div class="modal-content">
            <button class="modal-close" onclick="closeAddToPlaylistModal()"><i class="bi bi-x-lg"></i></button>
            <h2>Tambah ke Playlist</h2>
            <p style="text-align: center; color: #b3b3b3; margin-top: -15px; margin-bottom: 25px; font-size: 0.9rem;">
                Pilih koleksi untuk menyimpan lagu ini</p>
            <div id="playlistSelectList" class="playlist-select-list">
                <!-- List playlist dimuat di sini -->
            </div>
            <div style="margin-top: 20px;">
                <button class="btn-premium btn-secondary" onclick="closeAddToPlaylistModal()" style="width:100%">
                    Mungkin Nanti
                </button>
            </div>
        </div>
    </div>

    <!-- MODAL DETAIL PLAYLIST -->
    <div class="modal" id="playlistDetailModal">
        <div class="modal-content" style="max-width: 600px;">
            <button class="modal-close" onclick="window.closePlaylistDetailModal()"><i class="bi bi-x-lg"></i></button>
            <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:10px;">
                <h2 id="playlistDetailTitle" style="margin:0;">Nama Playlist</h2>
            </div>
            <div id="playlistSongsList" class="playlist-song-list"
                style="max-height: 400px; overflow-y: auto; margin-top: 20px;">
                <!-- Lagu-lagu akan muncul di sini -->
            </div>
        </div>
    </div>

    <!-- MODAL KONFIRMASI KUSTOM -->
    <div class="modal" id="customConfirmModal">
        <div class="modal-content" style="max-width: 400px; text-align: center;">
            <div style="font-size: 3rem; color: #ff6b6b; margin-bottom: 15px;"><i
                    class="bi bi-exclamation-triangle"></i></div>
            <h2 style="margin-bottom: 10px;">Konfirmasi</h2>
            <p id="confirmMessage" style="color: #b3b3b3; margin-bottom: 25px;">Apakah Anda yakin?</p>
            <div style="display: flex; gap: 10px;">
                <button id="btnConfirmYes" class="btn-premium btn-primary"
                    style="flex: 1; background: #ff6b6b;">Hapus</button>
                <button onclick="window.closeConfirm()" class="btn-premium btn-secondary"
                    style="flex: 1;">Batal</button>
            </div>
        </div>
    </div>

    <!-- MODAL PERBARUI PROFIL -->
    <div class="modal" id="profileModal">
        <div class="modal-content" style="max-width: 450px;">
            <button class="modal-close" onclick="closeProfileModal()"><i class="bi bi-x-lg"></i></button>
            <h2 style="margin-bottom: 24px;"><i class="bi bi-person-circle"></i> Perbarui Profil</h2>

            <form id="profileForm" onsubmit="handleProfileUpdate(event)">
                <div class="input-group">
                    <label>Username</label>
                    <input type="text" id="prof_username" name="username" class="form-control" placeholder="Username"
                        required>
                </div>
                <div class="input-group">
                    <label>Nama Lengkap</label>
                    <input type="text" id="prof_nama" name="nama" class="form-control" placeholder="Nama Anda" required>
                </div>
                <div class="input-group">
                    <label>Email</label>
                    <input type="email" id="prof_email" name="email" class="form-control" placeholder="email@contoh.com"
                        required>
                </div>
                <div class="input-group">
                    <label>Pilih Foto Profil</label>
                    <input type="file" id="prof_photo_file" name="photo_file" class="form-control" accept="image/*" style="padding: 10px; border: 1px dashed rgba(255,255,255,0.2); background: rgba(255,255,255,0.03);">
                    <input type="hidden" id="prof_photo" name="photo">
                    <p style="font-size:0.75rem; color:var(--text-dim); margin-top:5px;">Format: JPG, PNG, WebP (Max 2MB)</p>
                </div>
                <div class="input-group">
                    <label>Password Baru (Kosongkan jika tidak ingin ganti)</label>
                    <input type="password" id="prof_password" name="password" class="form-control"
                        placeholder="••••••••">
                </div>

                <div class="btn-group" style="margin-top: 24px;">
                    <button type="submit" class="btn-premium btn-primary">
                        <i class="bi bi-check2-circle"></i> Simpan Perubahan
                    </button>
                    <button type="button" class="btn-premium btn-secondary" onclick="closeProfileModal()">
                        Batal
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- MODAL LOGIN PROMPT UNTUK GUEST -->
    <div class="modal" id="guestLoginModal">
        <div class="modal-content" style="max-width: 380px; text-align: center;">
            <button class="modal-close"
                onclick="document.getElementById('guestLoginModal').classList.remove('active')"><i
                    class="bi bi-x-lg"></i></button>
            <div
                style="font-size: 3.5rem; margin-bottom: 16px; background: linear-gradient(135deg, #9d4edd, #c77dff); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">
                <i class="bi bi-lock-fill"></i>
            </div>
            <h2 style="margin-bottom: 10px;">Login Diperlukan</h2>
            <p id="guestModalFeatureName" style="color: #b3b3b3; margin-bottom: 6px; font-size: 0.95rem;">Fitur ini
                hanya tersedia untuk akun terdaftar.</p>
            <p style="color: #6b6b6b; margin-bottom: 28px; font-size: 0.85rem;">Daftar gratis atau login untuk menikmati
                fitur penuh!</p>
            <div style="display: flex; gap: 10px; flex-direction: column;">
                <a href="login.php" class="btn-premium btn-primary"
                    style="text-decoration:none; display:flex; align-items:center; justify-content:center; gap:8px; padding:14px;">
                    <i class="bi bi-box-arrow-in-right"></i> Login Sekarang
                </a>
                <a href="register.php" class="btn-premium btn-secondary"
                    style="text-decoration:none; display:flex; align-items:center; justify-content:center; gap:8px; padding:14px;">
                    <i class="bi bi-person-plus"></i> Buat Akun Baru
                </a>
                <button onclick="document.getElementById('guestLoginModal').classList.remove('active')"
                    class="btn-premium" style="background:none; color:#6b6b6b; font-size:0.85rem; padding:10px;">
                    Lanjutkan sebagai Tamu
                </button>
            </div>
        </div>
    </div>

    <div class="toast" id="toast"></div>

    <script>
        // ========== USER-SPECIFIC STORAGE KEY ==========
        // Key unik berdasarkan user_id dari session PHP
        const USER_STORAGE_KEY = '<?php echo $isLoggedIn ? "user_" . $_SESSION["user_id"] : "guest"; ?>';
        const IS_LOGGED_IN = <?php echo $isLoggedIn ? 'true' : 'false'; ?>;

        // ========== DIAGNOSTIC & GLOBAL DATA ==========
        window.playHistory = [];
        window.favorites = [];
        window.playlists = [];

        function showGuestLoginModal(featureName) {
            const label = document.getElementById('guestModalFeatureName');
            if (label) label.textContent = `Fitur "${featureName}" hanya tersedia untuk akun terdaftar.`;
            document.getElementById('guestLoginModal').classList.add('active');
        }
        window.showGuestLoginModal = showGuestLoginModal;

        window.clearHistory = function () {
            window.customConfirm('⚠️ Anda yakin ingin menghapus seluruh daftar riwayat baru-baru ini?', () => {
                window.playHistory = [];
                localStorage.removeItem(USER_STORAGE_KEY + '_history');
                if (window.displayHistory) window.displayHistory();
                if (window.showToast) window.showToast('✅ Riwayat berhasil dibersihkan!');
            });
        };

        window.displayHistory = function () {
            const grid = document.getElementById('historyGrid');
            if (!grid) return;
            if (!window.playHistory || window.playHistory.length === 0) {
                grid.innerHTML = '<div class="empty-state" style="grid-column: 1/-1; padding: 100px 0;">🕒 <br><br> Belum ada lagu yang Anda putar baru-baru ini.</div>';
            } else {
                grid.innerHTML = window.playHistory.map(s => createMusicCard(s, false)).join('');
            }
        };
        // ========== DATA & SYNC ==========
        let musicDatabase = []; // Sekarang dinamis dari DB!

        async function fetchLibraryFromDB() {
            try {
                const res = await fetch('../app/api/music.php?action=all');
                const json = await res.json();
                if (json.success) {
                    musicDatabase = json.data;
                    refreshAllGrids();
                }
            } catch (err) { console.error('Gagal sinkron data: ', err); }
        }

        function refreshAllGrids() {
            // Update Trending Grid
            const trendingGrid = document.getElementById('trendingGrid');
            if (trendingGrid) {
                trendingGrid.innerHTML = musicDatabase.slice(0, 12).map(s => createMusicCard(s, true)).join('');
            }

            // Update Search & Recommendations
            loadTrendingRecommendations();
        }

        // Trending hits (untuk rekomendasi)
        const trendingHits = () => musicDatabase.slice(0, 10);

        let player = null, playerReady = false, currentPlaylist = [], currentIndex = -1, progressInterval = null;
        let currentVolume = 70, isMuted = false, currentSearchResults = [];

        function extractVideoId(url) {
            if (!url) return '';
            if (url.length === 11) return url;
            const regExp = /^.*(youtu\.be\/|v\/|u\/\w\/|embed\/|watch\?v=|\&v=)([^#\&\?]*).*/;
            const match = url.match(regExp);
            return (match && match[2].length === 11) ? match[2] : url;
        }
        window.extractVideoId = extractVideoId;

        window.deletePlaylist = function (id) {
            const p = window.playlists.find(x => x.id === id);
            const name = p ? p.name : 'playlist ini';

            window.customConfirm(`⚠️ Hapus playlist "${name}" secara permanen?`, () => {
                window.playlists = window.playlists.filter(x => x.id !== id);
                localStorage.setItem(USER_STORAGE_KEY + '_playlists', JSON.stringify(window.playlists));
                if (window.displayPlaylists) window.displayPlaylists();
                if (window.showToast) window.showToast('🗑️ Playlist telah dihapus');
            });
        };

        window.customConfirm = function (msg, onYes) {
            document.getElementById('confirmMessage').textContent = msg;
            const btnYes = document.getElementById('btnConfirmYes');
            btnYes.onclick = () => {
                onYes();
                window.closeConfirm();
            };
            document.getElementById('customConfirmModal').classList.add('active');
        };

        window.closeConfirm = function () {
            document.getElementById('customConfirmModal').classList.remove('active');
        };

        window.createPlaylist = function () {
            if (!IS_LOGGED_IN) { showGuestLoginModal('Buat Playlist'); return; }
            let name = document.getElementById('newPlaylistName').value.trim();
            if (!name) return window.showToast('Masukkan nama playlist!');
            window.playlists.push({ id: Date.now().toString(), name, cover: 'https://via.placeholder.com/300', songs: [] });
            localStorage.setItem(USER_STORAGE_KEY + '_playlists', JSON.stringify(window.playlists));
            if (window.displayPlaylists) window.displayPlaylists();
            if (window.closeCreatePlaylistModal) window.closeCreatePlaylistModal();
            window.showToast(`✅ Playlist "${name}" dibuat`);
        };

        // ---------- CORE FUNCTIONS ----------
        function onYouTubeIframeAPIReady() {
            console.log('YouTube API Ready');
            player = new YT.Player('youtube-player', {
                height: '100%',
                width: '100%',
                videoId: '',
                playerVars: {
                    'autoplay': 0,
                    'controls': 1,
                    'rel': 0,
                    'origin': window.location.origin
                },
                events: {
                    onReady: (e) => {
                        playerReady = true;
                        console.log('Player Object Ready');
                        player.setVolume(currentVolume);
                        updateVolumeDisplay();
                    },
                    onStateChange: onPlayerStateChange,
                    onError: (e) => {
                        console.error('YouTube Error:', e.data);
                        let msg = 'Error Video';
                        if (e.data === 2) msg = 'ID Video tidak valid';
                        if (e.data === 5) msg = 'Masalah Player/HTML5';
                        if (e.data === 100) msg = 'Video tidak ditemukan';
                        if (e.data === 101 || e.data === 150) msg = 'Pemilik melarang video diputar di luar YouTube';
                        showToast(`❌ ${msg} (Code: ${e.data})`);
                    }
                }
            });
        }

        function onPlayerStateChange(e) {
            if (e.data === YT.PlayerState.PLAYING) {
                document.getElementById('playPauseBtn').innerHTML = '<i class="bi bi-pause-fill"></i>';
                startProgressTimer();
            } else if (e.data === YT.PlayerState.PAUSED) {
                document.getElementById('playPauseBtn').innerHTML = '<i class="bi bi-play-fill"></i>';
                stopProgressTimer();
            } else if (e.data === YT.PlayerState.ENDED) {
                if (repeatMode === 2) {
                    player.playVideo();
                } else if (repeatMode === 1 || isShuffle || currentIndex < currentPlaylist.length - 1) {
                    nextTrack();
                }
            }
        }

        function playVideo(song, playlist, idx) {
            if (!song) return;
            currentPlaylist = playlist || [song];
            currentIndex = idx || 0;

            const vidId = extractVideoId(song.youtube_id || song.id);

            const bar = document.getElementById('nowPlayingBar');
            const thumbImg = document.getElementById('nowPlayingThumbnail');
            const thumbIcon = thumbImg.parentElement.querySelector('i');

            bar.style.display = 'flex';
            thumbImg.src = song.thumbnail || '';
            thumbImg.style.display = song.thumbnail ? 'block' : 'none';
            if (thumbIcon) thumbIcon.style.display = song.thumbnail ? 'none' : 'block';

            document.getElementById('nowPlayingTitle').textContent = truncate(song.title, 30);
            document.getElementById('nowPlayingChannel').textContent = song.artist || 'Unknown';

            if (player && playerReady) {
                try {
                    player.loadVideoById(vidId);
                    addToHistory(song); // Catat ke riwayat

                    // 📊 Laporan Statistik ke Database
                    const statId = vidId;
                    fetch(`../app/api/music.php?action=increment_plays&id=${statId}`)
                        .then(res => res.json())
                        .then(json => {
                            if(json.success) {
                                // Update local database so UI shows new view count
                                const songInDB = musicDatabase.find(s => s.id === statId);
                                if(songInDB) {
                                    songInDB.plays = (parseInt(songInDB.plays) || 0) + 1;
                                    refreshAllGrids();
                                }
                            }
                        })
                        .catch(e => { console.error('Gagal update views:', e); });

                    showToast(`🎵 Memutar: ${song.title}`);
                } catch (err) {
                    console.error('Gagal load video:', err);
                    showToast('❌ Gagal memuat video');
                }
            } else {
                showToast('⏳ Player sedang dimuat, tunggu sebentar...');
            }
        }
        function togglePlayPause() { if (player && playerReady) { if (player.getPlayerState() === YT.PlayerState.PLAYING) player.pauseVideo(); else player.playVideo(); } }

        let isShuffle = false;
        let repeatMode = 0; // 0: off, 1: all, 2: one

        function toggleShuffle() {
            isShuffle = !isShuffle;
            document.getElementById('shuffleBtn').classList.toggle('active', isShuffle);
            showToast(isShuffle ? '🔀 Shuffle Aktif' : '🔀 Shuffle Nonaktif');
        }

        function toggleRepeat() {
            repeatMode = (repeatMode + 1) % 3;
            const btn = document.getElementById('repeatBtn');
            const icon = btn.querySelector('i');
            btn.classList.toggle('active', repeatMode > 0);
            if (repeatMode === 2) {
                icon.className = 'bi bi-repeat-1';
                showToast('🔂 Repeat Satu Lagu');
            } else {
                icon.className = 'bi bi-repeat';
                showToast(repeatMode === 1 ? '🔁 Repeat Semua' : '🔁 Repeat Nonaktif');
            }
        }

        function nextTrack() {
            if (!currentPlaylist.length) return;
            if (isShuffle) {
                currentIndex = Math.floor(Math.random() * currentPlaylist.length);
            } else {
                currentIndex = (currentIndex + 1) % currentPlaylist.length;
            }
            playVideo(currentPlaylist[currentIndex], currentPlaylist, currentIndex);
        }
        function previousTrack() { if (player && playerReady && player.getCurrentTime() > 3) { player.seekTo(0); return; } currentIndex = (currentIndex - 1 + currentPlaylist.length) % currentPlaylist.length; playVideo(currentPlaylist[currentIndex], currentPlaylist, currentIndex); }

        function startProgressTimer() { stopProgressTimer(); progressInterval = setInterval(() => { if (player && playerReady && player.getDuration()) { let cur = player.getCurrentTime(), dur = player.getDuration(); document.getElementById('progressFilled').style.width = (cur / dur * 100) + '%'; document.getElementById('currentTime').textContent = formatTime(cur); document.getElementById('totalTime').textContent = formatTime(dur); } }, 500); }
        function stopProgressTimer() { if (progressInterval) clearInterval(progressInterval); }
        function changeVolume(e) { let percent = (e.clientX - e.currentTarget.getBoundingClientRect().left) / e.currentTarget.clientWidth; currentVolume = Math.min(100, Math.max(0, percent * 100)); if (player) player.setVolume(currentVolume); isMuted = false; updateVolumeDisplay(); }
        function toggleMute() { isMuted = !isMuted; if (player) isMuted ? player.mute() : (player.unMute(), player.setVolume(currentVolume)); updateVolumeDisplay(); }
        function updateVolumeDisplay() { document.getElementById('volumeFilled').style.width = (isMuted ? 0 : currentVolume) + '%'; let icon = document.getElementById('volumeIcon'); if (isMuted || currentVolume === 0) icon.className = 'bi bi-volume-mute'; else if (currentVolume < 30) icon.className = 'bi bi-volume-down'; else icon.className = 'bi bi-volume-up'; }

        // UI HELPERS
        function truncate(str, len) { if (!str) return ''; return str.length > len ? str.substring(0, len) + '...' : str; }
        function formatTime(sec) { if (isNaN(sec) || sec < 0) return '0:00'; let m = Math.floor(sec / 60), s = Math.floor(sec % 60); return `${m}:${s.toString().padStart(2, '0')}`; }
        function showToast(msg) { let t = document.getElementById('toast'); t.textContent = msg; t.classList.add('show'); setTimeout(() => t.classList.remove('show'), 3000); }
        window.showToast = showToast;
        window.truncate = truncate;
        function escapeHtml(str) { if (!str) return ''; return str.replace(/[&<>]/g, function (m) { if (m === '&') return '&amp;'; if (m === '<') return '&lt;'; if (m === '>') return '&gt;'; return m; }); }

        function decodeHtmlEntities(text) {
            const textArea = document.createElement('textarea');
            textArea.innerHTML = text;
            return textArea.value;
        }

        // RENDER MUSIC CARD
        function createMusicCard(song, showAdd = true) {
            let isFav = favorites.some(f => f.id === song.id);
            const cleanTitle = decodeHtmlEntities(song.title);
            const cleanArtist = decodeHtmlEntities(song.artist || 'Unknown');

            return `<div class="music-card" onclick="playWithCurrentPlaylist('${song.id}')">
                <div class="card-image">
                    <img src="${song.thumbnail}" onerror="this.src='https://via.placeholder.com/300'">
                    <button class="play-button" onclick="event.stopPropagation(); playWithCurrentPlaylist('${song.id}')"><i class="bi bi-play-fill"></i></button>
                </div>
                <div class="card-title" title="${escapeHtml(cleanTitle)}">${truncate(cleanTitle, 25)}</div>
                <div class="card-subtitle">${escapeHtml(cleanArtist)}</div>
                <div class="card-stats" style="font-size: 0.75rem; color: #9d4edd; margin: 4px 0;">
                    <i class="bi bi-play-fill"></i> ${song.plays || 0} views
                </div>
                <div class="card-footer">
                    <button class="favorite-btn ${isFav ? 'active' : ''}" onclick="event.stopPropagation(); toggleFavorite('${song.id}','${escapeHtml(cleanTitle)}','${escapeHtml(cleanArtist)}','${song.thumbnail}')"><i class="bi ${isFav ? 'bi-heart-fill' : 'bi-heart'}"></i></button>
                    ${showAdd ? `<button class="favorite-btn" onclick="event.stopPropagation(); showAddToPlaylistForSong('${song.id}')" style="color:#1ed760;"><i class="bi bi-plus-circle"></i></button>` : ''}
                </div>
            </div>`;
        }

        function playWithCurrentPlaylist(id) {
            let song = currentSearchResults.find(s => s.id === id) ||
                trendingMusic.find(s => s.id === id) ||
                musicDatabase.find(s => s.id === id);
            if (!song) return;

            let playlist = musicDatabase;
            if (currentSearchResults.length && currentSearchResults.find(s => s.id === id)) {
                playlist = currentSearchResults;
            } else if (trendingMusic.length && trendingMusic.find(s => s.id === id)) {
                playlist = trendingMusic;
            }

            let idx = playlist.findIndex(s => s.id === id);
            if (idx !== -1) playVideo(song, playlist, idx);
            else playVideo(song, [song], 0);
        }

        // FAVORITES - User-Specific Storage
        function loadFavoritesFromStorage() { let stored = localStorage.getItem(USER_STORAGE_KEY + '_favorites'); if (stored) window.favorites = JSON.parse(stored); displayFavorites(); }
        function toggleFavorite(id, title, artist, thumbnail) {
            if (!IS_LOGGED_IN) { showGuestLoginModal('Simpan Favorit'); return; }
            let idx = window.favorites.findIndex(f => f.id === id); if (idx === -1) { window.favorites.push({ id, title, artist, thumbnail }); showToast('❤️ Ditambahkan ke favorit'); } else { window.favorites.splice(idx, 1); showToast('💔 Dihapus dari favorit'); } localStorage.setItem(USER_STORAGE_KEY + '_favorites', JSON.stringify(window.favorites)); displayFavorites(); refreshFavoriteButtons();
        }
        function displayFavorites() { let grid = document.getElementById('favoritesGrid'); if (grid) grid.innerHTML = window.favorites && window.favorites.length ? window.favorites.map(s => createMusicCard(s, false)).join('') : '<div class="empty-state">💖 Belum ada favorit</div>'; }
        function refreshFavoriteButtons() { document.querySelectorAll('.favorite-btn').forEach(btn => { let match = btn.getAttribute('onclick')?.match(/toggleFavorite\('([^']+)'/); if (match) { let id = match[1]; let isFav = window.favorites.some(f => f.id === id); btn.classList.toggle('active', isFav); btn.innerHTML = isFav ? '<i class="bi bi-heart-fill"></i>' : '<i class="bi bi-heart"></i>'; } }); }

        // HISTORY & STORAGE OPS - User-Specific Storage
        function loadHistoryFromStorage() {
            try {
                const stored = localStorage.getItem(USER_STORAGE_KEY + '_history');
                if (stored) window.playHistory = JSON.parse(stored);
            } catch (e) { window.playHistory = []; }
            window.displayHistory();
        }
        window.loadHistoryFromStorage = loadHistoryFromStorage;

        function addToHistory(song) {
            if (!song || !song.id) return;
            window.playHistory = window.playHistory.filter(s => s.id !== song.id);
            window.playHistory.unshift(song);
            if (window.playHistory.length > 50) window.playHistory.pop();
            localStorage.setItem(USER_STORAGE_KEY + '_history', JSON.stringify(window.playHistory));
            if (document.getElementById('history-section')?.classList.contains('active')) {
                window.displayHistory();
            }
        }
        window.addToHistory = addToHistory;

        // PLAYLIST STUBS
        // PLAYLISTS - User-Specific Storage
        function loadPlaylistsFromStorage() { let stored = localStorage.getItem(USER_STORAGE_KEY + '_playlists'); if (stored) window.playlists = JSON.parse(stored); displayPlaylists(); }
        function displayPlaylists() {
            let grid = document.getElementById('libraryPlaylistsGrid');
            let userDiv = document.getElementById('userPlaylists');

            if (grid) grid.innerHTML = window.playlists && window.playlists.length ? window.playlists.map(p => `
                <div class="music-card btn-view-playlist" data-id="${p.id}">
                    <div class="card-image"><img src="${p.cover || 'https://via.placeholder.com/300'}"></div>
                    <div class="card-title">${escapeHtml(p.name)}</div>
                    <div class="card-subtitle">${p.songs?.length || 0} lagu</div>
                    <div class="card-footer" style="display:flex; justify-content:flex-end; gap:6px;">
                        <button class="favorite-btn btn-edit-playlist" data-id="${p.id}" style="color:#c77dff; font-size:0.85rem;"><i class="bi bi-pencil-square"></i></button>
                        <button class="favorite-btn btn-delete-playlist" data-id="${p.id}" style="color:#ff6b6b; font-size:0.85rem;"><i class="bi bi-trash"></i></button>
                    </div>
                </div>`).join('') : '<div class="empty-state">📀 Belum ada playlist</div>';

            if (userDiv) userDiv.innerHTML = window.playlists.map(p => `
                <div class="playlist-item btn-view-playlist" data-id="${p.id}" style="display:flex; align-items:center; gap:8px; group">
                    <i class="bi bi-music-note"></i>
                    <span style="flex:1; overflow:hidden; text-overflow:ellipsis; white-space:nowrap;">${escapeHtml(p.name)}</span>
                    <div class="sidebar-playlist-actions" style="display:flex; gap:6px; align-items:center;">
                        <span class="playlist-count" style="font-size:0.7rem;">${p.songs?.length || 0}</span>
                        <i class="bi bi-pencil-square btn-edit-playlist" data-id="${p.id}" style="font-size:0.8rem; color:#c77dff; cursor:pointer; opacity:0.6;" title="Edit Name"></i>
                        <i class="bi bi-trash btn-delete-playlist" data-id="${p.id}" style="font-size:0.8rem; color:#ff6b6b; cursor:pointer; opacity:0.6;" title="Delete Playlist"></i>
                    </div>
                </div>`).join('');
        }

        function viewPlaylistDetail(id) {
            let playlist = window.playlists.find(p => p.id === id);
            if (!playlist) return;
            currentViewingPlaylist = playlist;
            const titleEl = document.getElementById('playlistDetailTitle');
            const listEl = document.getElementById('playlistSongsList');

            if (titleEl) titleEl.textContent = playlist.name;
            if (listEl) {
                if (!playlist.songs?.length) listEl.innerHTML = '<div class="empty-state">Belum ada lagu di playlist ini</div>';
                else listEl.innerHTML = playlist.songs.map(song => `
                    <div class="playlist-song-item" onclick="window.playSongFromPlaylist('${song.id}')">
                        <img src="${song.thumbnail}">
                        <div class="playlist-song-info">
                            <div class="playlist-song-title">${escapeHtml(song.title)}</div>
                            <div class="playlist-song-artist">${escapeHtml(song.artist)}</div>
                        </div>
                        <div class="btn-remove-song" onclick="event.stopPropagation(); window.removeSongFromPlaylist('${playlist.id}', '${song.id}')" style="color:#ff6b6b; padding:10px; cursor:pointer;">
                            <i class="bi bi-trash"></i>
                        </div>
                    </div>`).join('');
            }

            document.getElementById('playlistDetailModal').classList.add('active');
        }

        window.viewPlaylistDetail = viewPlaylistDetail;
        window.displayPlaylists = displayPlaylists;
        window.closePlaylistDetailModal = function () { document.getElementById('playlistDetailModal').classList.remove('active'); };
        window.playSongFromPlaylist = function (id) {
            let song = musicDatabase.find(s => s.id === id);
            if (song && currentViewingPlaylist) playVideo(song, currentViewingPlaylist.songs, currentViewingPlaylist.songs.findIndex(s => s.id === id));
            window.closePlaylistDetailModal();
        };
        window.removeSongFromPlaylist = function (playlistId, songId) {
            window.customConfirm('Hapus lagu dari playlist?', () => {
                let p = window.playlists.find(x => x.id === playlistId);
                if (p) {
                    p.songs = p.songs.filter(s => s.id !== songId);
                    localStorage.setItem(USER_STORAGE_KEY + '_playlists', JSON.stringify(window.playlists));
                    window.viewPlaylistDetail(playlistId);
                    window.displayPlaylists();
                    window.showToast('Lagu dihapus');
                }
            });
        };

        function showCreatePlaylistModal() {
            if (!IS_LOGGED_IN) { showGuestLoginModal('Buat Playlist'); return; }
            document.getElementById('createPlaylistModal').classList.add('active');
        }
        window.showCreatePlaylistModal = showCreatePlaylistModal;
        function closeCreatePlaylistModal() { document.getElementById('createPlaylistModal').classList.remove('active'); document.getElementById('newPlaylistName').value = ''; }
        window.closeCreatePlaylistModal = closeCreatePlaylistModal;

        window.showEditPlaylistModal = function(id) {
            const p = window.playlists.find(x => x.id === id);
            if (!p) return;
            document.getElementById('editPlaylistId').value = id;
            document.getElementById('editPlaylistName').value = p.name;
            document.getElementById('editPlaylistModal').classList.add('active');
        };
        window.closeEditPlaylistModal = function() {
            document.getElementById('editPlaylistModal').classList.remove('active');
        };
        window.updatePlaylist = function() {
            const id = document.getElementById('editPlaylistId').value;
            const newName = document.getElementById('editPlaylistName').value.trim();
            if (!newName) return showToast('⚠️ Nama tidak boleh kosong');
            
            const p = window.playlists.find(x => x.id === id);
            if (p) {
                p.name = newName;
                localStorage.setItem(USER_STORAGE_KEY + '_playlists', JSON.stringify(window.playlists));
                displayPlaylists();
                if(currentViewingPlaylist && currentViewingPlaylist.id === id) {
                    document.getElementById('playlistDetailTitle').textContent = newName;
                }
                showToast('✅ Playlist berhasil diperbarui');
                window.closeEditPlaylistModal();
            }
        };

        function showAddToPlaylistForSong(songId) {
            if (!IS_LOGGED_IN) { showGuestLoginModal('Tambah ke Playlist'); return; }
            currentSongToAdd = musicDatabase.find(s => s.id === songId); showAddToPlaylistModal();
        }
        function showAddToPlaylistModal() {
            let listDiv = document.getElementById('playlistSelectList');
            if (!window.playlists.length) {
                listDiv.innerHTML = '<div class="empty-state" style="padding: 20px 0;">📀 Belum ada playlist.<br><small style="color:#b3b3b3">Buat playlist di sidebar</small></div>';
            } else {
                listDiv.innerHTML = window.playlists.map(p => `
                    <div class="playlist-select-item" onclick="addSongToPlaylist('${p.id}')">
                        <div class="icon-box"><i class="bi bi-music-note-beamed"></i></div>
                        <div class="info">
                            <span class="name">${escapeHtml(p.name)}</span>
                            <span class="count">${p.songs?.length || 0} Lagu</span>
                        </div>
                        <i class="bi bi-chevron-right" style="color: #555"></i>
                    </div>
                `).join('');
            }
            document.getElementById('addToPlaylistModal').classList.add('active');
        }
        function closeAddToPlaylistModal() { document.getElementById('addToPlaylistModal').classList.remove('active'); currentSongToAdd = null; }
        function addSongToPlaylist(playlistId) { if (!currentSongToAdd) return; let p = window.playlists.find(p => p.id === playlistId); if (p && !p.songs.some(s => s.id === currentSongToAdd.id)) { p.songs.push(currentSongToAdd); localStorage.setItem(USER_STORAGE_KEY + '_playlists', JSON.stringify(window.playlists)); displayPlaylists(); showToast(`✅ Ditambahkan ke ${p.name}`); } else if (p) showToast('⚠️ Lagu sudah ada'); closeAddToPlaylistModal(); }

        let currentViewingPlaylist = null, currentSongToAdd = null;

        // SEARCH WITH RECOMMENDATIONS (Sorted by Plays)
        function loadTrendingRecommendations() {
            let container = document.getElementById('trendingRecommendationsGrid');
            if (!container) return;

            if (musicDatabase.length) {
                // Urutkan berdasarkan views paling banyak
                let topHits = [...musicDatabase].sort((a, b) => (b.plays || 0) - (a.plays || 0)).slice(0, 10);
                container.innerHTML = topHits.map(song => createMusicCard(song, true)).join('');
            } else {
                container.innerHTML = '<div class="empty-state">Belum ada lagu populer saat ini.</div>';
            }
        }

        async function performSearch() {
            let query = document.getElementById('searchInput').value.trim();
            let resultsGrid = document.getElementById('searchResultsGrid');
            let defaultContent = document.getElementById('searchDefaultContent');

            if (!query || query.length < 2) {
                resultsGrid.innerHTML = '';
                if (defaultContent) defaultContent.style.display = 'block';
                return;
            }

            if (defaultContent) defaultContent.style.display = 'none';
            resultsGrid.innerHTML = '<div class="loading-spinner" style="grid-column: 1/-1; padding: 100px 0;"><div class="spinner"></div><p>Mencari harmoni Anda...</p></div>';

            try {
                const response = await fetch(`../app/api/music-search.php?action=search&q=${encodeURIComponent(query)}`);
                const result = await response.json();

                if (result.success && result.data.length > 0) {
                    currentSearchResults = result.data;
                    resultsGrid.innerHTML = result.data.map(song => createMusicCard(song, true)).join('');
                    showToast(`✅ Berhasil menemukan ${result.data.length} lagu`);
                } else if (!result.success && result.error) {
                    resultsGrid.innerHTML = `<div class="empty-state" style="grid-column:1/-1;">⚠️ ${result.error}</div>`;
                    showToast('❌ ' + result.error);
                } else {
                    resultsGrid.innerHTML = `<div class="empty-state" style="grid-column:1/-1;">🔍 Tidak ada hasil untuk "${escapeHtml(query)}"</div>`;
                    showToast('❌ Tidak ada lagu ditemukan');
                }
            } catch (error) {
                console.error('Search error:', error);
                resultsGrid.innerHTML = `<div class="empty-state" style="grid-column:1/-1;">⚠️ Terjadi kesalahan: Periksa koneksi internet Anda</div>`;
                showToast('❌ Gagal terhubung ke API');
            }
        }

        // Listener untuk reset pencarian
        document.getElementById('searchInput')?.addEventListener('input', function (e) {
            if (!this.value.trim()) {
                document.getElementById('searchResultsGrid').innerHTML = '';
                const def = document.getElementById('searchDefaultContent');
                if (def) def.style.display = 'block';
            }
        });

        function toggleSidebar() {
            const container = document.getElementById('appContainer');
            if (container) container.classList.toggle('sidebar-active');
        }
        window.toggleSidebar = toggleSidebar;

        function showSection(section) {
            // Tutup sidebar otomatis di mobile jika terbuka
            const container = document.getElementById('appContainer');
            if (container && container.classList.contains('sidebar-active')) {
                toggleSidebar();
            }

            document.querySelectorAll('.content-section').forEach(s => s.classList.remove('active'));
            const target = document.getElementById(`${section}-section`);
            if (target) target.classList.add('active');

            document.querySelectorAll('.nav-link').forEach(l => l.classList.remove('active'));
            document.querySelector(`.nav-link[data-section="${section}"]`)?.classList.add('active');

        if (section === 'favorites') displayFavorites();
            if (section === 'history') displayHistory();
            if (section === 'profile') displayFollowedArtists();
            if (section === 'search') { loadTrendingRecommendations(); loadGenrePills(); }
        }
        window.showSection = showSection;

        let cachedArtists = [];

        async function displayFollowedArtists() {
            const grid = document.getElementById('followedArtistsGrid');
            if (!grid) return;

            const followed = JSON.parse(localStorage.getItem(USER_STORAGE_KEY + '_followed_channels') || '[]');
            if (followed.length === 0) {
                grid.innerHTML = '<div class="empty-state" style="grid-column: 1/-1;">Anda belum mengikuti channel manapun.</div>';
                return;
            }

            if (cachedArtists.length === 0) {
                try {
                    const res = await fetch('../app/api/admin/api.php?action=list_artists');
                    const json = await res.json();
                    if (json.success) cachedArtists = json.data;
                } catch (err) { console.error(err); }
            }

            const artists = cachedArtists.filter(a => followed.includes(String(a.id)));
            if (artists.length === 0 && followed.length > 0) {
                grid.innerHTML = '<div class="empty-state" style="grid-column: 1/-1;">Memuat data artis...</div>';
                // Jika cache kosong atau belum sinkron, coba refresh cache
                const res = await fetch('../app/api/admin/api.php?action=list_artists');
                const json = await res.json();
                if (json.success) {
                    cachedArtists = json.data;
                    displayFollowedArtists(); // rekursif sekali untuk refresh
                }
                return;
            }

            grid.innerHTML = artists.map(a => {
                const hasPhoto = a.photo && a.photo.trim() !== '';
                const initial = a.name.charAt(0).toUpperCase();
                const avatarContent = hasPhoto 
                    ? `<img src="${escapeHtml(a.photo)}" style="width: 100%; height: 100%; object-fit: cover; border-radius: 50%;" onerror="this.style.display='none'; this.nextElementSibling.style.display='flex'; this.parentElement.style.background='linear-gradient(135deg, #9d4edd, #c77dff)';">
                       <div style="display:none; width:100%; height:100%; align-items:center; justify-content:center;" class="avatar-fallback">${initial}</div>`
                    : initial;

                return `
                <div class="music-card" onclick="viewArtistDetail(${a.id}, '${escapeHtml(a.name).replace(/'/g, "\\'")}', '${escapeHtml(a.bio || '').replace(/'/g, "\\'").replace(/\n/g, "\\n")}', '${(a.photo || '').replace(/'/g, "\\'")}')" style="text-align: center; padding: 20px; background: rgba(255,255,255,0.03); border-radius: 16px; transition: 0.3s; border: 1px solid rgba(255,255,255,0.05); overflow:hidden; min-height: 250px; display:flex; flex-direction:column; cursor:pointer;">
                    <div class="artist-avatar" style="border-radius: 50%; width: 90px; height: 90px; margin: 0 auto 15px; background: ${hasPhoto ? 'transparent' : 'linear-gradient(135deg, #9d4edd, #c77dff)'}; display:flex; align-items:center; justify-content:center; font-size:2.5rem; font-weight:bold; box-shadow: 0 10px 20px rgba(157, 78, 221, 0.3); color:white; flex-shrink:0; overflow: hidden; border: 2px solid var(--primary);">
                        ${avatarContent}
                    </div>
                    <div class="card-title" style="font-size: 1.1rem; margin-bottom: 5px; flex-shrink:0;">${escapeHtml(a.name)}</div>
                    <div class="card-subtitle" style="margin-bottom: 15px; font-size:0.8rem; flex-grow:1; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;">${escapeHtml(a.bio || 'Channel Resmi Artis')}</div>
                    <button onclick="toggleFollow(event, ${a.id}, this)" class="btn-premium btn-secondary" style="width: 100%; padding: 10px; font-size: 0.85rem;">
                        <i class="bi bi-check-lg"></i> Mengikuti
                    </button>
                </div>
                `;
            }).join('');
        }

        window.toggleUserMenu = function() { document.getElementById('userMenu').classList.toggle('show'); };
        function scrollLeft(id) { let el = document.getElementById(id); if (el) el.scrollBy({ left: -300, behavior: 'smooth' }); }
        function scrollRight(id) { let el = document.getElementById(id); if (el) el.scrollBy({ left: 300, behavior: 'smooth' }); }
        function openPlayerDetail() { document.getElementById('playerModal').classList.add('active'); }
        function closePlayerDetail() { document.getElementById('playerModal').classList.remove('active'); }

        // --- PROFILE MANAGEMENT ---
        async function showProfileEditModal() {
            const menu = document.getElementById('userMenu');
            if (menu) menu.classList.remove('show');

            try {
                const res = await fetch('../app/api/auth_profile.php');
                const json = await res.json();
                if (json.success) {
                    document.getElementById('prof_username').value = json.data.username;
                    document.getElementById('prof_nama').value = json.data.nama || '';
                    document.getElementById('prof_email').value = json.data.email || '';
                    document.getElementById('prof_photo').value = json.data.photo || '';
                    document.getElementById('prof_photo_file').value = '';
                    document.getElementById('prof_password').value = '';
                    document.getElementById('profileModal').classList.add('active');
                } else {
                    showToast('❌ Gagal mengambil data profil');
                }
            } catch (err) {
                console.error(err);
                showToast('❌ Gangguan koneksi API');
            }
        }
        window.showProfileEditModal = showProfileEditModal;

        function closeProfileModal() {
            document.getElementById('profileModal').classList.remove('active');
        }
        window.closeProfileModal = closeProfileModal;

        async function handleProfileUpdate(e) {
            e.preventDefault();
            const form = e.target;
            const formData = new FormData(form);

            try {
                const res = await fetch('../app/api/auth_profile.php', {
                    method: 'POST',
                    body: formData
                });
                const json = await res.json();
                if (json.success) {
                    showToast('✅ Profil Berhasil Diperbarui!');
                    const newUsername = formData.get('username');
                    
                    // Kita ambil path foto dari response server agar akurat (karena bisa jadi path baru setelah upload)
                    const newPhoto = json.new_photo_path || formData.get('photo');
                    
                    const userNameEl = document.querySelector('.user-name');
                    if (userNameEl) userNameEl.textContent = newUsername;

                    // Update Hero Profile
                    const heroName = document.getElementById('profileDisplayName');
                    if(heroName) heroName.textContent = newUsername;

                    const heroAvatar = document.getElementById('profileDisplayAvatar');
                    if(heroAvatar) {
                        if(newPhoto) {
                            // Cek apakah ini path internal atau URL luar
                            const src = newPhoto.startsWith('http') ? newPhoto : (newPhoto.startsWith('uploads/') ? '../' + newPhoto : newPhoto);
                            heroAvatar.innerHTML = `
                                <img src="${escapeHtml(src)}" style="width:100%; height:100%; object-fit:cover;" onerror="this.style.display='none'; this.nextElementSibling.style.display='block';">
                                <i class="bi bi-person" style="display:none;"></i>
                            `;
                        } else {
                            heroAvatar.innerHTML = `<i class="bi bi-person"></i>`;
                        }
                    }

                    const headerAvatar = document.getElementById('headerUserAvatar');
                    if(headerAvatar) {
                        if(newPhoto) {
                            const src = newPhoto.startsWith('http') ? newPhoto : (newPhoto.startsWith('uploads/') ? '../' + newPhoto : newPhoto);
                            headerAvatar.innerHTML = `
                                <img src="${escapeHtml(src)}" style="width:100%; height:100%; object-fit:cover;" onerror="this.style.display='none'; this.nextElementSibling.style.display='block';">
                                <i class="bi bi-person" style="display:none;"></i>
                            `;
                        } else {
                            headerAvatar.innerHTML = `<i class="bi bi-person"></i>`;
                        }
                    }

                    closeProfileModal();
                } else {
                    showToast('❌ Update Gagal: ' + json.message);
                }
            } catch (err) {
                console.error(err);
                showToast('❌ Kesalahan Server');
            }
        }
        window.handleProfileUpdate = handleProfileUpdate;

        let trendingMusic = [];
        let activeGenreFilter = 'all';

        // 1. Fungsi penarik data dari DB
        async function fetchLibraryFromDB() {
            try {
                const response = await fetch('../app/api/music.php?action=all');
                const result = await response.json();
                if (result.success) {
                    musicDatabase = result.data;
                    refreshAllGrids();
                    loadGenrePills(); // Muat genre pills setelah data siap
                }
            } catch (error) { console.error('Fetch Error:', error); }
        }

        function refreshAllGrids() {
            // Update Trending Grid from local database (sorted by most played)
            const trendingGrid = document.getElementById('trendingGrid');
            if (trendingGrid && musicDatabase.length > 0) {
                const sortedMusic = [...musicDatabase].sort((a, b) => (b.plays || 0) - (a.plays || 0));
                trendingGrid.innerHTML = sortedMusic.map(s => createMusicCard(s, true)).join('');

                // --- Group by Artist Section ---
                renderArtistSections(musicDatabase);
            }

            // Update Search Recommendations
            loadTrendingRecommendations();
        }

        function renderArtistSections(songs) {
            const homeSec = document.getElementById('home-section');
            if (!homeSec) return;

            // Hapus section artis lama jika ada agar tidak duplikat
            homeSec.querySelectorAll('.artist-group-section').forEach(s => s.remove());

            const artistGroups = {};
            songs.forEach(s => {
                const artistName = s.artist || 'YouTube Artist';
                if (!artistGroups[artistName]) artistGroups[artistName] = [];
                artistGroups[artistName].push(s);
            });

            const artistNames = Object.keys(artistGroups).slice(0, 10);

            artistNames.forEach((name, idx) => {
                const artistSongs = artistGroups[name];
                const sectionId = `artistScroll_${idx}`;
                
                const section = document.createElement('div');
                section.className = 'scroll-section artist-group-section';
                section.style.marginTop = '40px';

                section.innerHTML = `
                    <div style="display:flex; justify-content:space-between; align-items:flex-end; margin-bottom:20px;">
                        <div class="scroll-header" style="margin-bottom:0;">
                            <h2 style="margin:0;"><i class="bi bi-person-circle" style="color:#c77dff; font-size:1.4rem;"></i> Lagu dari ${name}</h2>
                        </div>
                        <div class="scroll-controls">
                            <button class="scroll-btn" onclick="scrollLeft('${sectionId}')"><i class="bi bi-chevron-left"></i></button>
                            <button class="scroll-btn" onclick="scrollRight('${sectionId}')"><i class="bi bi-chevron-right"></i></button>
                        </div>
                    </div>
                    <div class="scroll-container" id="${sectionId}">
                        <div class="scroll-grid">
                            ${artistSongs.map(s => createMusicCard(s, true)).join('')}
                        </div>
                    </div>
                `;
                homeSec.appendChild(section);
            });
        }

        window.addEventListener('DOMContentLoaded', () => {
            setupNavigation();

            // 🏠 HOME SHELL
            const homeSec = document.getElementById('home-section');
            if (homeSec) { homeSec.innerHTML = `<div class="hero-section"><h1>Dengarkan Musik Favoritmu</h1><p style="color:#b3b3b3; margin-top:-15px; margin-bottom:25px;">Temukan koleksi musik terbaik dan putar kapan saja secara gratis.</p><div class="search-container"><input type="text" id="homeSearchInput" class="search-input" placeholder="Cari lagu..."><button class="search-btn" onclick="searchFromHome()"><i class="bi bi-search"></i> Cari</button></div></div><div class="scroll-section"><div class="scroll-header"><h2><i class="bi bi-fire"></i> Lagu Sedang Hits</h2></div><div class="scroll-container" id="trendingScroll"><div class="scroll-grid" id="trendingGrid"><div class="loading-spinner" style="margin: 0 auto;"><div class="spinner"></div></div></div></div></div>`; }

            // 📀 HISTORY SHELL
            const historySec = document.getElementById('history-section');
            if (historySec) {
                historySec.innerHTML = `
                    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:8px;">
                        <div>
                            <h1 style="margin:0; font-size:1.8rem;">Recently Played</h1>
                            <p style="color:#b3b3b3; font-size:0.88rem; margin:6px 0 0 0;">Lagu-lagu yang baru saja Anda dengarkan</p>
                        </div>
                        <button id="btnClearHistory" onclick="window.clearHistory()"
                            style="display:inline-flex; align-items:center; gap:7px; padding:8px 16px; font-size:0.82rem; font-weight:600; white-space:nowrap; border:1px solid rgba(255,107,107,0.35); color:#ff6b6b; background:rgba(255,107,107,0.07); border-radius:10px; cursor:pointer; transition:all 0.3s ease; font-family:inherit;">
                            <i class="bi bi-trash3"></i> Bersihkan
                        </button>
                    </div>
                    <div style="height:1px; background:linear-gradient(90deg, rgba(157,78,221,0.5), rgba(199,125,255,0.15), transparent); margin:20px 0 28px;"></div>
                    <div id="historyGrid" style="display:grid; grid-template-columns:repeat(auto-fill, minmax(170px, 1fr)); gap:20px;">
                        <!-- Riwayat akan muncul di sini -->
                    </div>
                `;
            }

            // ❤️ FAVORITES SHELL
            const favSec = document.getElementById('favorites-section');
            if (favSec) {
                favSec.innerHTML = `
                    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:8px;">
                        <div>
                            <h1 style="margin:0; font-size:1.8rem;">Favorite Songs</h1>
                            <p style="color:#b3b3b3; font-size:0.88rem; margin:6px 0 0 0;">Lagu-lagu yang Anda simpan ke koleksi pribadi.</p>
                        </div>
                    </div>
                    <div style="height:1px; background:linear-gradient(90deg, rgba(157,78,221,0.5), rgba(199,125,255,0.15), transparent); margin:20px 0 28px;"></div>
                    <div id="favoritesGrid" style="display:grid; grid-template-columns:repeat(auto-fill, minmax(180px, 1fr)); gap:24px;"></div>
                `;
            }

            // 🖱️ GLOBAL CLICK LISTENER (Untuk tombol dinamis)
            document.addEventListener('click', (e) => {
                // 1. Radar Bersihkan Riwayat
                const btnClear = e.target.closest('#btnClearHistory');
                if (btnClear) window.clearHistory();

                // 2. Radar Hapus Playlist
                const btnDelPl = e.target.closest('.btn-delete-playlist');
                if (btnDelPl) {
                    e.stopImmediatePropagation(); e.stopPropagation();
                    window.deletePlaylist(btnDelPl.getAttribute('data-id')); return;
                }

                // 2.1 Radar Edit Playlist (Nama)
                const btnEditPl = e.target.closest('.btn-edit-playlist');
                if (btnEditPl) {
                    e.stopImmediatePropagation(); e.stopPropagation();
                    window.showEditPlaylistModal(btnEditPl.getAttribute('data-id')); return;
                }


                // 3. Radar Buka Detail Playlist
                const btnViewPl = e.target.closest('.btn-view-playlist');
                if (btnViewPl) {
                    window.viewPlaylistDetail(btnViewPl.getAttribute('data-id'));
                    return;
                }

                // 4. Radar Hapus Lagu dari Playlist
                const btnRemSong = e.target.closest('.btn-remove-song');
                if (btnRemSong) {
                    e.stopImmediatePropagation();
                    e.stopPropagation();
                    window.removeSongFromPlaylist(
                        btnRemSong.getAttribute('data-plid'),
                        btnRemSong.getAttribute('data-sid')
                    );
                }
            });

            // --- SYNC DATA ---
            fetchLibraryFromDB();
            loadYouTubeAPI();
            loadFavoritesFromStorage();
            loadHistoryFromStorage();
            loadPlaylistsFromStorage();
            loadChannels();

            // Render Initial UI
            setTimeout(() => {
                displayFavorites();
                displayHistory();
            }, 150);
        });

        async function loadChannels() {
            const grid = document.getElementById('channelsGrid');
            if (!grid) return;
            try {
                const res = await fetch('../app/api/admin/api.php?action=list_artists');
                const json = await res.json();
                if (json.success) {
                    const artists = json.data;
                    cachedArtists = artists; // Update cache
                    const followed = JSON.parse(localStorage.getItem(USER_STORAGE_KEY + '_followed_channels') || '[]');
                    grid.innerHTML = artists.map(a => {
                        const isFollowed = followed.includes(String(a.id));
                        const hasPhoto = a.photo && a.photo.trim() !== '';
                        const initial = a.name.charAt(0).toUpperCase();
                        const avatarContent = hasPhoto 
                            ? `<img src="${escapeHtml(a.photo)}" style="width: 100%; height: 100%; object-fit: cover; border-radius: 50%;" onerror="this.style.display='none'; this.nextElementSibling.style.display='flex'; this.parentElement.style.background='linear-gradient(135deg, #9d4edd, #c77dff)';">
                               <div style="display:none; width:100%; height:100%; align-items:center; justify-content:center;" class="avatar-fallback">${initial}</div>`
                            : initial;

                        return `
                        <div class="music-card" onclick="viewArtistDetail(${a.id}, '${escapeHtml(a.name).replace(/'/g, "\\'")}', '${escapeHtml(a.bio || '').replace(/'/g, "\\'").replace(/\n/g, "\\n")}', '${(a.photo || '').replace(/'/g, "\\'")}')" style="text-align: center; padding: 20px; background: rgba(255,255,255,0.03); border-radius: 16px; transition: 0.3s; border: 1px solid rgba(255,255,255,0.05); overflow:hidden; min-height: 250px; display:flex; flex-direction:column; cursor:pointer;">
                            <div class="artist-avatar" style="border-radius: 50%; width: 90px; height: 90px; margin: 0 auto 15px; background: ${hasPhoto ? 'transparent' : 'linear-gradient(135deg, #9d4edd, #c77dff)'}; display:flex; align-items:center; justify-content:center; font-size:2.5rem; font-weight:bold; box-shadow: 0 10px 20px rgba(157, 78, 221, 0.3); color:white; flex-shrink:0; overflow: hidden; border: 2px solid var(--primary);">
                                ${avatarContent}
                            </div>
                            <div class="card-title" style="font-size: 1.1rem; margin-bottom: 5px; flex-shrink:0;">${escapeHtml(a.name)}</div>
                            <div class="card-subtitle" style="margin-bottom: 15px; font-size:0.8rem; flex-grow:1; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;">${escapeHtml(a.bio || 'Channel Resmi Artis')}</div>
                            <button onclick="toggleFollow(event, ${a.id}, this)" class="btn-premium ${isFollowed ? 'btn-secondary' : 'btn-primary'}" style="width: 100%; padding: 10px; font-size: 0.85rem;">
                                ${isFollowed ? '<i class="bi bi-check-lg"></i> Mengikuti' : 'Ikuti'}
                            </button>
                        </div>
                        `;
                    }).join('');
                }
            } catch (err) { console.error(err); }
        }

        window.toggleFollow = function(e, artistId, btn) {
            e.stopPropagation();
            if (!IS_LOGGED_IN) { showGuestLoginModal('Ikuti Channel'); return; }
            let followed = JSON.parse(localStorage.getItem(USER_STORAGE_KEY + '_followed_channels') || '[]');
            artistId = String(artistId);
            if (followed.includes(artistId)) {
                followed = followed.filter(id => id !== artistId);
                btn.className = 'btn-premium btn-primary';
                btn.innerHTML = 'Ikuti';
                showToast('Batal mengikuti');
            } else {
                followed.push(artistId);
                btn.className = 'btn-premium btn-secondary';
                btn.innerHTML = '<i class="bi bi-check-lg"></i> Mengikuti';
                showToast('Mengikuti channel!');
            }
            localStorage.setItem(USER_STORAGE_KEY + '_followed_channels', JSON.stringify(followed));
            
            // Refresh grid profil jika sedang di profil
            const profileSection = document.getElementById('profile-section');
            if (profileSection && profileSection.classList.contains('active')) {
                displayFollowedArtists();
            }
        };

        let currentArtistSongs = [];
        function playArtistSongs() {
            if (currentArtistSongs.length > 0) {
                playVideo(currentArtistSongs[0], currentArtistSongs, 0);
            } else {
                showToast('❌ Tidak ada lagu untuk diputar');
            }
        }
        window.playArtistSongs = playArtistSongs;

        async function viewArtistDetail(id, name, bio, photo) {
            const grid = document.getElementById('artistSongsGrid');
            const nameEl = document.getElementById('artistDetailName');
            const bioEl = document.getElementById('artistDetailBio');
            const avatarEl = document.getElementById('artistDetailAvatar');
            
            if(!grid || !nameEl) return;
            
            nameEl.textContent = name;
            bioEl.textContent = bio || 'Channel Resmi Artis';
            
            const hasPhoto = photo && photo.trim() !== '';
            const initial = name.charAt(0).toUpperCase();
            
            avatarEl.style.background = hasPhoto ? 'transparent' : 'linear-gradient(135deg, #9d4edd, #c77dff)';
            avatarEl.style.display = 'flex';
            avatarEl.style.alignItems = 'center';
            avatarEl.style.justifyContent = 'center';
            avatarEl.style.fontSize = '4rem';
            avatarEl.style.fontWeight = 'bold';
            avatarEl.style.color = 'white';
            
            avatarEl.innerHTML = hasPhoto 
                ? `<img src="${photo}" style="width:100%; height:100%; object-fit:cover;" onerror="this.style.display='none'; this.parentElement.style.background='linear-gradient(135deg, #9d4edd, #c77dff)'; this.parentElement.innerHTML='${initial}'">`
                : initial;
            
            grid.innerHTML = '<div class="loading-spinner" style="grid-column: 1/-1; padding: 50px 0;"><div class="spinner"></div></div>';
            
            showSection('artist-detail');
            
            // Filter songs from musicDatabase
            // artist_id might be a string or number, so use ==
            currentArtistSongs = musicDatabase.filter(s => 
                (s.artist && s.artist.toLowerCase() === name.toLowerCase()) || 
                (s.artist_id == id)
            );
            
            if (currentArtistSongs.length > 0) {
                grid.innerHTML = currentArtistSongs.map(s => createMusicCard(s, true)).join('');
            } else {
                grid.innerHTML = '<div class="empty-state" style="grid-column: 1/-1; padding: 40px 0;">🎵 Belum ada lagu dari artis ini di database.</div>';
            }
        }
        window.viewArtistDetail = viewArtistDetail;

        function setupNavigation() {
            document.querySelectorAll('.nav-link').forEach(link => {
                link.addEventListener('click', () => {
                    const section = link.getAttribute('data-section');
                    if (section) showSection(section);
                });
            });
        }

        function loadYouTubeAPI() { let tag = document.createElement('script'); tag.src = 'https://www.youtube.com/iframe_api'; document.getElementsByTagName('script')[0].parentNode.insertBefore(tag, document.getElementsByTagName('script')[0]); }

        function searchFromHome() {
            let q = document.getElementById('homeSearchInput')?.value.trim();
            if (q) {
                showSection('search');
                const searchInput = document.getElementById('searchInput');
                if (searchInput) { searchInput.value = q; performSearch(); }
            } else showToast('🔍 Masukkan kata kunci');
        }

        // ========== GENRE FILTER ==========
        async function loadGenrePills() {
            const bar = document.getElementById('genreFilterBar');
            if (!bar) return;
            try {
                const res = await fetch('../app/api/admin/api.php?action=list_genres');
                const json = await res.json();
                if (json.success && json.data.length > 0) {
                    const pills = json.data.map(g =>
                        `<button class="genre-pill" data-genre="${escapeHtml(g.name)}" onclick="filterByGenre('${escapeHtml(g.name)}', this)">
                            <i class="bi bi-tag"></i> ${escapeHtml(g.name)}
                        </button>`
                    ).join('');
                    // Sisipkan setelah pill "Semua"
                    bar.innerHTML = `<button class="genre-pill active" data-genre="all" onclick="filterByGenre('all', this)"><i class="bi bi-music-note-list"></i> Semua</button>` + pills;
                }
            } catch(e) { console.error('Genre load error:', e); }
        }

        function filterByGenre(genre, btnEl) {
            activeGenreFilter = genre;
            // Update pill aktif
            document.querySelectorAll('.genre-pill').forEach(p => p.classList.remove('active'));
            if (btnEl) btnEl.classList.add('active');

            const gridEl = document.getElementById('trendingRecommendationsGrid');
            if (!gridEl) return;

            const filtered = genre === 'all'
                ? musicDatabase
                : musicDatabase.filter(s => (s.category || '').toLowerCase() === genre.toLowerCase());

            if (filtered.length === 0) {
                gridEl.innerHTML = `<div class="empty-state" style="grid-column:1/-1;">🎵 Tidak ada lagu dengan genre "${genre}"</div>`;
            } else {
                gridEl.innerHTML = filtered.map(s => createMusicCard(s, true)).join('');
            }

            // Sembunyikan search results, tampilkan recommendation grid
            const searchResults = document.getElementById('searchResultsGrid');
            if (searchResults) searchResults.innerHTML = '';
            const defContent = document.getElementById('searchDefaultContent');
            if (defContent) defContent.style.display = 'block';
        }
        window.filterByGenre = filterByGenre;

        document.addEventListener('click', function (e) {
            if (e.target.classList?.contains('modal')) e.target.classList.remove('active');
            let menu = document.getElementById('userMenu'), drop = document.querySelector('.user-dropdown');
            if (menu && drop && !drop.contains(e.target) && !menu.contains(e.target)) menu.classList.remove('show');
        });
    </script>
</body>

</html>