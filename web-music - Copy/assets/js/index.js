// Tambahkan fungsi baru di frontend
async function searchMusicOnly() {
    const query = document.getElementById('searchInput').value;
    if (!query) return;
    
    showLoading();
    
    try {
        const response = await fetch(`/web-music/app/api/music-search.php?action=search&q=${encodeURIComponent(query)}`);
        const result = await response.json();
        displayVideos(result.data);
    } catch (error) {
        showToast('Gagal memuat musik', 'error');
    }
}

async function loadMusicByGenre(genre) {
    try {
        const response = await fetch(`/web-music/app/api/music-search.php?action=genre&genre=${genre}`);
        const result = await response.json();
        
        // Tampilkan di grid yang sesuai
        displayGenreMusic(genre, result.data);
    } catch (error) {
        console.error('Error loading genre:', error);
    }
}

async function loadTrendingMusic() {
    try {
        const response = await fetch('/web-music/app/api/trending-music.php?region=ID');
        const result = await response.json();
        
        const grid = document.getElementById('trendingMusicGrid');
        grid.innerHTML = result.data.map(video => createMusicCard(video)).join('');
    } catch (error) {
        console.error('Error loading trending:', error);
    }
}

async function loadNewReleases() {
    try {
        const response = await fetch('/web-music/app/api/new-releases.php?days=7');
        const result = await response.json();
        
        const grid = document.getElementById('newReleasesGrid');
        grid.innerHTML = result.data.map(video => createMusicCard(video)).join('');
    } catch (error) {
        console.error('Error loading new releases:', error);
    }
}
