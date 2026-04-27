// ========== UTILITY FUNCTIONS ==========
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

function showLoading(gridId) {
    const grid = document.getElementById(gridId);
    if (grid) {
        grid.innerHTML = `
            <div class="loading-spinner">
                <div class="spinner"></div>
                <p>Loading...</p>
            </div>
        `;
    }
}

function showToast(message, type = 'success') {
    const toast = document.getElementById('toast');
    document.getElementById('toastMessage').textContent = message;
    toast.className = 'toast ' + type;
    toast.classList.add('show');
    setTimeout(() => toast.classList.remove('show'), 3000);
}

function goBack() { 
    window.history.back(); 
}

function goForward() { 
    window.history.forward(); 
}

function escapeString(str) {
    if (!str) return '';
    return str.replace(/'/g, "\\'").replace(/"/g, '&quot;');
}

function truncate(str, length) {
    if (!str) return '';
    return str.length > length ? str.substring(0, length) + '...' : str;
}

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

function addGenreToCards() {
    const allCards = document.querySelectorAll('.music-card');
    
    allCards.forEach(card => {
        const onclick = card.getAttribute('onclick');
        if (onclick) {
            const match = onclick.match(/playVideo\('([^']+)', '([^']+)', '([^']+)', '([^']+)'/);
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
                    
                    const favBtn = footer.querySelector('.favorite-btn');
                    if (favBtn) {
                        footer.insertBefore(genreBadge, favBtn);
                    } else {
                        footer.appendChild(genreBadge);
                    }
                }
            }
        }
    });
}

function displayCards(gridId, items) {
    const grid = document.getElementById(gridId);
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

function createMusicCard(video) {
    const isFav = isLoggedIn ? favorites.some(f => f.id === video.id) : false;
    const rankBadge = video.trendingRank ? 
        `<span class="rank-badge">#${video.trendingRank}</span>` : '';
    
    return `
        <div class="music-card">
            <div class="card-image">
                <img src="${video.thumbnail}" alt="${video.title}" 
                     onerror="this.src='https://via.placeholder.com/300x300?text=No+Image'">
                <button class="play-button" onclick="playVideo('${video.id}', '${escapeString(video.title)}', '${escapeString(video.channel)}', '${video.thumbnail}', '${video.views}')">
                    <i class="bi bi-play-fill"></i>
                </button>
                ${rankBadge}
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
                        <button class="icon-btn" onclick="event.stopPropagation(); downloadSong('${video.id}', '${escapeString(video.title)}', '${escapeString(video.channel)}')" title="Download">
                            <i class="bi bi-cloud-download"></i>
                        </button>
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
