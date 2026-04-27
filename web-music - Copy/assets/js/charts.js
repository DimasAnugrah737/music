// Charts initialization
document.addEventListener('DOMContentLoaded', function() {
    // Views Chart
    const viewsCtx = document.getElementById('viewsChart')?.getContext('2d');
    if (viewsCtx) {
        new Chart(viewsCtx, {
            type: 'line',
            data: {
                labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
                datasets: [{
                    label: 'Views',
                    data: [12000, 19000, 15000, 25000, 22000, 30000],
                    borderColor: '#1ed760',
                    backgroundColor: 'rgba(30, 215, 96, 0.1)',
                    tension: 0.4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    }
                }
            }
        });
    }
    
    // Genres Chart
    const genresCtx = document.getElementById('genresChart')?.getContext('2d');
    if (genresCtx) {
        new Chart(genresCtx, {
            type: 'doughnut',
            data: {
                labels: ['Pop', 'Rock', 'Jazz', 'Dangdut', 'Indie', 'R&B'],
                datasets: [{
                    data: [35, 20, 15, 12, 10, 8],
                    backgroundColor: [
                        '#1ed760',
                        '#2196F3',
                        '#FF9800',
                        '#9C27B0',
                        '#F44336',
                        '#4CAF50'
                    ]
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom'
                    }
                }
            }
        });
    }
});
