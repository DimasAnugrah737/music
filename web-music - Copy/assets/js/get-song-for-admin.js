// Ambil lagu dari database admin
async function loadAdminSongs() {
    try {
        const response = await fetch('/web-music/app/api/get-admin-songs.php');
        const songs = await response.json();
        
        const grid = document.getElementById('adminSongsGrid');
        
        if (songs.length === 0) {
            grid.innerHTML = '<div class="col-12"><p class="text-white">Belum ada lagu dari admin</p></div>';
            return;
        }
        
        grid.innerHTML = songs.map(song => `
            <div class="col-lg-2 col-md-3 col-sm-4 col-6">
                <div class="card video-card h-100" onclick="playVideo('${song.video_id}')">
                    <img src="${song.thumbnail}" class="card-img-top video-thumbnail" alt="${song.judul}">
                    <div class="card-body p-2">
                        <h6 class="video-title small">${song.judul}</h6>
                        <p class="video-channel small">
                            <i class="bi bi-person-circle me-1"></i>
                            ${song.channel}
                        </p>
                        <span class="badge bg-warning text-dark">⭐ Admin Pick</span>
                    </div>
                </div>
            </div>
        `).join('');
    } catch (error) {
        console.error('Gagal load admin songs:', error);
    }
}

// Panggil di window.onload
window.onload = function() {
    loadAdminSongs(); // Tambah ini
    document.getElementById('searchInput').value = 'musik indonesia';
    searchVideos();
};
