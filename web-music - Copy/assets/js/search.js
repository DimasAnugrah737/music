// Search functions
async function searchSongs() {
    const query = document.getElementById('search-input').value;
    if (!query) return;
    
    const grid = document.getElementById('search-results');
    grid.innerHTML = '<div class="loading">Searching...</div>';
    
    try {
        const url = `https://www.googleapis.com/youtube/v3/search?part=snippet&maxResults=20&q=${encodeURIComponent(query)}&type=video&videoCategoryId=10&key=${CONFIG.YOUTUBE_API_KEY}`;
        
        const response = await fetch(url);
        const data = await response.json();
        
        if (data.error) throw new Error(data.error.message);
        
        const results = data.items.map(item => ({
            id: item.id.videoId,
            title: item.snippet.title,
            artist: item.snippet.channelTitle,
            thumbnail: item.snippet.thumbnails.medium.url
        }));
        
        displaySearchResults(results);
        
    } catch (error) {
        console.error('Search error:', error);
        grid.innerHTML = '<div class="empty-state">Search failed</div>';
    }
}

function displaySearchResults(results) {
    const grid = document.getElementById('search-results');
    
    if (results.length === 0) {
        grid.innerHTML = '<div class="empty-state">No results found</div>';
        return;
    }
    
    let html = '';
    results.forEach(song => {
        html += createSearchCard(song);
    });
    
    grid.innerHTML = html;
}

function createSearchCard(song) {
    const isFav = favorites.some(f => f.id === song.id);
    
    return `
        <div class="music-card">
            <div class="card-image">
                <img src="${song.thumbnail}">
                <button class="play-btn" onclick="playSong('${song.id}', '${song.title.replace(/'/g, "\\'")}', '${song.artist.replace(/'/g, "\\'")}')">
                    <i class="fas fa-play"></i>
                </button>
            </div>
            <div class="card-title">${song.title.substring(0, 30)}${song.title.length > 30 ? '...' : ''}</div>
            <div class="card-artist">${song.artist}</div>
            <div class="card-footer">
                <button class="favorite-btn ${isFav ? 'active' : ''}" 
                        onclick="toggleFavorite(this, '${song.id}', '${song.title.replace(/'/g, "\\'")}', '${song.artist.replace(/'/g, "\\'")}')">
                    <i class="${isFav ? 'fas' : 'far'} fa-heart"></i>
                </button>
            </div>
        </div>
    `;
}
