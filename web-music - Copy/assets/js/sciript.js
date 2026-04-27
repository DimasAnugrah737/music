// ========== SPOTIFY CLONE 2026 JAVASCRIPT ==========

// ========== GLOBAL VARIABLES ==========
let currentVideoId = '';
let currentVideoData = null;
let isPlaying = false;
let ytPlayer = null;
let progressInterval = null;
let isMuted = false;
let currentVolume = 70;
let playerReady = false;
let currentPlaylist = null;
let currentTrackIndex = -1;

// Data dari localStorage
let favorites = JSON.parse(localStorage.getItem('favorites')) || [];
let playlists = JSON.parse(localStorage.getItem('playlists')) || [];
let collabPlaylists = JSON.parse(localStorage.getItem('collabPlaylists')) || [];
let recentlyViewed = JSON.parse(localStorage.getItem('recentlyViewed')) || [];
let musicVideos = JSON.parse(localStorage.getItem('musicVideos')) || [];
let downloadedSongs = JSON.parse(localStorage.getItem('downloadedSongs')) || [];
let lyricsCache = JSON.parse(localStorage.getItem('lyricsCache')) || {};

// ========== DATABASE LAGU ==========
const songGenres = {
    'LqbRYv7l9Q4': { title: 'Tak Segampang Itu', artist: 'Anggi Marito', genre: 'Pop' },
    'kzJBRl_lJqQ': { title: 'Komang', artist: 'Raim Laode', genre: 'Pop' },
    '7Uz6LfRhyKc': { title: 'Sial', artist: 'Mahalini', genre: 'Pop' },
    'O4_0K8fl-KE': { title: 'Jiwa Yang Bersedih', artist: 'Ghea Indrawari', genre: 'Pop' },
    'e_rC9g1B8fE': { title: 'Rumah Singgah', artist: 'Fabio Asher', genre: 'Pop' },
    'i8ZfF1Wk2Qo': { title: 'Pilihan Yang Terbaik', artist: 'Ziva Magnolya', genre: 'Pop' },
    'h3P3Z_g5WrY': { title: 'Bercinta Lewat Kata', artist: 'Donne Maula', genre: 'Pop' },
    'm7XZ0qQ5xAk': { title: 'Kembali Pulang', artist: 'Feby Putri', genre: 'Pop' },
    'zJZQz9Q4pGw': { title: 'Trapsin', artist: 'Juicy Luicy', genre: 'Pop Rock' },
    'x8nC9Q3mRkV': { title: 'Hati-Hati di Jalan', artist: 'Tulus', genre: 'Jazz Pop' },
    'pLgL5Q4wN6s': { title: 'Interaksi', artist: 'Tulus', genre: 'Jazz Pop' },
    'wQ5tY7uR2aS': { title: 'Secukupnya', artist: 'Hindia', genre: 'Indie Pop' }
};

// ========== MAPPING VIDEO ID ==========
const songVideoIds = {
    'Tak Segampang Itu': 'LqbRYv7l9Q4',
    'Komang': 'kzJBRl_lJqQ',
    'Sial': '7Uz6LfRhyKc',
    'Jiwa Yang Bersedih': 'O4_0K8fl-KE',
    'Rumah Singgah': 'e_rC9g1B8fE',
    'Pilihan Yang Terbaik': 'i8ZfF1Wk2Qo',
    'Bercinta Lewat Kata': 'h3P3Z_g5WrY',
    'Kembali Pulang': 'm7XZ0qQ5xAk',
    'Trapsin': 'zJZQz9Q4pGw',
    'Hati-Hati di Jalan': 'x8nC9Q3mRkV',
    'Interaksi': 'pLgL5Q4wN6s',
    'Secukupnya': 'wQ5tY7uR2aS'
};

// ========== INITIALIZE ==========
document.addEventListener('DOMContentLoaded', function() {
    console.log('Spotify Clone 2026 ready!');
    loadYouTubeAPI();
    updatePlaylistsSidebar();
    addGenreToCards();
    
    // Auto refresh setiap 30 menit
    setInterval(() => {
        if (document.getElementById('homeSection').style.display !== 'none') {
            refreshTrending();
        }
    }, 30 * 60 * 1000);
});

// ========== LOAD YOUTUBE API ==========
function loadYouTubeAPI() {
    if (window.YT && window.YT.Player) {
        console.log('YouTube API already loaded');
        playerReady = true;
        return;
    }
    
    const tag = document.createElement('script');
    tag.src = 'https://www.youtube.com/iframe_api';
    const firstScriptTag = document.getElementsByTagName('script')[0];
    firstScriptTag.parentNode.insertBefore(tag, firstScriptTag);
    
    window.onYouTubeIframeAPIReady = function() {
        console.log('YouTube API ready');
        playerReady = true;
    };
}

// ========== GET SONG GENRE ==========
function getSongGenre(videoId, title, artist) {
    if (songGenres[videoId]) {
        return songGenres[videoId].genre;
    }
    
    const titleLower = (title || '').toLowerCase();
    const artistLower = (artist || '').toLowerCase();
    
    if (titleLower.includes('rock') || artistLower.includes('band') || 
        artistLower.includes('noah') || artistLower.includes('dewa')) {
        return 'Rock';
    }
    
    if (titleLower.includes('jazz') || artistLower.includes('tulus')) {
        return 'Jazz';
    }
    
    if (titleLower.includes('r&b') || titleLower.includes('rnb') || 
        artistLower.includes('afgan')) {
        return 'R&B';
    }
    
    if (titleLower.includes('dangdut') || artistLower.includes('via vallen')) {
        return 'Dangdut';
    }
    
    if (titleLower.includes('indie') || artistLower.includes('hindia')) {
        return 'Indie';
    }
    
    return 'Pop';
}

// ========== PLAY VIDEO ==========
function playVideo(id, title, channel, thumbnail, views) {
    const actualId = songVideoIds[title] || id;
    
    currentVideoId = actualId;
    currentVideoData = { id: actualId, title, channel, thumbnail, views };
    
    // Add to history
    recentlyViewed.unshift({ id: actualId, title, channel, thumbnail, views });
    if (recentlyViewed.length > 20) recentlyViewed.pop();
    localStorage.setItem('recentlyViewed', JSON.stringify(recentlyViewed));
    
    // Show player bar
    document.getElementById('nowPlayingBar').style.display = 'flex';
    document.getElementById('nowPlayingImg').src = thumbnail;
    document.getElementById('nowPlayingTitle').textContent = truncate(title, 30);
    document.getElementById('nowPlayingArtist').textContent = channel;
    
    // Reset progress
    document.getElementById('progressBar').style.width = '0%';
    document.getElementById('currentTime').textContent = '0:00';
    document.getElementById('totalTime').textContent = '0:00';
    
    // Update favorite button
    if (isLoggedIn) {
        const isFav = favorites.some(f => f.id === actualId);
        const favBtn = document.getElementById('nowPlayingFavorite');
        if (favBtn) {
            favBtn.innerHTML = isFav ? '<i class="bi bi-heart-fill"></i>' : '<i class="bi bi-heart"></i>';
            favBtn.style.display = 'flex';
        }
    }
    
    // Create YouTube player
    createYouTubePlayer(actualId);
    
    showToast(`Playing: ${title}`);
}

// ========== CREATE YOUTUBE PLAYER ==========
function createYouTubePlayer(videoId) {
    // Hapus player lama
    const playerDiv = document.getElementById('youtubePlayer');
    while (playerDiv.firstChild) {
        playerDiv.removeChild(playerDiv.firstChild);
    }
    
    const ytPlayerDiv = document.createElement('div');
    ytPlayerDiv.id = 'yt-player';
    ytPlayerDiv.style.width = '0';
    ytPlayerDiv.style.height = '0';
    ytPlayerDiv.style.opacity = '0';
    ytPlayerDiv.style.position = 'absolute';
    ytPlayerDiv.style.pointerEvents = 'none';
    playerDiv.appendChild(ytPlayerDiv);
    
    if (typeof YT !== 'undefined' && YT.Player && playerReady) {
        try {
            ytPlayer = new YT.Player('yt-player', {
                height: '0',
                width: '0',
                videoId: videoId,
                playerVars: {
                    'autoplay': 1,
                    'controls': 0,
                    'enablejsapi': 1,
                    'rel': 0,
                    'modestbranding': 1,
                    'iv_load_policy': 3,
                    'fs': 0,
                    'disablekb': 1
                },
                events: {
                    'onReady': onPlayerReady,
                    'onStateChange': onPlayerStateChange,
                    'onError': onPlayerError
                }
            });
        } catch (e) {
            console.error('Error creating player:', e);
            createAudioOnlyFallback(videoId);
        }
    } else {
        createAudioOnlyFallback(videoId);
    }
}

// ========== CREATE AUDIO ONLY FALLBACK ==========
function createAudioOnlyFallback(videoId) {
    const iframe = document.createElement('iframe');
    iframe.src = `https://www.youtube.com/embed/${videoId}?autoplay=1&controls=0&showinfo=0&rel=0&iv_load_policy=3&modestbranding=1&fs=0&disablekb=1`;
    iframe.style.width = '0';
    iframe.style.height = '0';
    iframe.style.opacity = '0';
    iframe.style.position = 'absolute';
    iframe.allow = 'autoplay';
    
    document.getElementById('youtubePlayer').appendChild(iframe);
    
    ytPlayer = {
        playVideo: () => console.log('Play'),
        pauseVideo: () => console.log('Pause'),
        getCurrentTime: () => 0,
        getDuration: () => 210,
        setVolume: (v) => console.log('Volume:', v),
        getVolume: () => currentVolume,
        mute: () => {},
        unMute: () => {},
        isMuted: () => false,
        seekTo: (t) => console.log('Seek to:', t)
    };
    
    isPlaying = true;
    document.getElementById('playPauseBtn').innerHTML = '<i class="bi bi-pause-fill"></i>';
    document.getElementById('totalTime').textContent = '3:30';
    startProgressUpdate();
}

// ========== PLAYER EVENTS ==========
function onPlayerReady(event) {
    try {
        event.target.setVolume(currentVolume);
        event.target.playVideo();
        
        setTimeout(() => {
            try {
                const duration = event.target.getDuration();
                if (duration && duration > 0) {
                    document.getElementById('totalTime').textContent = formatTime(duration);
                }
            } catch (e) {}
        }, 1000);
        
        isPlaying = true;
        document.getElementById('playPauseBtn').innerHTML = '<i class="bi bi-pause-fill"></i>';
        startProgressUpdate();
        
    } catch (e) {
        console.error('Player ready error:', e);
    }
}

function onPlayerStateChange(event) {
    if (event.data === YT.PlayerState.PLAYING) {
        isPlaying = true;
        document.getElementById('playPauseBtn').innerHTML = '<i class="bi bi-pause-fill"></i>';
        startProgressUpdate();
        
        try {
            const duration = event.target.getDuration();
            if (duration && duration > 0) {
                document.getElementById('totalTime').textContent = formatTime(duration);
            }
        } catch (e) {}
        
    } else if (event.data === YT.PlayerState.PAUSED) {
        isPlaying = false;
        document.getElementById('playPauseBtn').innerHTML = '<i class="bi bi-play-fill"></i>';
        stopProgressUpdate();
        
    } else if (event.data === YT.PlayerState.ENDED) {
        stopProgressUpdate();
        document.getElementById('progressBar').style.width = '100%';
        document.getElementById('currentTime').textContent = document.getElementById('totalTime').textContent;
        
        setTimeout(() => {
            nextTrack();
        }, 1000);
    }
}

function onPlayerError(event) {
    console.error('Player error:', event.data);
    showToast('Error playing audio', 'error');
    createAudioOnlyFallback(currentVideoId);
}

// ========== PROGRESS FUNCTIONS ==========
function startProgressUpdate() {
    stopProgressUpdate();
    
    progressInterval = setInterval(() => {
        if (ytPlayer && ytPlayer.getCurrentTime && isPlaying) {
            try {
                const currentTime = ytPlayer.getCurrentTime() || 0;
                const duration = ytPlayer.getDuration() || 210;
                
                if (duration > 0) {
                    const progress = (currentTime / duration) * 100;
                    document.getElementById('progressBar').style.width = Math.min(progress, 100) + '%';
                    document.getElementById('currentTime').textContent = formatTime(currentTime);
                }
            } catch (e) {
                simulateProgress();
            }
        } else {
            simulateProgress();
        }
    }, 500);
}

function stopProgressUpdate() {
    if (progressInterval) {
        clearInterval(progressInterval);
        progressInterval = null;
    }
}

function simulateProgress() {
    if (!isPlaying) return;
    
    const currentEl = document.getElementById('currentTime');
    const totalEl = document.getElementById('totalTime');
    const progressBar = document.getElementById('progressBar');
    
    let current = currentEl.textContent;
    let total = totalEl.textContent;
    
    if (total === '0:00') total = '3:30';
    
    const currentSec = timeToSeconds(current);
    const totalSec = timeToSeconds(total);
    
    if (currentSec < totalSec) {
        const newSec = currentSec + 0.5;
        const progress = (newSec / totalSec) * 100;
        currentEl.textContent = formatTime(newSec);
        progressBar.style.width = progress + '%';
    }
}

function timeToSeconds(time) {
    const parts = time.split(':');
    return parseInt(parts[0]) * 60 + parseInt(parts[1]);
}

function formatTime(seconds) {
    if (!seconds || isNaN(seconds)) return '0:00';
    const mins = Math.floor(seconds / 60);
    const secs = Math.floor(seconds % 60);
    return `${mins}:${secs.toString().padStart(2, '0')}`;
}

// ========== NEXT/PREVIOUS TRACK ==========
function nextTrack() {
    if (!currentVideoData) {
        showToast('No track playing', 'error');
        return;
    }
    
    // Simple implementation - get from trending
    const trendingSongs = getAllTrendingSongs().filter(s => s.id !== currentVideoId);
    
    if (trendingSongs.length > 0) {
        const nextSong = trendingSongs[Math.floor(Math.random() * trendingSongs.length)];
        
        playVideo(nextSong.id, nextSong.title, nextSong.channel, nextSong.thumbnail, nextSong.views);
        showToast(`Next: ${nextSong.title}`);
    } else {
        showToast('No next track found', 'error');
    }
}

function previousTrack() {
    if (!currentVideoData) {
        showToast('No track playing', 'error');
        return;
    }
    
    if (recentlyViewed.length > 1) {
        const previousSongs = recentlyViewed.filter((r, index) => 
            r.id !== currentVideoId && index > 0
        );
        
        if (previousSongs.length > 0) {
            const prevSong = previousSongs[0];
            playVideo(prevSong.id, prevSong.title, prevSong.channel, prevSong.thumbnail, prevSong.views);
            showToast('Previous track');
            return;
        }
    }
    
    showToast('No previous track', 'error');
}

// ========== GET ALL TRENDING SONGS ==========
function getAllTrendingSongs() {
    const trendingGrid = document.getElementById('trendingMusicGrid');
    if (!trendingGrid) return [];
    
    const cards = trendingGrid.querySelectorAll('.music-card');
    const songs = [];
    
    cards.forEach(card => {
        const playBtn = card.querySelector('.play-button');
        if (playBtn) {
            const onclick = playBtn.getAttribute('onclick');
            if (onclick) {
                const match = onclick.match(/playVideo\('([^']+)', '([^']+)', '([^']+)', '([^']+)', '([^']+)'\)/);
                if (match) {
                    songs.push({
                        id: match[1],
                        title: match[2],
                        channel: match[3],
                        thumbnail: match[4],
                        views: match[5]
                    });
                }
            }
        }
    });
    
    return songs;
}

// ========== PLAYER CONTROLS ==========
function togglePlayPause() {
    if (!ytPlayer) {
        showToast('No music playing', 'error');
        return;
    }
    
    try {
        if (isPlaying) {
            ytPlayer.pauseVideo();
            isPlaying = false;
            document.getElementById('playPauseBtn').innerHTML = '<i class="bi bi-play-fill"></i>';
            stopProgressUpdate();
        } else {
            ytPlayer.playVideo();
            isPlaying = true;
            document.getElementById('playPauseBtn').innerHTML = '<i class="bi bi-pause-fill"></i>';
            startProgressUpdate();
        }
    } catch (e) {
        console.error('Toggle play/pause error:', e);
    }
}

function seekTo(event) {
    if (!ytPlayer) return;
    
    const bar = event.currentTarget;
    const rect = bar.getBoundingClientRect();
    const percent = (event.clientX - rect.left) / rect.width;
    
    try {
        const duration = ytPlayer.getDuration() || 210;
        const seekTime = percent * duration;
        
        if (ytPlayer.seekTo) {
            ytPlayer.seekTo(seekTime, true);
        }
        
        document.getElementById('progressBar').style.width = (percent * 100) + '%';
        document.getElementById('currentTime').textContent = formatTime(seekTime);
    } catch (e) {
        console.error('Seek error:', e);
    }
}

function changeVolume(event) {
    const bar = event.currentTarget;
    const rect = bar.getBoundingClientRect();
    const percent = Math.max(0, Math.min(1, (event.clientX - rect.left) / rect.width));
    
    currentVolume = percent * 100;
    
    if (ytPlayer && ytPlayer.setVolume) {
        try {
            ytPlayer.setVolume(currentVolume);
        } catch (e) {}
    }
    
    document.getElementById('volumeLevel').style.width = currentVolume + '%';
    
    const icon = document.getElementById('volumeIcon');
    if (currentVolume === 0) {
        icon.className = 'bi bi-volume-mute';
        isMuted = true;
    } else if (currentVolume < 30) {
        icon.className = 'bi bi-volume-down';
        isMuted = false;
    } else {
        icon.className = 'bi bi-volume-up';
        isMuted = false;
    }
}

function toggleMute() {
    if (!ytPlayer) return;
    
    try {
        if (isMuted) {
            if (ytPlayer.unMute) ytPlayer.unMute();
            if (ytPlayer.setVolume) ytPlayer.setVolume(currentVolume);
            document.getElementById('volumeLevel').style.width = currentVolume + '%';
            
            if (currentVolume === 0) {
                document.getElementById('volumeIcon').className = 'bi bi-volume-mute';
            } else if (currentVolume < 30) {
                document.getElementById('volumeIcon').className = 'bi bi-volume-down';
            } else {
                document.getElementById('volumeIcon').className = 'bi bi-volume-up';
            }
            isMuted = false;
        } else {
            if (ytPlayer.mute) ytPlayer.mute();
            document.getElementById('volumeLevel').style.width = '0%';
            document.getElementById('volumeIcon').className = 'bi bi-volume-mute';
            isMuted = true;
        }
    } catch (e) {
        console.error('Mute error:', e);
    }
}

// ========== FAVORITES ==========
function toggleFavoriteFromCard(id, title, channel, thumbnail, element) {
    if (!isLoggedIn) {
        showLoginModal();
        showToast('Please log in to save favorites', 'info');
        return;
    }
    
    const index = favorites.findIndex(f => f.id === id);
    
    if (index === -1) {
        favorites.push({ id, title, channel, thumbnail });
        showToast('Added to favorites');
        element.classList.add('active');
        element.innerHTML = '<i class="bi bi-heart-fill"></i>';
    } else {
        favorites.splice(index, 1);
        showToast('Removed from favorites');
        element.classList.remove('active');
        element.innerHTML = '<i class="bi bi-heart"></i>';
    }
    
    localStorage.setItem('favorites', JSON.stringify(favorites));
    
    if (document.getElementById('favoritesSection')?.style.display !== 'none') {
        displayFavorites();
    }
}

function toggleFavorite() {
    if (!isLoggedIn) {
        showLoginModal();
        showToast('Please log in to save favorites', 'info');
        return;
    }
    
    if (!currentVideoData) return;
    
    const video = currentVideoData;
    const index = favorites.findIndex(f => f.id === video.id);
    
    if (index === -1) {
        favorites.push(video);
        showToast('Added to favorites');
        document.getElementById('nowPlayingFavorite').innerHTML = '<i class="bi bi-heart-fill"></i>';
    } else {
        favorites.splice(index, 1);
        showToast('Removed from favorites');
        document.getElementById('nowPlayingFavorite').innerHTML = '<i class="bi bi-heart"></i>';
    }
    
    localStorage.setItem('favorites', JSON.stringify(favorites));
}

function displayFavorites() {
    const grid = document.getElementById('favoritesGrid');
    if (!grid) return;
    
    if (!isLoggedIn) {
        grid.innerHTML = '<div class="empty-state"><i class="bi bi-heart"></i><h3>Please log in to see favorites</h3><button onclick="showLoginModal()">Log in</button></div>';
        return;
    }
    
    if (favorites.length === 0) {
        grid.innerHTML = '<div class="empty-state"><i class="bi bi-heart"></i><h3>No favorites yet</h3></div>';
        return;
    }
    
    let html = '';
    favorites.forEach(item => {
        html += createMusicCard(item);
    });
    grid.innerHTML = html;
}

function displayHistory() {
    const grid = document.getElementById('historyGrid');
    if (!grid) return;
    
    if (recentlyViewed.length === 0) {
        grid.innerHTML = '<div class="empty-state"><i class="bi bi-clock-history"></i><h3>No history yet</h3></div>';
        return;
    }
    
    let html = '';
    recentlyViewed.forEach(item => {
        html += createMusicCard(item);
    });
    grid.innerHTML = html;
}

// ========== CREATE MUSIC CARD ==========
function createMusicCard(video) {
    const isFav = isLoggedIn ? favorites.some(f => f.id === video.id) : false;
    
    return `
        <div class="music-card">
            <div class="card-image">
                <img src="${video.thumbnail}" alt="${escapeString(video.title)}" 
                     onerror="this.src='https://via.placeholder.com/300x300?text=No+Image'">
                <button class="play-button" onclick="playVideo('${video.id}', '${escapeString(video.title)}', '${escapeString(video.channel)}', '${video.thumbnail}', '${video.views}')">
                    <i class="bi bi-play-fill"></i>
                </button>
            </div>
            <div class="card-title">${truncate(video.title, 20)}</div>
            <div class="card-subtitle">${video.channel}</div>
            <div class="card-footer">
                ${video.views ? `<span class="card-badge"><i class="bi bi-eye"></i> ${video.views}</span>` : '<span></span>'}
                <div style="display: flex; gap: 4px;">
                    <button class="icon-btn" onclick="event.stopPropagation(); showLyrics('${video.id}', '${escapeString(video.title)}', '${escapeString(video.channel)}')" title="Lyrics">
                        <i class="bi bi-mic"></i>
                    </button>
                    <button class="icon-btn" onclick="event.stopPropagation(); playVideoWithVideo('${video.id}', '${escapeString(video.title)}', '${escapeString(video.channel)}', '${video.thumbnail}', '${video.views}')" title="Play Video">
                        <i class="bi bi-camera-reels"></i>
                    </button>
                    ${isLoggedIn ? `
                        <button class="favorite-btn ${isFav ? 'active' : ''}" 
                                onclick="event.stopPropagation(); toggleFavoriteFromCard('${video.id}', '${escapeString(video.title)}', '${escapeString(video.channel)}', '${video.thumbnail}', this)">
                            <i class="bi ${isFav ? 'bi-heart-fill' : 'bi-heart'}"></i>
                        </button>
                    ` : ''}
                </div>
            </div>
        </div>
    `;
}

// ========== UTILITY FUNCTIONS ==========
function escapeString(str) {
    if (!str) return '';
    return str.replace(/'/g, "\\'").replace(/"/g, '&quot;');
}

function truncate(str, length) {
    if (!str) return '';
    return str.length > length ? str.substring(0, length) + '...' : str;
}

function showToast(message, type = 'success') {
    const toast = document.getElementById('toast');
    const toastMessage = document.getElementById('toastMessage');
    if (!toast || !toastMessage) return;
    
    toastMessage.textContent = message;
    toast.className = 'toast ' + type;
    toast.classList.add('show');
    setTimeout(() => toast.classList.remove('show'), 3000);
}

// ========== SECTION NAVIGATION ==========
function showSection(section, element) {
    document.querySelectorAll('.nav-link').forEach(link => link.classList.remove('active'));
    if (element) element.classList.add('active');
    
    const sections = ['homeSection', 'searchSection', 'librarySection', 'favoritesSection', 'historySection', 'profileSection', 'videosSection', 'downloadsSection'];
    sections.forEach(s => {
        const sec = document.getElementById(s);
        if (sec) sec.style.display = 'none';
    });
    
    const selectedSection = document.getElementById(section + 'Section');
    if (selectedSection) {
        selectedSection.style.display = 'block';
        
        if (section === 'favorites') displayFavorites();
        if (section === 'history') displayHistory();
        if (section === 'library') displayLibrary();
        if (section === 'profile') updateProfileDisplay();
        if (section === 'videos') displayMusicVideos();
        if (section === 'downloads') displayDownloads();
    }
}

// ========== SEARCH FUNCTIONS ==========
function searchFromHome() {
    const query = document.getElementById('homeSearchInput')?.value;
    if (query) {
        const searchLink = document.querySelectorAll('.nav-link')[1];
        showSection('search', searchLink);
        searchVideos(query);
    }
}

async function searchVideos(query) {
    const grid = document.getElementById('searchResultsGrid');
    if (!grid) return;
    
    grid.innerHTML = '<div class="loading-spinner"><div class="spinner"></div><p>Searching...</p></div>';
    
    try {
        const url = `https://www.googleapis.com/youtube/v3/search?part=snippet&maxResults=20&q=${encodeURIComponent(query)}&type=video&videoCategoryId=10&key=${YOUTUBE_API_KEY}`;
        
        const response = await fetch(url);
        const data = await response.json();
        
        if (data.error || !data.items) {
            showToast('Search failed', 'error');
            grid.innerHTML = '<div class="empty-state">Search failed</div>';
            return;
        }
        
        const results = data.items.map(item => ({
            id: item.id.videoId,
            title: item.snippet.title,
            channel: item.snippet.channelTitle,
            thumbnail: item.snippet.thumbnails.medium.url,
            views: formatViews(getRandomViews())
        }));
        
        displayCards(grid, results);
        showToast(`Found ${results.length} songs`);
        
    } catch (error) {
        console.error('Search error:', error);
        showToast('Search failed', 'error');
        grid.innerHTML = '<div class="empty-state">Search failed</div>';
    }
}

async function searchCategory(category, element) {
    document.querySelectorAll('.music-card').forEach(c => c.classList.remove('active'));
    if (element) element.classList.add('active');
    
    const searchLink = document.querySelectorAll('.nav-link')[1];
    showSection('search', searchLink);
    
    await searchVideos(category);
}

// ========== DISPLAY CARDS ==========
function displayCards(grid, items) {
    if (!grid) return;
    
    if (!items || items.length === 0) {
        grid.innerHTML = '<div class="empty-state">No data</div>';
        return;
    }
    
    let html = '';
    items.forEach(item => {
        html += createMusicCard(item);
    });
    grid.innerHTML = html;
}

// ========== REFRESH FUNCTIONS ==========
function refreshTrending() {
    showToast('Refreshing trending...', 'info');
    location.reload(); // Simple refresh
}

function refreshNewReleases() {
    showToast('Refreshing new releases...', 'info');
    location.reload(); // Simple refresh
}

// ========== ADD GENRE TO CARDS ==========
function addGenreToCards() {
    const allCards = document.querySelectorAll('.music-card');
    
    allCards.forEach(card => {
        const playBtn = card.querySelector('.play-button');
        if (playBtn) {
            const onclick = playBtn.getAttribute('onclick');
            if (onclick) {
                const match = onclick.match(/playVideo\('([^']+)', '([^']+)', '([^']+)', '([^']+)', '([^']+)'\)/);
                if (match) {
                    const videoId = match[1];
                    const title = match[2];
                    const artist = match[3];
                    
                    const genre = getSongGenre(videoId, title, artist);
                    
                    const footer = card.querySelector('.card-footer');
                    if (footer && !footer.querySelector('.genre-badge')) {
                        const genreBadge = document.createElement('span');
                        genreBadge.className = 'genre-badge';
                        genreBadge.innerHTML = `<i class="bi bi-tag"></i> ${genre}`;
                        
                        const firstChild = footer.firstChild;
                        footer.insertBefore(genreBadge, firstChild);
                    }
                }
            }
        }
    });
}

// ========== MODAL FUNCTIONS ==========
function showLoginModal() {
    const modal = document.getElementById('loginModal');
    if (modal) modal.classList.add('active');
}

function closeLoginModal() {
    const modal = document.getElementById('loginModal');
    if (modal) modal.classList.remove('active');
}

function showRegister() {
    closeLoginModal();
    const modal = document.getElementById('registerModal');
    if (modal) modal.classList.add('active');
}

function showLogin() {
    closeRegisterModal();
    const modal = document.getElementById('loginModal');
    if (modal) modal.classList.add('active');
}

function closeRegisterModal() {
    const modal = document.getElementById('registerModal');
    if (modal) modal.classList.remove('active');
}

// ========== USER MENU ==========
function toggleUserMenu() {
    let menu = document.getElementById('userMenu');
    if (!menu) {
        createUserMenu();
        menu = document.getElementById('userMenu');
    }
    if (menu) menu.classList.toggle('show');
}

function createUserMenu() {
    const menu = document.createElement('div');
    menu.id = 'userMenu';
    menu.className = 'user-menu';
    
    if (isLoggedIn) {
        menu.innerHTML = `
            <div class="user-menu-item" onclick="showSection('profile', document.querySelector('[onclick*=\"profile\"]'))">
                <i class="bi bi-person"></i> Profile
            </div>
            <div class="user-menu-item" onclick="showSection('library', document.querySelector('[onclick*=\"library\"]'))">
                <i class="bi bi-collection"></i> Your Library
            </div>
            <div class="user-menu-item" onclick="showCreatePlaylistModal()">
                <i class="bi bi-plus-square"></i> Create Playlist
            </div>
            <div class="user-menu-divider"></div>
            <div class="user-menu-item" onclick="logout()">
                <i class="bi bi-box-arrow-right"></i> Log out
            </div>
        `;
    } else {
        menu.innerHTML = `
            <div class="user-menu-item" onclick="showLoginModal()">
                <i class="bi bi-box-arrow-in-right"></i> Log in
            </div>
            <div class="user-menu-item" onclick="showRegister()">
                <i class="bi bi-person-plus"></i> Sign up
            </div>
        `;
    }
    
    document.querySelector('.top-bar').appendChild(menu);
}

// Close menu when clicking outside
document.addEventListener('click', function(e) {
    const menu = document.getElementById('userMenu');
    const dropdown = document.querySelector('.user-dropdown');
    
    if (menu && dropdown && !dropdown.contains(e.target) && !menu.contains(e.target)) {
        menu.classList.remove('show');
    }
});

// ========== LOGOUT ==========
function logout() {
    window.location.href = 'auth/logout.php';
}

// ========== PLAYLIST FUNCTIONS ==========
function showCreatePlaylistModal() {
    if (!isLoggedIn) {
        showLoginModal();
        showToast('Please log in to create playlists', 'info');
        return;
    }
    
    // Simple implementation - just show toast
    showToast('Create playlist feature coming soon!', 'info');
}

function updatePlaylistsSidebar() {
    const container = document.getElementById('userPlaylists');
    if (!container) return;
    
    if (!isLoggedIn) {
        container.innerHTML = '<div class="playlist-item" style="color:#666;">Log in to see playlists</div>';
        return;
    }
    
    // Simple implementation
    container.innerHTML = '<div class="playlist-item" style="color:#666;">No playlists yet</div>';
}

// ========== LIBRARY FUNCTIONS ==========
function displayLibrary() {
    const librarySection = document.getElementById('librarySection');
    if (!librarySection) return;
    
    if (!isLoggedIn) {
        librarySection.innerHTML = `
            <div class="hero-section">
                <h1>Your Library</h1>
            </div>
            <div class="empty-state">
                <i class="bi bi-collection" style="font-size: 4rem;"></i>
                <h3>Please log in to see your library</h3>
                <button onclick="showLoginModal()">Log in</button>
            </div>
        `;
        return;
    }
    
    librarySection.innerHTML = `
        <div class="hero-section">
            <h1>Your Library</h1>
        </div>
        
        <div class="library-tabs">
            <div class="library-tab active" onclick="switchLibraryTab('playlists')">Playlists</div>
            <div class="library-tab" onclick="switchLibraryTab('history')">History</div>
        </div>
        
        <div id="libraryPlaylistsContent">
            <div class="section-header">
                <h2>Your Playlists</h2>
                <a onclick="showCreatePlaylistModal()">CREATE</a>
            </div>
            <div class="cards-grid">
                <div class="empty-state">No playlists yet</div>
            </div>
        </div>
        
        <div id="libraryHistoryContent" style="display: none;">
            <div class="section-header">
                <h2>Recently Played</h2>
            </div>
            <div class="cards-grid" id="libraryHistoryGrid">
                ${renderLibraryHistory()}
            </div>
        </div>
    `;
}

function renderLibraryHistory() {
    if (recentlyViewed.length === 0) {
        return '<div class="empty-state">No history yet</div>';
    }
    
    let html = '';
    recentlyViewed.slice(0, 12).forEach(song => {
        html += createMusicCard(song);
    });
    
    return html;
}

function switchLibraryTab(tab) {
    document.querySelectorAll('.library-tab').forEach(t => t.classList.remove('active'));
    if (event.target) event.target.classList.add('active');
    
    const playlistsContent = document.getElementById('libraryPlaylistsContent');
    const historyContent = document.getElementById('libraryHistoryContent');
    
    if (playlistsContent && historyContent) {
        if (tab === 'playlists') {
            playlistsContent.style.display = 'block';
            historyContent.style.display = 'none';
        } else {
            playlistsContent.style.display = 'none';
            historyContent.style.display = 'block';
        }
    }
}

// ========== PROFILE FUNCTIONS ==========
function updateProfileDisplay() {
    const profileSection = document.getElementById('profileSection');
    if (!profileSection) return;
    
    if (!isLoggedIn) {
        profileSection.innerHTML = `
            <div class="hero-section">
                <h1>Profile</h1>
            </div>
            <div class="empty-state">
                <i class="bi bi-person" style="font-size: 4rem;"></i>
                <h3>Please log in to see your profile</h3>
                <button onclick="showLoginModal()">Log in</button>
            </div>
        `;
        return;
    }
    
    profileSection.innerHTML = `
        <div class="profile-header">
            <div class="profile-avatar-large">
                ${currentUser.charAt(0).toUpperCase()}
            </div>
            <div class="profile-info">
                <h2>${currentUser}</h2>
                <p><i class="bi bi-envelope"></i> user@example.com</p>
                
                <div class="profile-stats">
                    <div class="stat-item">
                        <div class="stat-value">0</div>
                        <div class="stat-label">Playlists</div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-value">${favorites.length}</div>
                        <div class="stat-label">Favorites</div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-value">${recentlyViewed.length}</div>
                        <div class="stat-label">History</div>
                    </div>
                </div>
                
                <button class="edit-profile-btn" onclick="showEditProfileModal()">
                    Edit profile
                </button>
            </div>
        </div>
        
        <div class="section-header">
            <h2>Favorite Songs</h2>
            <a onclick="showSection('favorites', document.querySelector('[onclick*=\"favorites\"]'))">SEE ALL</a>
        </div>
        <div class="cards-grid" id="profileFavoritesGrid">
            ${renderProfileFavorites()}
        </div>
    `;
}

function renderProfileFavorites() {
    if (favorites.length === 0) {
        return '<div class="empty-state">No favorites</div>';
    }
    
    let html = '';
    favorites.slice(0, 4).forEach(song => {
        html += createMusicCard(song);
    });
    
    return html;
}

function showEditProfileModal() {
    showToast('Edit profile feature coming soon!', 'info');
}

// ========== VIDEO FUNCTIONS ==========
function playVideoWithVideo(id, title, channel, thumbnail, views) {
    const actualId = songVideoIds[title] || id;
    
    const useVideo = confirm('Play with video? (OK = Video, Cancel = Audio)');
    
    if (useVideo) {
        openVideoPlayer(actualId, title, channel, thumbnail);
    } else {
        playVideo(id, title, channel, thumbnail, views);
    }
}

function openVideoPlayer(videoId, title, channel, thumbnail) {
    const modal = document.createElement('div');
    modal.className = 'modal active';
    modal.id = 'videoPlayerModal';
    modal.style.backgroundColor = 'rgba(0,0,0,0.95)';
    
    modal.innerHTML = `
        <div class="modal-content" style="max-width: 900px; width: 90%; background: transparent; box-shadow: none;">
            <div class="modal-header" style="border-bottom: 1px solid rgba(255,255,255,0.1);">
                <h2 style="color: white;">${truncate(title, 40)}</h2>
                <button class="close-btn" onclick="closeVideoPlayer()" style="color: white;">
                    <i class="bi bi-x-lg"></i>
                </button>
            </div>
            
            <div class="video-container">
                <iframe 
                    src="https://www.youtube.com/embed/${videoId}?autoplay=1&enablejsapi=1"
                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                    allowfullscreen>
                </iframe>
            </div>
            
            <div style="display: flex; gap: 10px; justify-content: center;">
                <button class="playlist-action-btn" onclick="saveToMusicVideos('${videoId}', '${escapeString(title)}', '${escapeString(channel)}', '${thumbnail}')">
                    <i class="bi bi-bookmark-plus"></i> Save to My Videos
                </button>
                <button class="playlist-action-btn" onclick="closeVideoPlayer()">
                    <i class="bi bi-x-circle"></i> Close
                </button>
            </div>
        </div>
    `;
    
    document.body.appendChild(modal);
    
    saveToMusicVideos(videoId, title, channel, thumbnail);
}

function closeVideoPlayer() {
    const modal = document.getElementById('videoPlayerModal');
    if (modal) modal.remove();
}

function saveToMusicVideos(videoId, title, channel, thumbnail) {
    if (!isLoggedIn) {
        return;
    }
    
    const existing = musicVideos.find(v => v.id === videoId);
    if (!existing) {
        musicVideos.unshift({
            id: videoId,
            title: title,
            channel: channel,
            thumbnail: thumbnail,
            savedAt: new Date().toISOString()
        });
        
        if (musicVideos.length > 50) musicVideos.pop();
        localStorage.setItem('musicVideos', JSON.stringify(musicVideos));
        
        showToast('Video saved!');
    }
}

function displayMusicVideos() {
    const grid = document.getElementById('musicVideosGrid');
    if (!grid) return;
    
    if (!isLoggedIn) {
        grid.innerHTML = '<div class="empty-state"><i class="bi bi-camera-reels"></i><h3>Please log in to see saved videos</h3><button onclick="showLoginModal()">Log in</button></div>';
        return;
    }
    
    if (musicVideos.length === 0) {
        grid.innerHTML = '<div class="empty-state"><i class="bi bi-camera-reels"></i><h3>No saved videos</h3></div>';
        return;
    }
    
    let html = '';
    musicVideos.forEach(video => {
        html += `
            <div class="music-card" onclick="openVideoPlayer('${video.id}', '${escapeString(video.title)}', '${escapeString(video.channel)}', '${video.thumbnail}')">
                <div class="card-image">
                    <img src="${video.thumbnail}" alt="${video.title}">
                    <button class="play-button" onclick="event.stopPropagation(); openVideoPlayer('${video.id}', '${escapeString(video.title)}', '${escapeString(video.channel)}', '${video.thumbnail}')">
                        <i class="bi bi-play-fill"></i>
                    </button>
                    <span class="rank-badge" style="background: #ff4d4d;"><i class="bi bi-camera-reels"></i></span>
                </div>
                <div class="card-title">${truncate(video.title, 20)}</div>
                <div class="card-subtitle">${video.channel}</div>
                <div class="card-footer">
                    <span class="card-badge">${new Date(video.savedAt).toLocaleDateString()}</span>
                    <button class="favorite-btn" onclick="event.stopPropagation(); removeMusicVideo('${video.id}')">
                        <i class="bi bi-trash"></i>
                    </button>
                </div>
            </div>
        `;
    });
    
    grid.innerHTML = html;
}

function removeMusicVideo(videoId) {
    if (!confirm('Remove from saved videos?')) return;
    
    const index = musicVideos.findIndex(v => v.id === videoId);
    if (index !== -1) {
        musicVideos.splice(index, 1);
        localStorage.setItem('musicVideos', JSON.stringify(musicVideos));
        displayMusicVideos();
        showToast('Video removed');
    }
}

// ========== DOWNLOAD FUNCTIONS ==========
function displayDownloads() {
    const grid = document.getElementById('downloadsGrid');
    if (!grid) return;
    
    if (!isLoggedIn) {
        grid.innerHTML = '<div class="empty-state"><i class="bi bi-cloud-download"></i><h3>Please log in to see downloads</h3><button onclick="showLoginModal()">Log in</button></div>';
        return;
    }
    
    if (downloadedSongs.length === 0) {
        grid.innerHTML = '<div class="empty-state"><i class="bi bi-cloud-download"></i><h3>No downloads yet</h3></div>';
        return;
    }
    
    let html = '';
    downloadedSongs.forEach(song => {
        html += `
            <div class="music-card" onclick="playDownloadedSong('${song.id}', '${escapeString(song.title)}', '${escapeString(song.artist)}')">
                <div class="card-image" style="background: linear-gradient(135deg, #667eea, #764ba2);">
                    <div style="width:100%; height:100%; display: flex; align-items: center; justify-content: center;">
                        <i class="bi bi-cloud-check" style="font-size: 2rem; color: white;"></i>
                    </div>
                    <button class="play-button" onclick="event.stopPropagation(); playDownloadedSong('${song.id}', '${escapeString(song.title)}', '${escapeString(song.artist)}')">
                        <i class="bi bi-play-fill"></i>
                    </button>
                    <span class="rank-badge" style="background: #4CAF50;">OFFLINE</span>
                </div>
                <div class="card-title">${truncate(song.title, 20)}</div>
                <div class="card-subtitle">${song.artist}</div>
                <div class="card-footer">
                    <span class="card-badge">${song.size || '3.5 MB'}</span>
                    <button class="favorite-btn" onclick="event.stopPropagation(); removeDownload('${song.id}')">
                        <i class="bi bi-trash"></i>
                    </button>
                </div>
            </div>
        `;
    });
    
    grid.innerHTML = html;
}

function playDownloadedSong(videoId, title, artist) {
    showToast(`Playing offline: ${title}`, 'info');
    playVideo(videoId, title, artist, 'https://via.placeholder.com/300x300?text=Offline', 'Offline');
}

function removeDownload(songId) {
    if (!confirm('Remove from downloads?')) return;
    
    const index = downloadedSongs.findIndex(s => s.id === songId);
    if (index !== -1) {
        downloadedSongs.splice(index, 1);
        localStorage.setItem('downloadedSongs', JSON.stringify(downloadedSongs));
        displayDownloads();
        showToast('Download removed');
    }
}

// ========== LYRICS FUNCTIONS ==========
function showLyrics(videoId, title, artist) {
    if (lyricsCache[videoId]) {
        displayLyricsModal(title, artist, lyricsCache[videoId]);
        return;
    }
    
    showToast('Searching for lyrics...', 'info');
    
    const generatedLyrics = generateLyrics(title, artist);
    lyricsCache[videoId] = generatedLyrics;
    localStorage.setItem('lyricsCache', JSON.stringify(lyricsCache));
    displayLyricsModal(title, artist, generatedLyrics);
}

function generateLyrics(title, artist) {
    const songLower = title.toLowerCase();
    
    let lyrics = `[Lyrics "${title}" - ${artist}]\n\n`;
    
    if (songLower.includes('cinta') || songLower.includes('love')) {
        lyrics += `I can't stop thinking about you\nEvery moment you're in my heart\nThis love is so deep\nWill never fade until the end of time\n\n`;
        lyrics += `Chorus:\nFirst love, last love\nOnly you I always miss\nIn every breath I take\nYour name is always spoken\n\n`;
    } else if (songLower.includes('rindu')) {
        lyrics += `This longing is so deep\nMakes my heart restless\nI want to meet you\nYou who are far away\n\n`;
        lyrics += `Chorus:\nLonging in the heart\nI can't express it\nOnly prayers I offer\nHope you're okay\n\n`;
    } else {
        lyrics += `Verse 1:\nI try to understand\nThe true meaning of love\nIn every step I take\nYou're always in my heart\n\n`;
        lyrics += `Chorus:\n${title} ${title} ${title}\nThat I always sing\nFor you my love\nAlways in my heart\n\n`;
    }
    
    lyrics += `\n\n--- Auto-generated lyrics ---\n`;
    lyrics += `© ${artist} | Music Player 2026`;
    
    return lyrics;
}

function displayLyricsModal(title, artist, lyrics) {
    const modal = document.createElement('div');
    modal.className = 'modal active';
    modal.id = 'lyricsModal';
    
    modal.innerHTML = `
        <div class="modal-content" style="max-width: 600px; max-height: 80vh;">
            <div class="modal-header">
                <h2><i class="bi bi-mic"></i> Lyrics</h2>
                <button class="close-btn" onclick="closeLyricsModal()">
                    <i class="bi bi-x-lg"></i>
                </button>
            </div>
            
            <div class="modal-body">
                <div style="margin-bottom: 20px; text-align: center;">
                    <h3 style="color: white; margin-bottom: 5px;">${title}</h3>
                    <p style="color: #b3b3b3;">${artist}</p>
                </div>
                
                <div class="lyrics-container">
                    ${lyrics.replace(/\n/g, '<br>')}
                </div>
                
                <div style="display: flex; gap: 10px; justify-content: center; margin-top: 20px;">
                    <button class="playlist-action-btn" onclick="copyLyrics()">
                        <i class="bi bi-files"></i> Copy
                    </button>
                    <button class="playlist-action-btn" onclick="downloadLyrics()">
                        <i class="bi bi-download"></i> Download
                    </button>
                </div>
            </div>
        </div>
    `;
    
    document.body.appendChild(modal);
    
    window.currentLyrics = lyrics;
    window.currentLyricsTitle = title;
    window.currentLyricsArtist = artist;
}

function closeLyricsModal() {
    const modal = document.getElementById('lyricsModal');
    if (modal) modal.remove();
}

function copyLyrics() {
    if (window.currentLyrics) {
        navigator.clipboard.writeText(window.currentLyrics);
        showToast('Lyrics copied!');
    }
}

function downloadLyrics() {
    if (!window.currentLyrics || !window.currentLyricsTitle) return;
    
    const content = window.currentLyrics;
    const filename = `${window.currentLyricsTitle} - ${window.currentLyricsArtist}.txt`.replace(/[^\w\s-]/g, '');
    
    const blob = new Blob([content], { type: 'text/plain' });
    const url = URL.createObjectURL(blob);
    const a = document.createElement('a');
    a.href = url;
    a.download = filename;
    a.click();
    URL.revokeObjectURL(url);
    
    showToast('Lyrics downloaded!');
}

// ========== NAVIGATION ==========
function goBack() { 
    window.history.back(); 
}

function goForward() { 
    window.history.forward(); 
}

function openPlayerModal() {
    showToast('Audio mode - Playing in background');
}

// ========== RANDOM UTILITY ==========
function getRandomViews() {
    return Math.floor(Math.random() * 5000000) + 500000;
}

function formatViews(views) {
    if (views >= 1000000) {
        return (views / 1000000).toFixed(1) + 'M';
    } else if (views >= 1000) {
        return (views / 1000).toFixed(1) + 'K';
    }
    return views.toString();
}
