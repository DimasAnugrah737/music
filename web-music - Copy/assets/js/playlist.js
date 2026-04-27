// Playlist functions
function toggleFavorite(btn, id, title, artist) {
    if (!isLoggedIn) {
        showLoginModal();
        return;
    }
    
    const index = favorites.findIndex(f => f.id === id);
    if (index === -1) {
        favorites.push({ id, title, artist });
        btn.innerHTML = '<i class="fas fa-heart"></i>';
        btn.classList.add('active');
        showToast('Added to favorites');
    } else {
        favorites.splice(index, 1);
        btn.innerHTML = '<i class="far fa-heart"></i>';
        btn.classList.remove('active');
        showToast('Removed from favorites');
    }
    
    localStorage.setItem('favorites', JSON.stringify(favorites));
}

function createPlaylist() {
    if (!isLoggedIn) {
        showLoginModal();
        return;
    }
    
    const name = prompt('Enter playlist name:');
    if (name) {
        const newPlaylist = {
            id: Date.now(),
            name: name,
            songs: []
        };
        playlists.push(newPlaylist);
        localStorage.setItem('playlists', JSON.stringify(playlists));
        updatePlaylistSidebar();
        showToast(`Playlist "${name}" created`);
    }
}

function updatePlaylistSidebar() {
    const container = document.getElementById('playlist-sidebar');
    if (!container) return;
    
    let html = '';
    playlists.forEach(playlist => {
        html += `<div class="playlist-item" onclick="openPlaylist('${playlist.id}')">
            <i class="fas fa-music"></i>
            <span>${playlist.name}</span>
        </div>`;
    });
    
    container.innerHTML = html || '<div class="playlist-item" style="color:#666;">No playlists</div>';
}

// Initialize
updatePlaylistSidebar();
