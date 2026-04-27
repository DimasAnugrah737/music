// Library functions
function switchSection(section) {
    // Update active nav
    document.querySelectorAll('.nav-item').forEach(item => item.classList.remove('active'));
    event.currentTarget.classList.add('active');
    
    // Hide all sections
    document.querySelectorAll('.content-section').forEach(s => s.classList.remove('active'));
    
    // Show selected section
    document.getElementById(section + '-section').classList.add('active');
    
    if (section === 'library') {
        loadLibrary();
    } else if (section === 'favorites') {
        loadFavorites();
    }
}

function loadLibrary() {
    const grid = document.getElementById('library-grid');
    if (!grid) return;
    
    if (playlists.length === 0) {
        grid.innerHTML = '<div class="empty-state"><i class="fas fa-book"></i><h3>No playlists yet</h3><button onclick="createPlaylist()">Create Playlist</button></div>';
        return;
    }
    
    let html = '';
    playlists.forEach(playlist => {
        html += `
            <div class="music-card" onclick="openPlaylist('${playlist.id}')">
                <div class="card-image" style="background: linear-gradient(135deg, #1ed760, #0e9f4b);">
                    <div style="width:100%; height:100%; display: flex; align-items: center; justify-content: center;">
                        <i class="fas fa-music" style="font-size: 2rem; color: white;"></i>
                    </div>
                </div>
                <div class="card-title">${playlist.name}</div>
                <div class="card-artist">${playlist.songs?.length || 0} songs</div>
            </div>
        `;
    });
    
    grid.innerHTML = html;
}

function loadFavorites() {
    const grid = document.getElementById('favorites-grid');
    if (!grid) return;
    
    if (favorites.length === 0) {
        grid.innerHTML = '<div class="empty-state"><i class="fas fa-heart"></i><h3>No favorites yet</h3></div>';
        return;
    }
    
    let html = '';
    favorites.forEach(song => {
        html += createSongCard(song);
    });
    
    grid.innerHTML = html;
}

function createSongCard(song) {
    return `
        <div class="music-card">
            <div class="card-image">
                <img src="https://i.ytimg.com/vi/${song.id}/mqdefault.jpg">
                <button class="play-btn" onclick="playSong('${song.id}', '${song.title}', '${song.artist}')">
                    <i class="fas fa-play"></i>
                </button>
            </div>
            <div class="card-title">${song.title}</div>
            <div class="card-artist">${song.artist}</div>
            <div class="card-footer">
                <button class="favorite-btn active" onclick="toggleFavorite(this, '${song.id}', '${song.title}', '${song.artist}')">
                    <i class="fas fa-heart"></i>
                </button>
            </div>
        </div>
    `;
}
