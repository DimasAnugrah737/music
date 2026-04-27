// Admin JavaScript
document.addEventListener('DOMContentLoaded', function() {
    // Load data for each section
    loadSongs();
    loadUsers();
    loadPlaylists();
});

function loadSongs() {
    // Simulate loading songs data
    setTimeout(() => {
        const tbody = document.querySelector('#songs-section tbody');
        if (tbody) {
            tbody.innerHTML = `
                <tr>
                    <td>1</td>
                    <td>Tak Segampang Itu</td>
                    <td>Anggi Marito</td>
                    <td>Pop</td>
                    <td>189.4M</td>
                    <td>2024-01-15</td>
                    <td>
                        <button class="action-btn edit-btn"><i class="fas fa-edit"></i></button>
                        <button class="action-btn delete-btn"><i class="fas fa-trash"></i></button>
                    </td>
                </tr>
                <tr>
                    <td>2</td>
                    <td>Komang</td>
                    <td>Raim Laode</td>
                    <td>Pop</td>
                    <td>256.8M</td>
                    <td>2024-01-20</td>
                    <td>
                        <button class="action-btn edit-btn"><i class="fas fa-edit"></i></button>
                        <button class="action-btn delete-btn"><i class="fas fa-trash"></i></button>
                    </td>
                </tr>
                <tr>
                    <td>3</td>
                    <td>Sial</td>
                    <td>Mahalini</td>
                    <td>Pop</td>
                    <td>312.5M</td>
                    <td>2024-02-01</td>
                    <td>
                        <button class="action-btn edit-btn"><i class="fas fa-edit"></i></button>
                        <button class="action-btn delete-btn"><i class="fas fa-trash"></i></button>
                    </td>
                </tr>
            `;
        }
    }, 500);
}

function loadUsers() {
    // Simulate loading users data
    setTimeout(() => {
        const tbody = document.querySelector('#users-section tbody');
        if (tbody) {
            tbody.innerHTML = `
                <tr>
                    <td>1</td>
                    <td>john_doe</td>
                    <td>john@example.com</td>
                    <td><span class="status-badge active">User</span></td>
                    <td>2024-01-10</td>
                    <td>
                        <button class="action-btn edit-btn"><i class="fas fa-edit"></i></button>
                        <button class="action-btn delete-btn"><i class="fas fa-trash"></i></button>
                    </td>
                </tr>
                <tr>
                    <td>2</td>
                    <td>jane_smith</td>
                    <td>jane@example.com</td>
                    <td><span class="status-badge active">Admin</span></td>
                    <td>2024-01-12</td>
                    <td>
                        <button class="action-btn edit-btn"><i class="fas fa-edit"></i></button>
                        <button class="action-btn delete-btn"><i class="fas fa-trash"></i></button>
                    </td>
                </tr>
            `;
        }
    }, 500);
}

function loadPlaylists() {
    // Simulate loading playlists data
    setTimeout(() => {
        const tbody = document.querySelector('#playlists-section tbody');
        if (tbody) {
            tbody.innerHTML = `
                <tr>
                    <td>1</td>
                    <td>Top Hits 2024</td>
                    <td>john_doe</td>
                    <td>25</td>
                    <td>2024-02-01</td>
                    <td>
                        <button class="action-btn edit-btn"><i class="fas fa-edit"></i></button>
                        <button class="action-btn delete-btn"><i class="fas fa-trash"></i></button>
                    </td>
                </tr>
                <tr>
                    <td>2</td>
                    <td>Chill Vibes</td>
                    <td>jane_smith</td>
                    <td>18</td>
                    <td>2024-02-05</td>
                    <td>
                        <button class="action-btn edit-btn"><i class="fas fa-edit"></i></button>
                        <button class="action-btn delete-btn"><i class="fas fa-trash"></i></button>
                    </td>
                </tr>
            `;
        }
    }, 500);
}
